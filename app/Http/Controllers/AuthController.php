<?php

namespace App\Http\Controllers;

use App\Services\AdminLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Login
    public function showLogin(): \Illuminate\View\View
    {
        return view('auth.login');
    }

    public function login(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->onlyInput('email');
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'Admin'
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            AdminLogService::record(
                action: 'login',
                targetType: 'Auth',
                targetId: $user?->getKey(),
                description: 'Admin login ke sistem',
                actor: $user
            );

            return redirect()
                ->route('dashboardAdmin')
                ->with('success', 'Selamat datang ' . Auth::user()->name);
        }

        return back()
        ->withErrors([
            'email' => 'Email, password salah, atau akun tidak memiliki akses admin.',
        ])
        ->onlyInput('email');
    }

    // Logout
    public function logout(Request $request): \Illuminate\Http\RedirectResponse
    {
        AdminLogService::record(
            action: 'logout',
            targetType: 'Auth',
            targetId: Auth::id(),
            description: 'Admin logout dari sistem'
        );

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logout berhasil');
    }
}
