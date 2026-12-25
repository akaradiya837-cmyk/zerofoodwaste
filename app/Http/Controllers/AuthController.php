<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\RegistrationOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function editPassword(): View
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        return back()->with('status', 'Your password has been updated.');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
            'user_type' => ['required', 'in:restaurant,organization'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create($validated);

            if ($user->user_type === 'restaurant') {
                $user->restaurantProfile()->create();
            } else {
                $user->ngoProfile()->create();
            }

            return $user;
        });
        $this->sendRegistrationOtp($user);

        return redirect()->route('register.verify', ['email' => $user->email])
            ->with('status', 'We sent a verification code to your email address.');
    }

    public function showRegistrationVerification(Request $request): View
    {
        return view('auth.verify-registration', [
            'email' => $request->query('email'),
        ]);
    }

    public function verifyRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        $user = User::query()
            ->where('email', $validated['email'])
            ->whereNull('email_verified_at')
            ->first();

        if ($user === null) {
            return back()->withErrors(['otp' => 'This verification request is no longer valid. Please register again.']);
        }

        if (
            $user->registration_otp_hash === null
            || $user->registration_otp_expires_at === null
            || $user->registration_otp_expires_at->isPast()
            || ! Hash::check($validated['otp'], $user->registration_otp_hash)
        ) {
            return back()->withErrors(['otp' => 'The verification code is invalid or expired.']);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'registration_otp_hash' => null,
            'registration_otp_expires_at' => null,
        ])->save();

        return redirect()->route('login')->with('status', 'OTP successfully validated. You can now log in.');
    }

    public function resendRegistrationOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = User::query()
            ->where('email', $validated['email'])
            ->whereNull('email_verified_at')
            ->first();

        if ($user === null) {
            return back()->withErrors(['email' => 'No pending registration was found for this email address.']);
        }

        $this->sendRegistrationOtp($user);

        return back()->with('status', 'A new verification code has been sent to your email address.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $identifier = $credentials['email'];
        if (! filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            if (strcasecmp($identifier, 'Admin') !== 0) {
                return back()->withErrors(['email' => 'Enter a valid email address or admin ID.'])->onlyInput('email');
            }

            $admin = User::query()
                ->where('user_type', 'admin')
                ->first();

            $credentials['email'] = $admin?->email ?? '';
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        }

        if (
            $request->user()->email_verified_at === null
            && $request->user()->registration_otp_hash !== null
        ) {
            Auth::logout();

            return back()->withErrors(['email' => 'Please verify your email address before logging in.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route(match ($request->user()->user_type) {
            'organization' => 'organization.dashboard',
            'admin' => 'admin.restaurants',
            default => 'restaurant.dashboard',
        });
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }

    private function sendRegistrationOtp(User $user): void
    {
        $otp = (string) random_int(100000, 999999);

        $user->forceFill([
            'registration_otp_hash' => Hash::make($otp),
            'registration_otp_expires_at' => now()->addMinutes(10),
        ])->save();

        $user->notify(new RegistrationOtp($otp));
    }
}
