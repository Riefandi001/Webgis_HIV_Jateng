<?php

namespace App\Http\Controllers;

use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TurnstileVerificationController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('turnstile_verified') === true) {
            return redirect()->intended(route('hiv-jateng.index'));
        }

        return view('turnstile.verify', [
            'siteKey' => config('services.turnstile.site_key'),
        ]);
    }

    public function verify(Request $request, TurnstileService $turnstile): RedirectResponse
    {
        $validated = $request->validate([
            'cf-turnstile-response' => ['nullable', 'string'],
        ], [
            'cf-turnstile-response.string' => 'Token verifikasi tidak valid. Silakan muat ulang halaman dan coba lagi.',
        ]);

        $result = $turnstile->verify(
            $validated['cf-turnstile-response'] ?? null,
            $request->ip(),
        );

        if (! $result['success']) {
            return back()->withErrors([
                'cf-turnstile-response' => $result['message'],
            ]);
        }

        $request->session()->put('turnstile_verified', true);
        $request->session()->regenerate();

        return redirect()->intended(route('hiv-jateng.index'));
    }
}
