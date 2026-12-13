<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthenticatesWithLoginField;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    use AuthenticatesWithLoginField;

    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        return $this->attemptLoginWithField(
            request: $request,
            guard: 'admin',
            modelClass: Admin::class,
            throttlePrefix: 'admin-login',
            redirectRoute: 'admin.dashboard',
            tooManyMessage: 'Terlalu banyak percobaan login admin. Silakan coba lagi dalam :seconds detik.',
            invalidMessage: 'Nama/email atau kata sandi admin tidak sesuai.',
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
