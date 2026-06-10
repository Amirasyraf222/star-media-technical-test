<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Star Media</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fb;
            color: #1f2937;
            padding-bottom: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        body.consent-banner-visible .main-content {
            padding-bottom: 260px;
        }

        body.consent-banner-visible .footer {
            display: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a,
        .nav-logout-btn {
            color: #dbeafe;
            text-decoration: none;
            font-size: 15px;
            font-weight: 400;
            line-height: 1;
            height: 20px;
            display: inline-flex;
            align-items: center;
        }

        .nav-logout-form {
            margin: 0;
            padding: 0;
            height: 20px;
            display: inline-flex;
            align-items: center;
        }

        .nav-logout-btn {
            background: transparent;
            border: 0;
            padding: 0;
            cursor: pointer;
            font-family: Arial, Helvetica, sans-serif;
            appearance: none;
            -webkit-appearance: none;
        }

        .nav-links a:hover,
        .nav-logout-btn:hover {
            color: #ffffff;
        }

        .navbar {
            background: #071633;
            padding: 14px 24px;
        }

        .navbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #dbeafe;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #ffffff;
        }

        .container {
            max-width: 1100px;
            margin: 32px auto;
            padding: 0 20px;
            width: 100%;
        }

        .main-content {
            flex: 1;
        }

        .footer {
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            color: #6b7280;
            font-size: 14px;
        }

        .cookie-banner {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            box-shadow: 0 -8px 24px rgba(15, 23, 42, 0.12);
            padding: 18px 24px;
            z-index: 9999;
            display: none;
        }

        .cookie-banner.active {
            display: block;
        }

        .cookie-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .cookie-text {
            width: 100%;
        }

        .cookie-text h3 {
            margin: 0 0 8px;
            font-size: 18px;
            color: #111827;
        }

        .cookie-text p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: #374151;
            max-width: 850px;
        }

        .cookie-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .cookie-preferences {
            display: none;
            margin-top: 16px;
            border-top: 1px solid #e5e7eb;
            padding-top: 14px;
        }

        .cookie-preferences.active {
            display: block;
        }

        .preference-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .preference-item:last-child {
            border-bottom: none;
        }

        .preference-item strong {
            color: #111827;
            font-size: 14px;
        }

        .preference-item p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #64748b;
        }

        .preference-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .switch-disabled {
            background: #e5e7eb;
            color: #374151;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .preference-save-btn {
            display: none;
        }

        .preference-save-btn.active {
            display: inline-block;
        }

        .btn {
            border: none;
            border-radius: 6px;
            padding: 12px 22px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            min-width: 120px;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-danger {
            background: #1d4ed8;
            color: #ffffff;
        }

        .btn-outline {
            background: #ffffff;
            color: #2563eb;
            border: 1px solid #2563eb;
        }

        @media (max-width: 768px) {

            body.consent-banner-visible .main-content {
                padding-bottom: 420px;
            }

            body {
                padding-bottom: 0;
            }

            .navbar {
                height: auto;
                padding: 14px 18px;
            }

            .navbar-inner {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .cookie-banner {
                left: 12px;
                right: 12px;
                bottom: 12px;
                border: 1px solid #e5e7eb;
                border-radius: 18px;
                padding: 16px;
                max-height: 82vh;
                overflow-y: auto;
            }

            .cookie-inner {
                display: block;
                width: 100%;
            }

            .cookie-text h3 {
                font-size: 17px;
            }

            .cookie-text p {
                font-size: 13px;
                line-height: 1.55;
                max-width: none;
            }

            .cookie-preferences {
                margin-top: 14px;
            }

            .preference-item {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 12px;
                padding: 14px 0;
            }

            .preference-item div {
                flex: 1;
            }

            .preference-item strong {
                font-size: 14px;
            }

            .preference-item p {
                font-size: 12px;
                line-height: 1.5;
            }

            .preference-item input[type="checkbox"] {
                width: 18px;
                height: 18px;
                margin-top: 4px;
                flex-shrink: 0;
            }

            .switch-disabled {
                font-size: 11px;
                padding: 5px 8px;
                margin-top: 4px;
                flex-shrink: 0;
            }

            .cookie-actions {
                display: grid;
                grid-template-columns: 1fr;
                gap: 10px;
                margin-top: 16px;
            }

            .btn {
                width: 100%;
                min-width: 0;
                padding: 12px 14px;
                font-size: 13px;
            }

            .preference-save-btn.active {
                display: block;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="brand">Star Media</a>

            <div class="nav-links">
                @if (session()->has('admin_id'))
                <a href="{{ route('admin.consents.index') }}">Dashboard</a>

                <form method="POST" action="{{ route('admin.logout') }}" style="display:inline; margin:0;">
                    @csrf
                    <button type="submit" class="nav-logout-btn">
                        Logout
                    </button>
                </form>
                @else
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About / Contact</a>
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms & Conditions</a>
                <a href="{{ route('admin.login') }}">Admin</a>
                @endif
            </div>
        </div>
    </nav>

    <main class="container main-content">
        @yield('content')
    </main>

    <div class="footer">
        © {{ date('Y') }} Star Media Practical Test Submission.
    </div>

    <div id="cookieBanner" class="cookie-banner">
        <div class="cookie-inner">
            <div class="cookie-text">
                <h3>We value your privacy</h3>
                <p>
                    Cookies are necessary for this website to function properly, for
                    performance measurement, and to provide you with the best
                    experience. You can accept all cookies, reject optional cookies, or
                    customise your preferences.
                    Please read our
                    <a href="{{ route('privacy') }}" class="inline-link">Privacy Policy</a>
                    and
                    <a href="{{ route('terms') }}" class="inline-link">Terms &amp; Conditions</a>.
                </p>

                <div id="cookiePreferences" class="cookie-preferences">
                    <div class="preference-item">
                        <div>
                            <strong>Essential Cookies</strong>
                            <p>Required for the website and consent function to work.</p>
                        </div>
                        <label class="switch-disabled">Always On</label>
                    </div>

                    <div class="preference-item">
                        <div>
                            <strong>Performance Cookies</strong>
                            <p>Helps improve performance measurement and browsing experience.</p>
                        </div>
                        <input type="checkbox" id="performanceCookies" checked>
                    </div>

                    <div class="preference-item">
                        <div>
                            <strong>Marketing Cookies</strong>
                            <p>Used for optional marketing or personalisation purposes.</p>
                        </div>
                        <input type="checkbox" id="marketingCookies">
                    </div>
                </div>
            </div>

            <div class="cookie-actions">
                <button type="button" class="btn btn-outline" onclick="togglePreferences()">Custom Preferences</button>
                <button type="button" class="btn btn-danger" onclick="declineConsent()">Reject All</button>
                <button type="button" class="btn btn-primary" onclick="acceptConsent()">Accept All</button>
                <button type="button" id="savePreferenceBtn" class="btn btn-primary preference-save-btn" onclick="savePreferences()">
                    Save Preferences
                </button>
            </div>
        </div>
    </div>

    <script>
        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) {
                return parts.pop().split(';').shift();
            }
            return null;
        }

        const consentCookie = getCookie('privacy_consent');
        const declinedCookie = getCookie('privacy_declined');
        const banner = document.getElementById('cookieBanner');

        if (!consentCookie && !declinedCookie) {
            banner.classList.add('active');
            document.body.classList.add('consent-banner-visible');

        }

        function hideCookieBanner() {
            banner.classList.remove('active');
            document.body.classList.remove('consent-banner-visible');

        }

        function togglePreferences() {
            const preferences = document.getElementById('cookiePreferences');
            const saveButton = document.getElementById('savePreferenceBtn');

            preferences.classList.toggle('active');
            saveButton.classList.toggle('active');
        }

        async function savePreferences() {
            const performance = document.getElementById('performanceCookies').checked;
            const marketing = document.getElementById('marketingCookies').checked;

            try {
                const response = await fetch("{{ route('consent.accept') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        performance_cookies: performance,
                        marketing_cookies: marketing
                    })
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    alert(data.message || 'Failed to save preferences.');
                    return;
                }

                hideCookieBanner();

            } catch (error) {
                console.error(error);
                alert('Something went wrong while saving preferences.');
            }
        }

        async function acceptConsent() {
            document.getElementById('performanceCookies').checked = true;
            document.getElementById('marketingCookies').checked = true;

            try {
                const response = await fetch("{{ route('consent.accept') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        performance_cookies: true,
                        marketing_cookies: true
                    })
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    alert(data.message || 'Accept failed.');
                    return;
                }

                hideCookieBanner();

            } catch (error) {
                console.error(error);
                alert('Something went wrong while saving consent.');
            }
        }

        async function declineConsent() {
            try {
                const response = await fetch("{{ route('consent.decline') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    alert(data.message || 'Decline failed.');
                    return;
                }

                hideCookieBanner();

            } catch (error) {
                console.error(error);
                alert('Something went wrong while saving decline choice.');
            }
        }
    </script>
</body>

</html>