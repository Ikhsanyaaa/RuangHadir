<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function show(): \Illuminate\Contracts\View\View
    {
        return view('auth.forgot-password');
    }

    public function send(Request $request): RedirectResponse
    {
        $request->validate(['login' => ['required', 'string']]);

        return back()->with('status', 'Permintaan pemulihan diterima. Silakan hubungi HRD untuk mengatur ulang kata sandi Anda.');
    }
}