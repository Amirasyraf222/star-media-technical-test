@extends('layouts.app', ['title' => 'Admin Consents', 'showConsentBanner' => false])

@section('content')
<style>
    .status-badge {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .status-accepted {
        background: #dcfce7;
        color: #166534;
    }

    .status-declined {
        background: #fee2e2;
        color: #991b1b;
    }

    .admin-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 32px 20px 60px;
    }

    .admin-header {
        background: linear-gradient(135deg, #0f172a, #1d4ed8);
        color: white;
        border-radius: 22px;
        padding: 28px 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
    }

    .admin-title {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
    }

    .admin-subtitle {
        margin-top: 6px;
        color: #dbeafe;
        font-size: 14px;
    }

    .logout-btn {
        background: white;
        color: #1d4ed8;
        border: none;
        border-radius: 12px;
        padding: 12px 22px;
        font-weight: 700;
        cursor: pointer;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin: 24px 0;
    }

    .summary-card {
        background: white;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
        border: 1px solid #e5e7eb;
    }

    .summary-label {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .summary-value {
        color: #0f172a;
        font-size: 28px;
        font-weight: 800;
    }

    .content-card {
        background: white;
        border-radius: 22px;
        padding: 28px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        border: 1px solid #e5e7eb;
    }

    .section-title {
        margin: 0;
        font-size: 26px;
        color: #0f172a;
    }

    .section-desc {
        margin: 8px 0 22px;
        color: #64748b;
    }

    .table-wrap {
        overflow-x: auto;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    thead {
        background: #f8fafc;
    }

    th {
        text-align: left;
        padding: 16px;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #475569;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #0f172a;
        vertical-align: top;
        font-size: 14px;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    .id-badge {
        background: #eff6ff;
        color: #1d4ed8;
        padding: 6px 10px;
        border-radius: 999px;
        font-weight: 700;
        display: inline-block;
    }

    .guid-cell {
        min-width: 220px;
        max-width: 260px;
    }

    .guid-text {
        font-family: monospace;
        font-size: 13px;
        color: #334155;
        overflow-wrap: anywhere;
        word-break: normal;
        white-space: normal;
        line-height: 1.5;
        display: inline-block;
    }

    .version-badge {
        background: #dcfce7;
        color: #166534;
        padding: 6px 10px;
        border-radius: 999px;
        font-weight: 700;
        display: inline-block;
    }

    .user-agent {
        color: #475569;
        max-width: 360px;
        line-height: 1.5;
    }

    .empty-state {
        text-align: center;
        padding: 34px;
        color: #64748b;
    }

    .custom-pagination {
        margin-top: 22px;
        font-size: 14px;
        color: #334155;
    }

    .pagination-links {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pagination-links a {
        color: #1d4ed8;
        text-decoration: none;
        font-weight: 700;
    }

    .pagination-links a:hover {
        text-decoration: underline;
    }

    .disabled-link {
        color: #94a3b8;
        font-weight: 700;
    }

    .page-info {
        color: #475569;
    }

    .result-info {
        margin-top: 8px;
        color: #64748b;
    }

    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            min-width: 900px;
        }

        .guid-cell {
            min-width: 230px;
            max-width: 260px;
        }

        .content-card {
            padding: 20px;
        }
    }
</style>

@php
$latestConsent = $consents->first();
@endphp

<div class="admin-page">
    <div class="admin-header">
        <div>
            <h1 class="admin-title">Consent Admin Portal</h1>
            <div class="admin-subtitle">
                Logged in as {{ session('admin_name') }}
            </div>
        </div>
        <!-- 
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="logout-btn" type="submit">Logout</button>
        </form> -->
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-label">Total Submitted Consents</div>
            <div class="summary-value">{{ $consents->total() }}</div>
        </div>

    </div>

    <div class="content-card">
        <h2 class="section-title">Submitted Consents</h2>
        <p class="section-desc">
            This page shows submitted consent stored in the database.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>GUID</th>
                        <th>Status</th>
                        <th>Consented At</th>
                        <th>Expires At</th>
                        <th>Cookie Duration</th>
                        <th>Performance Cookies</th>
                        <th>Marketing Cookies</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($consents as $index => $consent)
                    <tr>
                        <td>
                            <span class="id-badge">
                                {{ ($consents->firstItem() ?? 1) + $index }}
                            </span>
                        </td>

                        <td class="guid-cell">
                            <span class="guid-text">{{ $consent->guid }}</span>
                        </td>
                        <td>
                            <span class="status-badge 
                                {{ $consent->status === 'accepted' ? 'status-accepted' : 'status-declined' }}">
                                {{ ucfirst($consent->status) }}
                            </span>
                        </td>
                        <td>
                            {{ $consent->consented_at?->format('Y-m-d H:i:s') ?? '-' }}
                        </td>
                        <td>
                            {{ $consent->expires_at ? \Carbon\Carbon::parse($consent->expires_at)->format('Y-m-d H:i:s') : '-' }}
                        </td>
                        <td>{{ $consent->cookie_duration ?? '-' }}</td>

                        <td>
                            <span class="status-badge {{ $consent->performance_cookies ? 'status-accepted' : 'status-declined' }}">
                                {{ $consent->performance_cookies ? 'Yes' : 'No' }}
                            </span>
                        </td>

                        <td>
                            <span class="status-badge {{ $consent->marketing_cookies ? 'status-accepted' : 'status-declined' }}">
                                {{ $consent->marketing_cookies ? 'Yes' : 'No' }}
                            </span>
                        </td>

                        <td>{{ $consent->ip_address ?? '-' }}</td>
                        <td>
                            <div class="user-agent">
                                {{ \Illuminate\Support\Str::limit($consent->user_agent, 80) }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="empty-state">
                            No accepted consents yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="custom-pagination">
            <div class="pagination-links">
                @if ($consents->onFirstPage())
                <span class="disabled-link">Previous</span>
                @else
                <a href="{{ $consents->previousPageUrl() }}">Previous</a>
                @endif

                <span class="page-info">
                    Page {{ $consents->currentPage() }} of {{ $consents->lastPage() }}
                </span>

                @if ($consents->hasMorePages())
                <a href="{{ $consents->nextPageUrl() }}">Next</a>
                @else
                <span class="disabled-link">Next</span>
                @endif
            </div>

            <div class="result-info">
                Showing {{ $consents->firstItem() }} to {{ $consents->lastItem() }} of {{ $consents->total() }} results
            </div>
        </div>
    </div>
</div>
@endsection