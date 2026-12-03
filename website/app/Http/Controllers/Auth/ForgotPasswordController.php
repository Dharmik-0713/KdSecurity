<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'user_type' => 'required|in:client,admin',
        ]);

        $email = $request->email;
        $userType = $request->user_type;

        $exists = $userType === 'admin'
            ? User::where('email', $email)->exists()
            : Client::where('email', $email)->exists();

        if (! $exists) {
            return back()->withErrors(['email' => 'We can\'t find a user with that e-mail address.']);
        }

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $email, 'type' => $userType]);

        try {
            $emailContent = "Hello,\n\n".
                "You are receiving this email because we received a password reset request for your account.\n\n".
                "Click the link below to reset your password:\n".
                $resetUrl."\n\n".
                "If you did not request a password reset, no further action is required.\n\n".
                "Best regards,\nKdSecurity Team";

            Mail::raw($emailContent, function ($message) use ($email) {
                $message->to($email)
                    ->subject('Reset Password Notification');
            });
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email: '.$e->getMessage());
        }

        return back()->with('status', 'We have e-mailed your password reset link!');
    }

    public function showResetForm(Request $request)
    {
        $token = $request->token;
        $email = $request->email;
        $type = $request->type ?? 'client';

        return view('auth.reset-password', compact('token', 'email', 'type'));
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'type' => 'required|in:client,admin',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (! $record || ! Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'This password reset token is invalid or expired.']);
        }

        if ($request->type === 'admin') {
            $user = User::where('email', $request->email)->first();
            if (! $user) {
                return back()->withErrors(['email' => 'User not found.']);
            }
            $user->password = Hash::make($request->password);
            $user->save();
        } else {
            $client = Client::where('email', $request->email)->first();
            if (! $client) {
                return back()->withErrors(['email' => 'Client not found.']);
            }
            $client->password = Hash::make($request->password);
            $client->save();
        }

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        $redirectRoute = $request->type === 'admin' ? route('admin.login') : route('login');

        return redirect($redirectRoute)->with('status', 'Your password has been successfully reset!');
    }
}
