<?php

namespace App\Providers;

use App\Models\Buku;
use App\Models\KekayaanIntelektual;
use App\Models\User;
use App\Policies\WorkPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        RateLimiter::for('mutations', function (Request $request) {
            return $request->isMethodSafe()
                ? Limit::none()
                : Limit::perMinute(60)->by((string) ($request->user()?->id ?? $request->ip()));
        });
        TrustProxies::at(config('repository.trusted_proxies'));
        RateLimiter::for('login', function (Request $request) {
            return [
                Limit::perMinute(20)->by('login-ip:'.$request->ip()),
                Limit::perMinute(10)->by('login-account:'.self::normalizedAccountKey($request)),
            ];
        });
        RateLimiter::for('auth-requests', fn (Request $request) => [
            Limit::perMinute(5)->by('auth-ip:'.$request->ip()),
            Limit::perHour(10)->by('auth-account:'.self::normalizedAccountKey($request)),
        ]);
        // Password re-confirmation has no email field. Keying it by account keeps one
        // user (or an anonymous request without email) from locking out every admin.
        RateLimiter::for('password-confirm', fn (Request $request) => [
            Limit::perMinute(5)->by('confirm-user:'.($request->user()?->id ?? 'guest:'.$request->ip())),
            Limit::perHour(20)->by('confirm-user-hour:'.($request->user()?->id ?? 'guest:'.$request->ip())),
        ]);
        // A 6-digit TOTP accepts 3 time steps, so ~3e-6 success chance per guess.
        // The daily cap bounds online brute force after a password compromise.
        RateLimiter::for('mfa', fn (Request $request) => [
            Limit::perMinute(5)->by('mfa-user:'.($request->user()?->id ?? $request->ip())),
            Limit::perDay(30)->by('mfa-user-day:'.($request->user()?->id ?? $request->ip())),
        ]);
        // One pagination component in the brand style instead of Tailwind's gray default.
        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.history-pagination');
        Gate::policy(Buku::class, WorkPolicy::class);
        Gate::policy(KekayaanIntelektual::class, WorkPolicy::class);
        Gate::define('manage-reference', fn (User $user) => $user->isActive() && $user->isStaff());
        Gate::define('manage-users', fn (User $user) => $user->isActive() && $user->isAdmin());
    }

    /**
     * Route throttling runs before FormRequest validation. Never cast an array
     * or object supplied as email to string (PHP warning / ErrorException).
     * Missing or invalid shapes are bucketed per IP: a single shared constant key
     * would let ten anonymous requests per hour throttle every user of the route.
     */
    private static function normalizedAccountKey(Request $request): string
    {
        $email = $request->input('email');

        return hash('sha256', is_string($email) && trim($email) !== ''
            ? mb_strtolower(trim($email))
            : '[invalid-email-input]|'.$request->ip());
    }
}
