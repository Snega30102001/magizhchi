<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\UserVerify;
use App\Mail\IfVerificationEmail;
use ShoppingCart;
use App\Models\Cart;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->where('is_email_verified', true)->first();

        if ($user) {
            // Send password reset link
            $status = Password::sendResetLink($request->only('email'));

            return $status == Password::RESET_LINK_SENT
                ? back()->with('status', __($status))
                : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
        } else {
            // Original code
            return redirect()->route('verificationcheck.email', ['email' => $request->email]);
        }
    }

    /**
     * Handle verification email request.
     */
    public function verificationcheck(string $email): RedirectResponse
    {
        // Validate email
        $user = User::where('email', $email)->where('is_email_verified', false)->first();

        if ($user) {
            $token = Str::random(64);

            UserVerify::updateOrCreate(
                ['user_id' => $user->id],
                ['token' => $token]
            );

            try {
                Mail::to($email)->send(new IfVerificationEmail($token));
                Log::info('Verification email sent to: ' . $email);
                return redirect()->back()->with('status', __('A verification link has been sent to your email address.'));
            } catch (\Exception $e) {
                Log::error('Failed to send verification email: ' . $e->getMessage());
                return redirect()->back()->with('error', __('Something went wrong while sending the email.'));
            }
        } else {
            return redirect()->back()->with('error', __('No user found with this email address.'));
        }
    }

    /**
     * Verify the user's email address.
     */
    public function verifyAccount($token)
    {
        $verifyUser = UserVerify::where('token', $token)->first();

        $message = 'Sorry, your email cannot be identified.';

        if ($verifyUser) {
            $user = $verifyUser->user;

            if (!$user->is_email_verified) {
                $user->is_email_verified = true;
                $user->save();
                $message = "Your e-mail is verified. You can now login.";
            } else {
                $message = "Your e-mail is already verified. You can now login.";
            }
        }

        return redirect()->route('login')->with('message', $message);
    }
}
