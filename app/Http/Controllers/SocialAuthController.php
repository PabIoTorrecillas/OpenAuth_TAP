<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Exception;

class SocialAuthController extends \App\Http\Controllers\Controller
{
    /**
     * Redirige al proveedor OAuth (paso 1)
     */
    public function redirect(string $provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Maneja el callback (pasos 3-5)
     */
    public function callback(string $provider)
    {
        try {
            // Intercambia el code por el access_token
            $socialUser = Socialite::driver($provider)->user();

            // Buscar o crear usuario en BD
            $user = User::updateOrCreate(
                [
                    'provider'    => $provider,
                    'provider_id' => $socialUser->getId(),
                ],
                [
                    'name'   => $socialUser->getName(),
                    'email'  => $socialUser->getEmail(),
                    'avatar' => $socialUser->getAvatar(),
                    'token'  => $socialUser->token,
                ]
            );

            Auth::login($user, remember: true);

            return redirect()->intended('/dashboard');

        } catch (Exception $e) {
            return redirect('/login')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect('/');
    }
}
