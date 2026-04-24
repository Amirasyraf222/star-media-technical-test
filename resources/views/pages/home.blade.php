@extends('layouts.app', ['title' => 'Home'])

@section('content')
<section class="hero">
    <div class="container">
        <h1>This is my implementation of the technical test for the consent tracking.</h1>
        <p>This task fulfils the practical test requirements with four public pages, a privacy consent modal, cookie persistence logic, database storage for accepted consents, and a bonus admin portal for review.</p>
    </div>
</section>

<section class="section">
    <div class="container grid">
        <div class="card">
            <h3>4 Public Pages</h3>
            <p>Includes Home, About / Contact, Privacy Policy, and Terms &amp; Conditions.</p>
        </div>
        <div class="card">
            <h3>Consent Management</h3>
            <p>Users must accept or decline before interacting with the page. Consent message stays pop up until action is taken.</p>
        </div>
        <div class="card">
            <h3>Admin Visibility</h3>
            <p>Accepted consents are stored with GUID, date/time, version, IP address, and user agent for audit purposes.</p>
        </div>
    </div>
</section>
@endsection
