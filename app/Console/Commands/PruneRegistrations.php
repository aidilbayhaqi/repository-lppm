<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneRegistrations extends Command
{
    protected $signature = 'repository:prune-registrations {--days=90 : Remove requests older than this many days} {--dry-run : Only count the accounts that would be removed}';

    protected $description = 'Remove never-activated accounts whose registration stayed pending or was rejected';

    public function handle(): int
    {
        $days = max(30, (int) $this->option('days'));
        $query = User::query()
            ->where('is_active', false)
            ->whereNull('email_verified_at')
            ->where('created_at', '<', now()->subDays($days))
            ->whereHas('registrationRequest', fn ($request) => $request->whereIn('status', ['pending', 'rejected']));

        if ($this->option('dry-run')) {
            $this->info($query->count().' akun pendaftaran lama akan dihapus.');

            return self::SUCCESS;
        }

        $removed = 0;
        $query->chunkById(100, function ($users) use (&$removed): void {
            foreach ($users as $user) {
                DB::transaction(function () use ($user, &$removed): void {
                    // Re-check under lock: an admin may approve the request concurrently.
                    $fresh = User::query()->lockForUpdate()->find($user->id);
                    if ($fresh && ! $fresh->is_active && $fresh->registrationRequest?->status !== 'approved') {
                        $fresh->delete();
                        $removed++;
                    }
                });
            }
        });

        $this->info($removed.' akun pendaftaran lama dihapus (lebih dari '.$days.' hari).');

        return self::SUCCESS;
    }
}
