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

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fb;
            color: #1f2937;
            padding-bottom: 120px;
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
        }

        .footer {
            max-width: 1100px;
            margin: 30px auto 40px;
            padding: 0 20px;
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
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .cookie-text {
            flex: 1;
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
        }

        .inline-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .inline-link:hover {
            text-decoration: underline;
        }

        .cookie-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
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
            body {
                padding-bottom: 240px;
            }

            .navbar-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .cookie-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .cookie-actions {
                width: 100%;
            }

            .btn {
                flex: 1;
                min-width: auto;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="brand">Star Media</a>

            <div class="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About / Contact</a>
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms & Conditions</a>
                <a href="{{ route('admin.login') }}">Admin</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <div class="footer">
        © {{ date('Y') }} Star Media Practical Test Submission. Built with Laravel & PHP 8.
    </div>

    <div id="cookieBanner" class="cookie-banner">
        <div class="cookie-inner">
            <div class="cookie-text">
                <h3>We value your privacy</h3>
                <p>
                    Cookies are necessary for this website to function properly, for
                    performance measurement, and to provide you with the best
                    experience. By continuing to access or use this site, you acknowledge and
                    consent to our use of cookies in accordance with our
                    <a href="{{ route('privacy') }}" class="inline-link">Privacy Policy</a>
                    and
                    <a href="{{ route('terms') }}" class="inline-link">Terms &amp; Conditions</a>.
                </p>
            </div>

            <div class="cookie-actions">
                <button type="button" class="btn btn-danger" onclick="declineConsent()">Reject All</button>
                <button type="button" class="btn btn-primary" onclick="acceptConsent()">Accept All</button>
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
        }

        function hideCookieBanner() {
            banner.classList.remove('active');
        }

        async function acceptConsent() {
            try {
                const response = await fetch("{{ route('consent.accept') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    }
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