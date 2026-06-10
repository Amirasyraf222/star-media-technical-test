@extends('layouts.app', ['title' => 'About / Contact'])

@section('content')
<section class="section">
    <div class="container content-card about-card">
        <h1>About Us / Contact Us</h1>

        <div class="about-section">
            <h3>About This Website</h3>
            <ul>
                <li>This is a technical test for Star Media Berhad.</li>
            </ul>
        </div>

        <div class="about-section">
            <h3>Contact Information</h3>

            <div class="contact-grid">
                <div class="contact-item contact-item-full">
                    <span class="contact-label">Email</span>
                    <span class="contact-value">amirasyrafhalim2221995@gmail.com</span>
                </div>

                <div class="contact-item">
                    <span class="contact-label">Phone</span>
                    <span class="contact-value">+60127335606</span>
                </div>

                <div class="contact-item">
                    <span class="contact-label">Address</span>
                    <span class="contact-value">Kuala Lumpur, Malaysia</span>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .about-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 34px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        border: 1px solid #e5e7eb;
    }

    .about-card h1 {
        margin-top: 0;
        margin-bottom: 24px;
        color: #0f172a;
        font-size: 36px;
    }

    .about-section {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .about-section h3 {
        margin: 0 0 12px;
        color: #0f172a;
        font-size: 22px;
    }

    .about-section ul {
        margin: 0;
        padding-left: 22px;
        color: #334155;
        line-height: 1.8;
        font-size: 16px;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .contact-item {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 18px;
    }

    .contact-item-full {
        grid-column: 1 / -1;
    }

    .contact-label {
        display: block;
        color: #64748b;
        font-size: 14px;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .contact-value {
        display: block;
        color: #0f172a;
        font-size: 16px;
        font-weight: 600;
        word-break: normal;
        overflow-wrap: break-word;
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .about-card {
            padding: 24px;
        }

        .about-card h1 {
            font-size: 30px;
        }

        .contact-grid {
            grid-template-columns: 1fr;
        }

        .contact-item-full {
            grid-column: auto;
        }
    }
</style>
@endsection