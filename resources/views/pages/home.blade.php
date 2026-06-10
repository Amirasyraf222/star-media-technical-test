@extends('layouts.app', ['title' => 'Home'])

@section('content')
<section class="home-page">
    <div class="hero-card">
        <h1>This is my implementation of the technical test for consent tracking.</h1>

        <p>
            This task fulfils the practical test requirements with four public pages,
            a privacy consent modal, cookie persistence logic, database storage for
            accepted consents, and a bonus admin portal for review.
        </p>
    </div>

    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-number">01</div>
            <h3>4 Public Pages</h3>
            <ul>
                <li>Home page</li>
                <li>About / Contact page</li>
                <li>Privacy Policy page</li>
                <li>Terms &amp; Conditions page</li>
            </ul>
        </div>

        <div class="feature-card">
            <div class="feature-number">02</div>
            <h3>Consent Management</h3>
            <ul>
                <li>Consent banner appears until user action is taken</li>
                <li>User can accept or reject cookies</li>
                <li>Consent decision is stored using browser cookies</li>
                <li>Banner is hidden after user selection</li>
            </ul>
        </div>

        <div class="feature-card">
            <div class="feature-number">03</div>
            <h3>Admin Visibility</h3>
            <ul>
                <li>Accepted consents are stored in the database</li>
                <li>Each consent record includes a GUID</li>
                <li>Date, time, IP address, and user agent are captured</li>
                <li>Admin portal allows consent records to be reviewed</li>
            </ul>
        </div>
    </div>
</section>

<style>
    .home-page {
        min-height: calc(100vh - 180px);
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 28px;
    }

    .hero-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 36px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        border: 1px solid #e5e7eb;
    }

    .hero-card h1 {
        margin: 0;
        color: #0f172a;
        font-size: 42px;
        line-height: 1.15;
        max-width: 950px;
    }

    .hero-card p {
        margin: 20px 0 0;
        color: #334155;
        font-size: 18px;
        line-height: 1.6;
        max-width: 1050px;
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .feature-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 26px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        border: 1px solid #e5e7eb;
    }

    .feature-number {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #071633;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .feature-card h3 {
        margin: 0 0 14px;
        color: #0f172a;
        font-size: 22px;
    }

    .feature-card ul {
        margin: 0;
        padding-left: 20px;
        color: #334155;
        line-height: 1.8;
        font-size: 15px;
    }

    @media (max-width: 900px) {
        .home-page {
            min-height: auto;
            justify-content: flex-start;
        }

        .hero-card h1 {
            font-size: 32px;
        }

        .feature-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection