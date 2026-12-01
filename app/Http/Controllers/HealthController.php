<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        try {
            DB::select('select 1');
            $this->probeCache();
            $disk = config('repository.documents_disk');
            $storage = Storage::disk($disk);
            $ready = config('filesystems.disks.'.$disk.'.driver') !== 'local'
                ? $storage->directoryExists('documents')
                : is_writable($storage->path(''));

            return response()->json(['status' => $ready ? 'ok' : 'unavailable'], $ready ? 200 : 503)->header('Cache-Control', 'no-store');
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['status' => 'unavailable'], 503)->header('Cache-Control', 'no-store');
        }
    }

    /**
     * A read alone can succeed against an unavailable Redis (a miss looks like
     * "no value"), so write, read back, and delete a short-lived random key.
     */
    private function probeCache(): void
    {
        $token = bin2hex(random_bytes(12));
        $key = 'repository:readiness:'.$token;
        if (Cache::put($key, $token, 10) !== true) {
            throw new RuntimeException('Readiness cache write failed.');
        }
        try {
            if (Cache::get($key) !== $token) {
                throw new RuntimeException('Readiness cache read failed.');
            }
        } finally {
            Cache::forget($key);
        }
    }
}
