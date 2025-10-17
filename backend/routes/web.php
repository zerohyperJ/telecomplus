<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\AdminController;
use Illuminate\Support\Facades\Auth;

// Test de estilos (solo desarrollo)
Route::get('/test-styles', function () {
    return view('test-styles');
})->name('web.test-styles');

// Ruta principal - Login
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin' 
            ? redirect()->route('web.admin')
            : redirect()->route('web.dashboard');
    }
    return view('login');
})->name('web.home');

// Login
Route::get('/login', function () {
    return view('login');
})->name('web.login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');
    
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        return Auth::user()->role === 'admin'
            ? redirect()->route('web.admin')
            : redirect()->route('web.dashboard');
    }
    
    return back()->with('error', 'Credenciales incorrectas');
})->name('web.login.post');

// Register
Route::get('/register', function () {
    return view('register');
})->name('web.register');

Route::post('/register', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);
    
    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => 'customer',
    ]);
    
    Auth::login($user);
    $request->session()->regenerate();
    
    return redirect()->route('web.dashboard');
})->name('web.register.post');

// Logout
Route::post('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('web.login');
})->name('web.logout');

// Dashboard (Cliente)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('web.dashboard');
    Route::post('/contracts', [DashboardController::class, 'storeContract'])->name('web.contracts.store');
    Route::post('/services', [DashboardController::class, 'storeService'])->name('web.services.store');
});

// Admin
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('web.admin');
    Route::get('/admin/search', [AdminController::class, 'search'])->name('web.admin.search');
    Route::post('/admin/services', [AdminController::class, 'storeService'])->name('web.admin.services.store');
    Route::put('/admin/services/{id}', [AdminController::class, 'updateService'])->name('web.admin.services.update');
    Route::put('/admin/services/{id}/status', [AdminController::class, 'updateServiceStatus'])->name('web.admin.services.status');
    Route::delete('/admin/services/{id}', [AdminController::class, 'destroyService'])->name('web.admin.services.destroy');
    Route::put('/admin/contracts/{id}/status', [AdminController::class, 'updateContractStatus'])->name('web.admin.contracts.status');
    Route::delete('/admin/contracts/{id}', [AdminController::class, 'destroyContract'])->name('web.admin.contracts.destroy');
});
