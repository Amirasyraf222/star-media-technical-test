@extends('layouts.app', ['title' => 'Privacy Policy'])

@section('content')
<section class="section">
    <div class="container content-card policy-card">
        <h1>Privacy Policy</h1>

        <div class="policy-section">
            <h3>Cookie Usage</h3>
            <ul>
                <li>We use cookies to support essential site functionality.</li>
                <li>We use cookies to improve performance measurement.</li>
                <li>We use cookies to provide a better browsing experience.</li>
            </ul>
        </div>

        <div class="policy-section">
            <h3>Accepted Consent</h3>
            <ul>
                <li>When you accept, a cookie containing a GUID is stored for one year.</li>
                <li>When you accept, a consent timestamp is stored for one year.</li>
                <li>When you accept, a consent version is stored for one year.</li>
                <li>Accepted consent details are also recorded in the database for compliance tracking.</li>
            </ul>
        </div>

        <div class="policy-section">
            <h3>Declined Consent</h3>
            <ul>
                <li>If consent is declined, a one-day cookie is stored.</li>
                <li>The prompt can reappear after expiry.</li>
            </ul>
        </div>
    </div>
</section>

<style>
    .policy-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 34px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        border: 1px solid #e5e7eb;
    }

    .policy-card h1 {
        margin-top: 0;
        margin-bottom: 24px;
        color: #0f172a;
        font-size: 36px;
    }

    .policy-section {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .policy-section h3 {
        margin: 0 0 12px;
        color: #0f172a;
        font-size: 22px;
    }

    .policy-section ul {
        margin: 0;
        padding-left: 22px;
        color: #334155;
        line-height: 1.8;
        font-size: 16px;
    }

    .policy-note {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e3a8a;
        padding: 18px;
        border-radius: 14px;
        line-height: 1.6;
    }
</style>
@endsection