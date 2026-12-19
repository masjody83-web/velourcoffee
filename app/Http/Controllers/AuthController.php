<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        $portal = in_array($request->query('portal'), ['admin', 'kasir'], true)
            ? $request->query('portal')
            : 'admin';

        return view('auth.login', compact('portal'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $portal = $request->input('portal');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($portal && in_array($portal, ['admin', 'kasir'], true) && $user->role !== $portal) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('email', 'portal'))
                    ->withErrors([
                        'email' => 'Akun ini terdaftar sebagai ' . strtoupper($user->role) . '. Silakan pilih tab login yang sesuai.',
                    ]);
            }

            return $this->redirectByRole($user->role);
        }

        return back()
            ->withInput($request->only('email', 'portal'))
            ->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        return $role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('kasir.pos');
    }
}
