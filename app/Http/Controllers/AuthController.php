<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        try {
            if (session()->has('admin_id')) {
                return redirect()->route('admin.consents.index');
            }

            return view('admin.login');
        } catch (\Throwable $e) {
            Log::error('Unable to load admin login page.', [
                'error' => $e->getMessage(),
            ]);

            abort(500, 'Unable to load login page.');
        }
    }

    public function login(Request $request): RedirectResponse
    {
        try {
            if ($request->session()->has('admin_id')) {
                return redirect()->route('admin.consents.index');
            }

            $credentials = $request->validate([
                'username' => ['required', 'string'],
                'password' => ['required', 'string'],
            ]);

            $admin = Admin::where('username', $credentials['username'])->first();

            if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
                return back()->withErrors([
                    'username' => 'Invalid login credentials.',
                ])->onlyInput('username');
            }

            $request->session()->regenerate();
            $request->session()->put('admin_id', $admin->id);
            $request->session()->put('admin_name', $admin->name);

            return redirect()->route('admin.consents.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Admin login failed unexpectedly.', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to login right now. Please try again.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        try {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
        } catch (\Throwable $e) {
            Log::error('Admin logout failed.', [
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('home')->with('error', 'Unable to logout right now. Please try again.');
        }
    }
}