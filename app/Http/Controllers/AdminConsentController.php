<?php

namespace App\Http\Controllers;

use App\Models\Consent;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminConsentController extends Controller
{
    public function index(): View
    {
        try {
            $consents = Consent::orderByDesc('consented_at')->paginate(10);

            return view('admin.consents', compact('consents'));
        } catch (\Throwable $e) {
            Log::error('Unable to load consent admin page.', [
                'error' => $e->getMessage(),
            ]);

            abort(500, 'Unable to load consent records.');
        }
    }
}