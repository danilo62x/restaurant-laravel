<?php

namespace App\Http\Controllers;

use App\Support\MockUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.login', ['pageTitle' => 'Entrar']);
    }

    public function login(Request $request, MockUsers $users): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Mock auth: any non-empty email/password logs in.
        $user = $users->authenticate($data['email'], $data['password']);
        if (! $user) {
            return back()->withErrors(['global' => 'Credenciais inválidas. Tente novamente.'])->withInput();
        }

        $request->session()->put('user', $user);

        // Redirect: explicit ?redirect, else the dashboard.
        $redirect = $request->input('redirect') ?: route('dashboard');

        return redirect($redirect);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('user');

        return redirect()->route('home');
    }
}
