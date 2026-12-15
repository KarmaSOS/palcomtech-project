<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

/**
 * "Forgot password" flow (uses Laravel's password broker: one-time, expiring tokens).
 *
 *  1. GET  /forgot-password        -> ask for the e-mail (or username)
 *  2. POST /forgot-password        -> e-mail a reset link
 *  3. GET  /reset-password/{token} -> choose a new password
 *  4. POST /reset-password         -> save it
 */
class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request)
    {
        $request->validate([
            'login' => 'required|string|max:255',
        ]);

        $login = trim($request->input('login'));

        // Same answer whether or not the account exists, so nobody can probe for usernames/emails.
        $generic = 'If that account exists and has an email address, a reset link is on its way. Please check your inbox (and spam folder).';

        $user = User::where('email', strtolower($login))
            ->orWhere('username', $login)
            ->first();

        if (!$user || !$user->email) {
            return back()->with('status', $generic)->withInput(['login' => $login]);
        }

        try {
            // Local development with MAIL_MAILER=log: nothing can be e-mailed,
            // so show the link on screen instead (never happens in production).
            if ($this->showLinkOnScreen()) {
                $token = Password::broker()->createToken($user);
                $link = route('password.reset', ['token' => $token, 'email' => $user->email]);

                return back()
                    ->with('status', 'Local demo mode: no email is sent, use the link below.')
                    ->with('dev_reset_link', $link)
                    ->withInput(['login' => $login]);
            }

            Password::sendResetLink(['email' => $user->email]);
        } catch (Throwable $e) {
            report($e);
            $detail = config('app.debug') ? ' (' . $e->getMessage() . ')' : '';

            return back()
                ->withErrors(['login' => "We couldn't send the email right now. Please try again later." . $detail])
                ->withInput(['login' => $login]);
        }

        return back()->with('status', $generic)->withInput(['login' => $login]);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Your password has been reset. You can sign in now.');
        }

        $message = $status === Password::RESET_THROTTLED
            ? 'Please wait a moment before trying again.'
            : 'This reset link is invalid or has expired. Please request a new one.';

        return back()->withInput($request->only('email'))->withErrors(['email' => $message]);
    }

    private function showLinkOnScreen(): bool
    {
        return app()->environment('local') && config('mail.default') === 'log';
    }
}
