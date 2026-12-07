<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function show(Request $request, string $role): Response
    {
        $user = $request->user();
        abort_unless($user?->role === $role, 403);

        [$roleLabel, $navigation] = match ($role) {
            'admin' => ['Administrator', 'partials.navAdmin'],
            'social_worker' => ['Social Worker', 'partials.navSocialWorker'],
        };

        return response()->view('profile', compact('user', 'roleLabel', 'navigation'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function update(Request $request, string $role): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user?->role === $role, 403);

        $details = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
        ]);

        $user->fill($details);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'This email address is already in use.']);
        }

        return redirect()->to($request->url())->with('success', 'Profile updated.');
    }
}
