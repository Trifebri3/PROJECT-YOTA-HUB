<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if ($user) {
                // Update data Google jika user sudah ada
                $user->update([
                    'google_id' => $googleUser->id,
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                ]);
            } else {
                // Buat user baru (Layer 1 - Basic Member)
                $user = User::create([
                    'id' => (string) Str::uuid(),
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'password' => bcrypt(Str::random(24)),
                    'level' => 1,
                    'member_type' => 'basic',
                    'agreed_to_terms' => true,
                    'terms_agreed_at' => now(),
                    'registration_ip' => request()->ip(),
                    'email_verified_at' => now(),
                ]);

                // INTEGRASI ROLE: Berikan role basic_member secara otomatis
                $user->assignRole('basic_member');
            }

            Auth::login($user);
            return redirect()->intended('/dashboard');

        } catch (\Exception $e) {
            // Tampilkan error jika dalam mode local untuk debugging
            if (config('app.debug')) {
                dd($e->getMessage());
            }
            return redirect('/login')->with('error', 'Gagal login menggunakan Google.');
        }
    }
}
