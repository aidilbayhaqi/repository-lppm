<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\OptimisticLock;
use App\Support\SessionState;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $emailChanged = $request->input('email') !== $request->user()->email;
        DB::transaction(function () use ($request) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            OptimisticLock::check($user, (int) $request->validated('lock_version'));
            $old = $user->only(['nama', 'email', 'jabatan', 'bio']);
            $user->fill($request->safe()->only(['nama', 'email', 'jabatan', 'bio']));
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }
            $user->save();
            AuditLog::record($user, $user, 'profile_updated', $old, $user->only(['nama', 'email', 'jabatan', 'bio']));
            Auth::setUser($user);
        });

        if ($emailChanged) {
            SessionState::establish($request, $request->user());
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
}
