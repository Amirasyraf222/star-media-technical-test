<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(Request $request): View
    {
        return $this->safeView('pages.home', $request);
    }

    public function about(Request $request): View
    {
        return $this->safeView('pages.about', $request);
    }

    public function privacy(Request $request): View
    {
        return $this->safeView('pages.privacy', $request);
    }

    public function terms(Request $request): View
    {
        return $this->safeView('pages.terms', $request);
    }

    private function safeView(string $view, Request $request): View
    {
        try {
            return view($view, $this->consentData($request));
        } catch (\Throwable $e) {
            Log::error('Unable to load page.', [
                'view' => $view,
                'error' => $e->getMessage(),
            ]);

            abort(500, 'Unable to load page.');
        }
    }

    private function consentData(Request $request): array
    {
        try {
            $hasAccepted = $request->hasCookie('privacy_consent');
            $hasDeclined = $request->hasCookie('privacy_declined');

            return [
                'showConsentBanner' => ! $hasAccepted && ! $hasDeclined,
            ];
        } catch (\Throwable $e) {
            Log::warning('Unable to read consent cookies.', [
                'error' => $e->getMessage(),
            ]);

            return [
                'showConsentBanner' => true,
            ];
        }
    }
}