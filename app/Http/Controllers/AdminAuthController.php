<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class AdminAuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()?->is_admin) {
            return redirect()->route('admin.hiv.index');
        }

        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 1. Cek apakah token dari widget terkirim
        $turnstileToken = $request->input('cf-turnstile-response');

        if (! $turnstileToken) {
            return back()
                ->withErrors(['turnstile' => 'Silakan selesaikan verifikasi keamanan Cloudflare terlebih dahulu.'])
                ->withInput($request->only('email'));
        }

        // 2. Kirim token ke REST API siteverify Cloudflare
        try {
            $verifyResponse = Http::asForm()->timeout(10)->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $turnstileToken,
                    'remoteip' => $request->ip(),
                ]
            );
        } catch (ConnectionException $e) {
            return back()
                ->withErrors(['turnstile' => 'Tidak dapat terhubung ke server verifikasi Cloudflare. Periksa koneksi internet atau konfigurasi SSL PHP.'])
                ->withInput($request->only('email'));
        }

        // 3. Tolak login jika verifikasi gagal
        if (! $verifyResponse->successful() || ! $verifyResponse->json('success')) {
            return back()
                ->withErrors(['turnstile' => 'Verifikasi keamanan gagal atau kedaluwarsa. Silakan ulangi.'])
                ->withInput($request->only('email'));
        }
        
        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak valid.',
            ]);
        }

        if (! $request->user()?->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak valid.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.hiv.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('hiv-jateng.index');
    }
}
