@extends('layouts.app', ['title' => 'Admin Login', 'showConsentBanner' => false])

@section('content')
<style>
    .login-page {
        min-height: 72vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .login-card {
        width: 100%;
        max-width: 460px;
        background: #ffffff;
        border-radius: 24px;
        padding: 34px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
        border: 1px solid #e5e7eb;
    }

    .login-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 18px;
    }

    .login-card h1 {
        margin: 0;
        font-size: 30px;
        color: #0f172a;
    }

    .login-card p {
        margin: 8px 0 24px;
        color: #64748b;
        line-height: 1.5;
    }

    .field {
        margin-bottom: 18px;
    }

    .field label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
    }

    .field input {
        width: 100%;
        height: 46px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 0 14px;
        font-size: 15px;
        outline: none;
        background: #f8fafc;
    }

    .field input:focus {
        border-color: #2563eb;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .login-btn {
        width: 100%;
        height: 48px;
        border: none;
        border-radius: 12px;
        background: #2563eb;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        margin-top: 6px;
    }

    .login-btn:hover {
        background: #1d4ed8;
    }

    .flash {
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 18px;
        font-size: 14px;
        font-weight: 600;
    }

    .flash-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .flash-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
</style>

<div class="login-page">
    <div class="login-card">
        <div class="login-icon">🔐</div>

        <h1>Admin Login</h1>
        <p>Sign in to manage and review consent records.</p>

        @if (session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Enter admin username"
                    required
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >
            </div>

            <button class="login-btn" type="submit">Login</button>
        </form>
    </div>
</div>
@endsection