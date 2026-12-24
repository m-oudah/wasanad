<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PreferencesController extends Controller
{
    public function setLocale(string $locale): RedirectResponse
    {
        if (in_array($locale, ['ar', 'en'], true)) {
            session(['locale' => $locale]);
            if (auth()->check()) {
                auth()->user()->update(['locale' => $locale]);
            }
        }

        return back();
    }

    public function setCurrency(Request $request): RedirectResponse
    {
        $currency = strtoupper((string) $request->input('currency', 'USD'));
        if (in_array($currency, ['USD', 'EUR', 'JOD', 'ILS'], true)) {
            session(['currency' => $currency]);
        }

        return back();
    }
}
