<?php

namespace Tests\Feature;

use App\Models\Publikasi;
use App\Models\User;
use App\Services\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regression coverage for limiter buckets that used to be shared across
 * unrelated routes, accounts, or anonymous callers.
 */
class RateLimitIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_requests_without_email_cannot_exhaust_password_confirmation_for_everyone(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.'.$i])->post('/forgot-password', []);
        }

        $admin = User::factory()->admin()->create();
        $this->withServerVariables(['REMOTE_ADDR' => '10.1.0.1'])->actingAs($admin)
            ->post(route('password.confirm'), ['password' => 'password'])
            ->assertStatus(302)
            ->assertSessionHasNoErrors();
    }

    public function test_one_account_failing_password_confirmation_does_not_block_another(): void
    {
        $attacker = User::factory()->create(['role' => 'mahasiswa']);
        $this->withServerVariables(['REMOTE_ADDR' => '10.2.0.1'])->actingAs($attacker);
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('password.confirm'), ['password' => 'wrong'])->assertSessionHasErrors('password');
        }
        $this->post(route('password.confirm'), ['password' => 'wrong'])->assertTooManyRequests();

        $admin = User::factory()->admin()->create();
        $this->withServerVariables(['REMOTE_ADDR' => '10.2.0.2'])->actingAs($admin)
            ->post(route('password.confirm'), ['password' => 'password'])
            ->assertStatus(302)
            ->assertSessionHasNoErrors();
    }

    public function test_password_confirmation_rejects_non_string_input(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->post(route('password.confirm'), ['password' => ['password']])
            ->assertSessionHasErrors('password');
    }

    public function test_reference_lookups_do_not_consume_the_status_polling_budget(): void
    {
        $user = User::factory()->create();
        $work = Publikasi::factory()->draft()->create(['created_by' => $user->id]);
        $this->actingAs($user);

        for ($i = 0; $i < 15; $i++) {
            $this->getJson('/lookups/fakultas')->assertOk();
        }

        $this->getJson(route('admin.works.status', ['publikasi', $work->id]))->assertOk();
    }

    public function test_second_factor_guesses_are_capped_per_day(): void
    {
        config(['repository.mfa_enabled' => true]);
        $admin = User::factory()->admin()->create();
        $admin->forceFill(['mfa_secret' => app(Totp::class)->generateSecret()])->save();
        $this->actingAs($admin);

        for ($i = 0; $i < 30; $i++) {
            if ($i > 0 && $i % 5 === 0) {
                $this->travel(61)->seconds();
            }
            $this->post(route('mfa.verify'), ['code' => 'NOT-A-VALID-CODE-'.$i])->assertSessionHasErrors('code');
        }

        $this->travel(61)->seconds();
        $this->post(route('mfa.verify'), ['code' => 'NOT-A-VALID-CODE'])->assertTooManyRequests();
    }
}
