<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publikasi;
use App\Models\RegistrationRequest;
use App\Services\SearchService;
use App\Support\ReferenceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, SearchService $search): View
    {
        $user = $request->user();
        $base = $search->query('publikasi', [], $user);
        $counts = (clone $base)->selectRaw('repository_status, count(*) as total')->groupBy('repository_status')->pluck('total', 'repository_status');
        $stats = ['Jurnal' => $counts->sum(), 'Buku' => $search->query('buku', [], $user)->count(), 'HKI' => $search->query('hki', [], $user)->count(), 'Menunggu verifikasi' => ($counts['submitted'] ?? 0) + ($counts['pending_verification'] ?? 0)];
        $recent = (clone $base)->select(['id', 'judul', 'repository_status', 'updated_at'])->with('penulis:id,nama')->latest('updated_at')->take(6)->get();
        $endYear = now()->year;
        $totals = (clone $base)->whereBetween('tahun_publikasi', [$endYear - 5, $endYear])->selectRaw('tahun_publikasi, count(*) as total')->groupBy('tahun_publikasi')->pluck('total', 'tahun_publikasi');
        $yearly = collect(range($endYear - 5, $endYear))->map(fn (int $year) => (object) ['tahun_publikasi' => $year, 'total' => (int) ($totals[$year] ?? 0)]);

        return view('admin.dashboard', compact('stats', 'counts', 'recent', 'yearly') + ['actions' => $this->actions($user, $counts)]);
    }

    /**
     * Items that need this user's attention, each with a count and where to act.
     *
     * @return array<int, array{label: string, detail: string, count: int, url: string}>
     */
    private function actions($user, $counts): array
    {
        $actions = [];
        if ($user->hasRole('verifier', 'reviewer', 'admin')) {
            $queue = ($counts['submitted'] ?? 0) + ($counts['pending_verification'] ?? 0);
            $actions[] = ['label' => 'Antrean verifikasi', 'detail' => $user->hasRole('reviewer') ? 'Baca dan beri catatan tinjauan.' : 'Periksa kelengkapan dan putuskan hasilnya.', 'count' => $queue, 'url' => route('admin.works.index', ['type' => 'publikasi', 'status' => 'pending_verification'])];
        }
        if ($user->isStaff()) {
            $actions[] = ['label' => 'Siap diterbitkan', 'detail' => 'Karya terverifikasi yang menunggu penerbitan.', 'count' => (int) ($counts['verified'] ?? 0) + (int) ($counts['publish_failed'] ?? 0), 'url' => route('admin.works.index', ['type' => 'publikasi', 'status' => 'verified'])];
        }
        if (Gate::forUser($user)->allows('manage-reference')) {
            $pending = collect(ReferenceController::REVIEWABLE)->mapWithKeys(fn ($entity) => [$entity => ReferenceCatalog::get($entity)['model']::where('needs_review', true)->count()]);
            $first = $pending->filter()->keys()->first() ?? 'dosen';
            $actions[] = ['label' => 'Referensi baru', 'detail' => 'Dosen, penulis, jurnal, atau penerbit yang ditambahkan dari form karya.', 'count' => $pending->sum(), 'url' => route('admin.reference.index', ['entity' => $first, 'review' => 'pending'])];
        }
        if (Gate::forUser($user)->allows('manage-users')) {
            $actions[] = ['label' => 'Pendaftaran akun', 'detail' => 'Akun baru yang menunggu persetujuan.', 'count' => RegistrationRequest::where('status', 'pending')->count(), 'url' => route('admin.registrations.index')];
        }
        if (Gate::forUser($user)->allows('create', Publikasi::class)) {
            $actions[] = ['label' => 'Perlu revisi', 'detail' => 'Karya Anda yang dikembalikan verifikator dengan catatan.', 'count' => (int) ($counts['revision_required'] ?? 0), 'url' => route('admin.works.index', ['type' => 'publikasi', 'status' => 'revision_required'])];
        }

        return $actions;
    }
}
