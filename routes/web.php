<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {return redirect()->route('dashboard');});

Route::get('/login', function () { if (Auth::check()) return redirect()->route('dashboard'); return view('auth.login'); })->name('login');

Route::post('/login', function (Request $request) {$request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
    return back()->withErrors(['email' => 'Email ou senha incorretos.']);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth'])->group(function () {Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard'); });