<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(Request $request)
    {
        return view('pages.home', $this->consentData($request));
    }

    public function about(Request $request)
    {
        return view('pages.about', $this->consentData($request));
    }

    public function privacy(Request $request)
    {
        return view('pages.privacy', $this->consentData($request));
    }

    public function terms(Request $request)
    {
        return view('pages.terms', $this->consentData($request));
    }

    protected function consentData(Request $request): array
    {
        $hasAccepted = $request->hasCookie('privacy_consent');
        $hasDeclined = $request->hasCookie('privacy_declined');

        return [
            'showConsentBanner' => ! $hasAccepted && ! $hasDeclined,
        ];
    }
}
