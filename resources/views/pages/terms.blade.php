@extends('layouts.app', ['title' => 'Terms & Conditions'])

@section('content')
<section class="section">
    <div class="container content-card terms-card">
        <h1>Terms &amp; Conditions</h1>

        <div class="terms-section">
            <h3>Website Usage</h3>
            <ul>
                <li>By using this website, you agree to the terms described on this page.</li>
                <li>The site is provided as a demonstration for the practical assessment.</li>
                <li>Content may be updated.</li>
            </ul>
        </div>

        <div class="terms-section">
            <h3>Cookie Consent</h3>
            <ul>
                <li>Users who continue to browse after accepting the consent message acknowledge the use of cookies.</li>
                <li>The use of cookies is according to these terms and the privacy statement.</li>
            </ul>
        </div>

        <div class="terms-section">
            <h3>Consent Versioning</h3>
            <ul>
                <li>Cookie consent versioning can be incremented if policy wording changes in the future.</li>
            </ul>
        </div>
    </div>
</section>

<style>
    .terms-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 34px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        border: 1px solid #e5e7eb;
    }

    .terms-card h1 {
        margin-top: 0;
        margin-bottom: 24px;
        color: #0f172a;
        font-size: 36px;
    }

    .terms-section {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .terms-section h3 {
        margin: 0 0 12px;
        color: #0f172a;
        font-size: 22px;
    }

    .terms-section ul {
        margin: 0;
        padding-left: 22px;
        color: #334155;
        line-height: 1.8;
        font-size: 16px;
    }
</style>
@endsection