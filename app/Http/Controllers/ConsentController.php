<?php

namespace App\Http\Controllers;

use App\Models\Consent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;



class ConsentController extends Controller
{
    public function accept(Request $request)
    {
        try {
            $guid = (string) Str::uuid();
            $consentedAt = now();
            $expiresAt = Carbon::now()->addYear();


            Consent::create([
                'guid' => $guid,
                'status' => 'accepted',
                'performance_cookies' => $request->boolean('performance_cookies'),
                'marketing_cookies' => $request->boolean('marketing_cookies'),
                'consented_at' => $consentedAt,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'cookie_duration' => '1 year',
                'expires_at' => $expiresAt,
            ]);

            $cookieValue = json_encode([
                'guid' => $guid,
                'accepted_at' => $consentedAt->format('Y-m-d H:i:s'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Consent accepted',
            ])->cookie(
                'privacy_consent',
                $cookieValue,
                60 * 24 * 365, // 1 year
                '/',           // path
                null,          // domain
                false,         // secure
                false          // httpOnly -> must be false so JS can read it
            );
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save consent',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function decline(Request $request)
    {
        $guid = (string) Str::uuid();
        $consentedAt = now();
        $expiresAt = Carbon::now()->addDay();


        Consent::create([
            'guid' => $guid,
            'status' => 'declined',
            'performance_cookies' => false,
            'marketing_cookies' => false,
            'consented_at' => $consentedAt,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'cookie_duration' => '1 day',
            'expires_at' => $expiresAt,
        ]);
        try {
            $cookieValue = json_encode([
                'declined_at' => now()->format('Y-m-d H:i:s'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Consent declined',
            ])->cookie(
                'privacy_declined',
                $cookieValue,
                60 * 24, // 1 day
                '/',     // path
                null,    // domain
                false,   // secure
                false    // httpOnly -> must be false so JS can read it
            );
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save decline choice',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
