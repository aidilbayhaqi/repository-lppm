<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Penulis;
use App\Models\ProgramStudi;
use App\Models\Publikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferenceReviewTest extends TestCase
{
    use RefreshDatabase;

    private function submitWithNewLecturer(User $actor): Dosen
    {
        $faculty = Fakultas::factory()->create(['aktif' => true]);
        $program = ProgramStudi::factory()->create(['fakultas_id' => $faculty->id, 'aktif' => true]);
        $this->actingAs($actor)->post('/admin/karya/publikasi', [
            'judul' => 'Riset komunitas', 'public_visibility' => 'public', 'tahun_publikasi' => 2026,
            'authors' => [[
                'mode' => 'manual', 'nama' => 'Nama Tidak Terverifikasi',
                'jenis_penulis' => 'dosen', 'nidn' => '0099887766', 'program_studi_id' => $program->id,
            ]],
        ])->assertSessionHasNoErrors();

        return Dosen::where('nidn', '0099887766')->firstOrFail();
    }

    public function test_reference_created_by_non_staff_is_hidden_from_public_pages_until_reviewed(): void
    {
        $lecturer = $this->submitWithNewLecturer(User::factory()->create(['role' => 'mahasiswa']));
        $author = Penulis::where('dosen_id', $lecturer->id)->firstOrFail();

        $this->assertTrue($lecturer->needs_review);
        $this->assertTrue($author->needs_review);

        auth()->logout();
        $this->get(route('repository.lecturers'))->assertOk()->assertDontSee('Nama Tidak Terverifikasi');
        $this->get(route('repository.lecturer', $lecturer))->assertNotFound();
        $this->get(route('repository.author', $author))->assertNotFound();
        $this->getJson('/lookups/dosen?q=Nama')->assertOk()->assertJsonCount(0, 'data');

        $staff = User::factory()->create(['role' => 'operator']);
        $this->actingAs($staff)->post(route('admin.reference.review', ['dosen', $lecturer->id]), ['lock_version' => $lecturer->lock_version])
            ->assertSessionHasNoErrors();
        $this->assertFalse($lecturer->fresh()->needs_review);

        auth()->logout();
        $this->get(route('repository.lecturer', $lecturer))->assertOk()->assertSee('Nama Tidak Terverifikasi');
    }

    public function test_reference_created_by_staff_is_trusted(): void
    {
        $lecturer = $this->submitWithNewLecturer(User::factory()->create(['role' => 'operator']));

        $this->assertFalse($lecturer->needs_review);
    }

    public function test_non_staff_cannot_approve_references(): void
    {
        $lecturer = Dosen::factory()->create(['needs_review' => true]);

        $this->actingAs(User::factory()->create(['role' => 'dosen']))
            ->post(route('admin.reference.review', ['dosen', $lecturer->id]), ['lock_version' => $lecturer->lock_version])
            ->assertForbidden();
        $this->assertTrue($lecturer->fresh()->needs_review);
    }

    public function test_publishing_is_blocked_until_new_authors_are_reviewed(): void
    {
        $admin = User::factory()->admin()->create();
        $work = Publikasi::factory()->create([
            'repository_status' => 'verified', 'tahun_publikasi' => 2026, 'public_visibility' => 'public',
        ]);
        $work->penulis()->attach(Penulis::factory()->create(['needs_review' => true]), ['urutan_penulis' => 1]);

        $this->actingAs($admin)->post(route('admin.works.workflow', ['publikasi', $work->id]), [
            'action' => 'publish', 'lock_version' => $work->fresh()->lock_version,
        ])->assertSessionHasErrors('workflow');

        $this->assertSame('verified', $work->fresh()->repository_status);
    }
}
