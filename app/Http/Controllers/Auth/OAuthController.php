<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }


    public function handleGoogleCallback()
    {
        function generateUsername($name)
        {
            $base = Str::slug($name, '');
            $username = $base;
            $i = 1;

            while (User::where('username', $username)->exists()) {
                $username = $base . $i;
                $i++;
            }

            return $username;
        }
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Buscar ou criar usuário
        $username = generateUsername($googleUser->getName());

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'username' => $username,
                'password' => bcrypt(Str::random(16)),
            ]
        );

        Auth::login($user);

        return redirect()->route('auctions.index');
    }
}
