<?php

namespace App\Http\Controllers;

use App\Models\Consent;
use Illuminate\View\View;

class AdminConsentController extends Controller
{
    public function index(): View
    {
        $consents = Consent::orderByDesc('consented_at')->paginate(10);

        return view('admin.consents', compact('consents'));
    }
}
