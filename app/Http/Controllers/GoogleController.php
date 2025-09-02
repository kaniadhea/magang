<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
{
    $user = Socialite::driver('google')->stateless()->user();

    // Buat atau ambil user dari database
    $authUser = User::updateOrCreate([
        'email' => $user->email
    ], [
        'name' => $user->name,
        'google_id' => $user->id,
        // dsb
    ]);

    Auth::login($authUser, true);

    // Redirect di sini
    return redirect()->intended('/dashboard'); // <-- ini yang bikin langsung masuk
}

}
