<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\PasswordHistoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(
        Request $request,
        PasswordHistoryService $passwordHistoryService
    ): RedirectResponse {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        try {
            $passwordHistoryService->changePassword(
                $request->user(),
                $validated['password']
            );
        } catch (ValidationException $exception) {
            $exception->errorBag = 'updatePassword';

            throw $exception;
        }

        return back()->with('status', 'password-updated');
    }
}