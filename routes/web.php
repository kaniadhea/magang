<?php

use App\Models\Scene;
use App\Models\Hotspot;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\Admin\SceneController;
use App\Http\Controllers\Admin\HotspotController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ===========================
// Dashboard User
// ===========================
Route::get('/dashboard', function () {
    $scenes = Scene::all();
    $hotspots = Hotspot::all();

    // Ambil scene "Alma" sebagai default
    $fscene = Scene::where('image', 'alma.jpg')->first();

    return view('dashboard', compact('scenes', 'hotspots', 'fscene'));
})->middleware('auth')->name('dashboard');
// ===========================
// CRUD Scene & Hotspot untuk Admin
// ===========================
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('scenes', SceneController::class);
    Route::resource('hotspots', HotspotController::class);

    // Dashboard admin (tanpa /admin lagi)
    Route::get('/dashboard', function () {
        $jumlahScene = Scene::count();
        $jumlahHotspot = Hotspot::count();
        
        return view('admin.dashboard', compact('jumlahScene', 'jumlahHotspot'));
    })->name('admin.dashboard');
});


// ===========================
// Halaman Login
// ===========================
Route::get('/', function () {
    return view('auth.login');
})->name('login.form');

Route::post('/login', function(Request $request){
    $credentials = $request->only('email', 'password');

    if(Auth::attempt($credentials)){
        $request->session()->regenerate();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah'
    ]);
})->name('login.manual');

// ===========================
// Register
// ===========================
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', function(Request $request){
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user',
    ]);

    Auth::login($user);
    return redirect()->intended('/dashboard');
})->name('register.post');

// ===========================
// Login Google
// ===========================
Route::get('auth/google', function () {
    return Socialite::driver('google')
        ->with(['prompt' => 'select_account'])
        ->redirect();
})->name('google.login');

Route::get('auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::updateOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name' => $googleUser->getName(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'password' => bcrypt(str()->random(16)),
            'role' => 'user',
        ]
    );

    Auth::login($user);
    return redirect()->intended('/dashboard');
});

// ===========================
// Logout
// ===========================
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');