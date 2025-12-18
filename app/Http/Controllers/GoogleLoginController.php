<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Socialite;

class GoogleLoginController extends Controller
{
    public function redirect()
    {
        return Socialite::driver("google")->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver("google")->user();
        $user = User::updateOrCreate([
            "email" => $googleUser->getEmail()
        ], [
            "name" => $googleUser->getName(),
            "password" => bcrypt(\Str::random()),//el password creado por la autenticación de Google no sirve para nada xd
            "token" => $googleUser->token
        ]);
        if (!$user->roles()->exists())
            $user->assignRole('ciudadano');
        Auth::login($user);
        return redirect()->route("alertas.index");
    }
}

