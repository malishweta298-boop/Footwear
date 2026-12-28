@extends('super-admin.layouts.app')

@section('title', 'Audit Logs')
@section('page-heading', 'Audit Logs')
@section('page-description', 'Company-wise audit trail and operational activity review.')

@section('content')

<style>
    .audit-page {
        /* Colours matched to your teal sidebar */
        --teal-dark: #0F3A4A;
        --teal: #164A5C;
        --teal-mid: #1E5A6E;
        --teal-light: #2A6F85;
        --accent: #3A8BA3;
        --sky: #7EB8C9;
        --mist: #E8F2F5;
        --card: #FFFFFF;
        --muted: #5E7A85;
        --line: #D4E4EA;
        --green: #2A8B6A;
        --green-bg: #E6F5EF;
        --amber: #9A6A12;
        --amber-bg: #FFF4DF;
        --red: #C0524F;
        --red-bg: #FCECEC;

        color: var(--teal-dark);
        font-family: 'DM Sans', sans-serif;
    }

    .audit-page * { box-sizing: border-box; }
    .audit-page a { text-decoration: none; }

    /* ========== HEADER ========== */
    .audit-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        padding: 22px 24px;
        margin-bottom: 20px;
        border-radius: 16px;
        background: linear-gradient(120deg, var(--teal-dark), var(--teal-mid));
        color: #fff;
        box-shadow: 0 8px 24px rgba(15, 58, 74, 0.18);
    }

    .audit-eyebrow {
        display: block;
        margin-bottom: 6px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--sky);
    }

    .audit-hero h2 {
        margin: 0 0 6px;
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
    }

    .audit-hero p {
        margin: 0;
        font-size: 13px;
        color: rgba(255,255,255,0.78);
        max-width: 520px;
    }

    .audit-hero-icon {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: rgba(255,255,255,0.12);
        font-size: 24px;
        color: var(--sky);
        flex: none;
    }

    /* ========== CARDS ========== */
    .audit-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 15px;
        margin-bottom: 18px;
        box-shadow: 0 2px 10px rgba(15, 58, 74, 0.04);
        overflow: hidden;
    }

    .audit-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        background: #F7FBFC;
    }

    .audit-card-title {
        margin: 0;
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--teal-dark);
    }

    .audit-card-title i {
        margin-right: 8px;
        color: var(--accent);
    }

    .audit-card-desc {
        margin: 4px 0 0;
        font-size: 12px;
        color: var(--muted);
    }

    .audit-card-body {
        padding: 20px;
    }

    .audit-count {
        padding: 6px 12px;
        border-radius: 20px;
        background: var(--mist);
        color: var(--teal-mid);
        font-size: 11px;
        font-weight: 800;
    }

    /* ========== FORM ========== */
    .audit-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .audit-field label {
        font-size: 11px;
        font-weight: 700;
        color: #4A6A75;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .audit-field input,
    .audit-field select {
        height: 42px;
        width: 100%;
        border: 1px solid #D0E0E6;
        border-radius: 9px;
        padding: 0 13px;
        font-size: 13px;
        color: var(--teal-dark);
        background: #fff;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .audit-field input:focus,
    .audit-field select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(58, 139, 163, 0.15);
    }

    .audit-btn {
        height: 42px;
        border: 0;
        border-radius: 9px;
        padding: 0 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .audit-btn-primary {
        background: var(--teal-dark);
        color: #fff;
    }

    .audit-btn-primary:hover {
        background: var(--teal-mid);
    }

    .audit-btn-ghost {
        background: transparent;
        color: var(--accent);
    }

    .audit-btn-ghost:hover {
        background: var(--mist);
        color: var(--teal-dark);
    }

    /* Company selector row */
    .audit-company-form {
        display: flex;
        align-items: flex-end;
        gap: 14px;
        flex-wrap: wrap;
    }

    .audit-company-form .audit-field {
        flex: 1;
        min-width: 260px;
        max-width: 480px;
    }

    /* ========== COMPANY SUMMARY ========== */
    .audit-company-summary {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px 20px;
        margin-bottom: 18px;
        background: linear-gradient(115deg, #F0F7F9, #E8F2F5);
        border: 1px solid #D0E4EA;
        border-radius: 14px;
    }

    .audit-company-avatar {
        width: 48px;
        height: 48px;
        flex: none;
        border-radius: 12px;
        background: #fff;
        color: var(--teal-mid);
        display: grid;
        place-items: center;
        font-size: 18px;
        box-shadow: 0 2px 8px rgba(15, 58, 74, 0.08);
    }

    .audit-company-info {
        flex: 1;
        min-width: 0;
    }

    .audit-company-info > span {
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
        color: var(--muted);
        text-transform: uppercase;
    }

    .audit-company-info h3 {
        margin: 4px 0 3px;
        font-family: 'Outfit', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: var(--teal-dark);
    }

    .audit-company-info p {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
    }

    .audit-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 20px;
        background: var(--green-bg);
        color: var(--green);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ========== FILTERS ========== */
    .audit-filter-grid {
        display: grid;
        grid-template-columns: minmax(200px, 1.8fr) repeat(4, minmax(120px, 1fr)) auto;
        gap: 14px;
        align-items: end;
    }

    /* ========== TABLE ========== */
    .audit-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .audit-table {
        width: 100%;
        min-width: 1180px;
        border-collapse: collapse;
    }

    .audit-table th {
        padding: 13px 16px;
        background: #F3F8FA;
        border-bottom: 1px solid var(--line);
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .audit-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #E8F0F3;
        color: var(--teal-dark);
        font-size: 12.5px;
        vertical-align: middle;
    }

    .audit-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .audit-table tbody tr:hover td {
        background: #F5FAFB;
    }

    .audit-date strong {
        display: block;
        font-weight: 700;
        color: var(--teal-dark);
    }

    .audit-date span {
        display: block;
        margin-top: 3px;
        font-size: 11px;
        color: var(--muted);
    }

    .audit-module {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 6px;
        background: var(--mist);
        color: var(--teal-mid);
        font-size: 11px;
        font-weight: 700;
    }

    .audit-action {
        font-weight: 700;
        font-size: 12px;
        color: var(--teal-dark);
    }

    .audit-description {
        max-width: 280px;
        line-height: 1.45;
        color: #3D5A66;
    }

    .audit-detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 34px;
        padding: 0 12px;
        border: 1px solid #C5DCE3;
        border-radius: 8px;
        background: #fff;
        color: var(--teal-mid);
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .audit-detail-btn:hover {
        background: var(--mist);
        border-color: var(--sky);
        color: var(--teal-dark);
    }

    /* ========== EMPTY / ALERT ========== */
    .audit-empty {
        padding: 48px 20px;
        text-align: center;
        color: var(--muted);
    }

    .audit-empty i {
        display: block;
        margin-bottom: 12px;
        font-size: 28px;
        color: var(--sky);
    }

    .audit-empty strong {
        display: block;
        margin-bottom: 6px;
        color: var(--teal-dark);
        font-size: 15px;
    }

    .audit-empty span {
        font-size: 13px;
    }

    .audit-alert {
        display: flex;
        gap: 14px;
        padding: 16px 18px;
        margin-bottom: 18px;
        background: var(--amber-bg);
        border: 1px solid #F1D9A7;
        border-radius: 12px;
        color: #805D20;
        font-size: 13px;
    }

    .audit-alert i {
        font-size: 20px;
        flex: none;
        margin-top: 2px;
    }

    .audit-alert strong {
        display: block;
        margin-bottom: 4px;
    }

    .audit-alert p {
        margin: 0 0 4px;
    }

    .audit-alert span {
        font-size: 11.5px;
        opacity: 0.85;
    }

    /* ========== PAGINATION ========== */
    .audit-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        padding: 16px 4px 4px;
        border-top: 1px solid var(--line);
        margin-top: 8px;
    }

    .audit-pagination-info {
        font-size: 12px;
        color: var(--muted);
    }

    .audit-pagination-info strong {
        color: var(--teal-dark);
    }

    .audit-pagination-links .pagination {
        display: flex;
        gap: 5px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .audit-pagination-links .page-link {
        min-width: 34px;
        height: 34px;
        padding: 0 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #D0E0E6;
        border-radius: 8px;
        background: #fff;
        color: #4A6A75;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .audit-pagination-links .page-item.active .page-link {
        background: var(--teal-dark);
        border-color: var(--teal-dark);
        color: #fff;
    }

    .audit-pagination-links .page-item.disabled .page-link {
        color: #A8BDC5;
        background: #F5F9FA;
        cursor: not-allowed;
    }

    /* ========== MODAL ========== */
    .audit-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(10, 35, 45, 0.58);
        padding: 24px;
        align-items: center;
        justify-content: center;
    }

    .audit-modal.show {
        display: flex;
    }

    .audit-modal-card {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-width: 680px;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
    }

    .audit-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 22px;
        border-bottom: 1px solid var(--line);
        background: #F7FBFC;
    }

    .audit-modal-header span {
        display: block;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        color: var(--muted);
        text-transform: uppercase;
    }

    .audit-modal-header h4 {
        margin: 4px 0 0;
        font-family: 'Outfit', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--teal-dark);
    }

    .audit-modal-close {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 9px;
        background: #E8F0F3;
        color: #5E7A85;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
    }

    .audit-modal-close:hover {
        background: #D4E4EA;
        color: var(--teal-dark);
    }

    .audit-modal-body {
        padding: 20px 22px 24px;
    }

    .audit-detail-section {
        margin-bottom: 20px;
    }

    .audit-detail-section:last-child {
        margin-bottom: 0;
    }

    .audit-detail-section h5 {
        margin: 0 0 10px;
        font-size: 12px;
        font-weight: 800;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .audit-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .audit-detail-item {
        padding: 12px 13px;
        border: 1px solid #DCE8ED;
        border-radius: 9px;
        background: #F7FBFC;
    }

    .audit-detail-item span {
        display: block;
        margin-bottom: 5px;
        font-size: 10px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .audit-detail-item strong {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--teal-dark);
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .audit-detail-wide {
        grid-column: 1 / -1;
    }

    .audit-json-list {
        display: grid;
        gap: 7px;
    }

    .audit-json-row {
        display: grid;
        grid-template-columns: minmax(120px, 0.8fr) minmax(0, 1.5fr);
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid #DCE8ED;
        border-radius: 8px;
        background: #F7FBFC;
        font-size: 12px;
    }

    .audit-json-key {
        color: var(--muted);
        font-weight: 700;
    }

    .audit-json-value {
        color: var(--teal-dark);
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .audit-json-empty {
        padding: 14px;
        border: 1px dashed #C5DCE3;
        border-radius: 8px;
        color: var(--muted);
        background: #F9FCFD;
        font-size: 12.5px;
        text-align: center;
    }

    .audit-agent-box {
        padding: 13px 14px;
        border: 1px solid #DCE8ED;
        border-radius: 9px;
        background: #F7FBFC;
        color: #4A6A75;
        font-size: 12.5px;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1200px) {
        .audit-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .audit-hero {
            padding: 18px;
        }

        .audit-hero-icon {
            display: none;
        }

        .audit-company-form {
            flex-direction: column;
            align-items: stretch;
        }

        .audit-company-form .audit-field {
            max-width: none;
        }

        .audit-filter-grid {
            grid-template-columns: 1fr 1fr;
        }

        .audit-company-summary {
            flex-wrap: wrap;
        }

        .audit-detail-grid {
            grid-template-columns: 1fr;
        }

        .audit-json-row {
            grid-template-columns: 1fr;
            gap: 4px;
        }
    }

    @media (max-width: 480px) {
        .audit-filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="audit-page">

    {{-- HERO --}}
    <div class="audit-hero">
        <div>
            <span class="audit-eyebrow">SYSTEM CONTROL / AUDIT LOGS</span>
            <h2>Audit Log Directory</h2>
            <p>Review company activities, user actions and operational changes from their respective databases.</p>
        </div>
        <div class="audit-hero-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>
    </div>

    {{-- COMPANY SELECTOR --}}
    <div class="audit-card">
        <div class="audit-card-head">
            <div>
                <h3 class="audit-card-title"><i class="fas fa-building"></i> Select Company</h3>
                <p class="audit-card-desc">Choose a registered company to inspect its audit records.</p>
            </div>
        </div>
        <div class="audit-card-body">
            <form method="GET" action="{{ route('super-admin.audit-logs.index') }}" class="audit-company-form">
                <div class="audit-field">
                    <label for="company_id">Registered Company</label>
                    <select name="company_id" id="company_id" required>
                        <option value="">Choose a company</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}"
                                @selected((string) $companyId === (string) $company->id)>
                                {{ $company->company_name }} ({{ $company->company_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="audit-btn audit-btn-primary">
                    <i class="fas fa-search"></i> View Audit Logs
                </button>
            </form>
        </div>
    </div>

    {{-- CONNECTION ERROR --}}
    @if($connectionError)
        <div class="audit-alert">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Unable to load company audit records</strong>
                <p>{{ $connectionError }}</p>
                <span>Check the selected company's database connection and activity log table.</span>
            </div>
        </div>
    @endif

    @if($selectedCompany && !$connectionError)

        {{-- SELECTED COMPANY --}}
        <div class="audit-company-summary">
            <div class="audit-company-avatar">
                <i class="fas fa-building"></i>
            </div>
            <div class="audit-company-info">
                <span>Selected Company</span>
                <h3>{{ $selectedCompany->company_name }}</h3>
                <p>
                    Company Code: {{ $selectedCompany->company_code }}
                    &nbsp;•&nbsp;
                    Database: {{ $selectedCompany->database_name }}
                </p>
            </div>
            <span class="audit-status">
                <i class="fas fa-check-circle"></i> Connected
            </span>
        </div>

        {{-- FILTERS --}}
        <div class="audit-card">
            <div class="audit-card-head">
                <div>
                    <h3 class="audit-card-title"><i class="fas fa-filter"></i> Filter Audit Records</h3>
                    <p class="audit-card-desc">Narrow down records using the available filters.</p>
                </div>
                <a href="{{ route('super-admin.audit-logs.index', ['company_id' => $selectedCompany->id]) }}"
                   class="audit-btn audit-btn-ghost">
                    <i class="fas fa-undo"></i> Reset Filters
                </a>
            </div>
            <div class="audit-card-body">
                <form method="GET" action="{{ route('super-admin.audit-logs.index') }}" class="audit-filter-grid">
                    <input type="hidden" name="company_id" value="{{ $selectedCompany->id }}">

                    <div class="audit-field">
                        <label>Search</label>
                        <input type="text" name="search"
                               value="{{ $filters['search'] }}"
                               placeholder="Description, user, module or IP">
                    </div>

                    <div class="audit-field">
                        <label>Module</label>
                        <select name="module">
                            <option value="">All Modules</option>
                            @foreach($modules as $module)
                                <option value="{{ $module }}" @selected($filters['module'] === $module)>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="audit-field">
                        <label>Action</label>
                        <select name="action">
                            <option value="">All Actions</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" @selected($filters['action'] === $action)>
                                    {{ ucfirst(str_replace('_', ' ', $action)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="audit-field">
                        <label>From Date</label>
                        <input type="date" name="from_date" value="{{ $filters['from_date'] }}">
                    </div>

                    <div class="audit-field">
                        <label>To Date</label>
                        <input type="date" name="to_date" value="{{ $filters['to_date'] }}">
                    </div>

                    <div>
                        <button type="submit" class="audit-btn audit-btn-primary">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- RECORDS TABLE --}}
        <div class="audit-card">
            <div class="audit-card-head">
                <div>
                    <h3 class="audit-card-title"><i class="fas fa-history"></i> Company Activity Records</h3>
                    <p class="audit-card-desc">Read-only records retrieved from the selected company's database.</p>
                </div>
                <span class="audit-count">{{ $logs->total() }} Records</span>
            </div>

            <div class="audit-table-wrap">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th>Date &amp; Time</th>
                            <th>User</th>
                            <th>Branch</th>
                            <th>Module</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th style="text-align:center;width:130px;">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="audit-date">
                                    <strong>{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y') }}</strong>
                                    <span>{{ \Carbon\Carbon::parse($log->created_at)->format('h:i A') }}</span>
                                </td>
                                <td>{{ $log->user_name ?? 'Deleted / Unknown User' }}</td>
                                <td>{{ $log->branch_name ?? '—' }}</td>
                                <td>
                                    <span class="audit-module">{{ $log->module ?? 'General' }}</span>
                                </td>
                                <td>
                                    <span class="audit-action">
                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </td>
                                <td class="audit-description">
                                    {{ $log->description ?? 'No description available' }}
                                </td>
                                <td>{{ $log->ip_address ?? '—' }}</td>
                                <td style="text-align:center;">
                                    <button type="button"
                                            class="audit-detail-btn"
                                            onclick="showAuditDetails(this)"
                                            data-old="{{ json_encode($log->old_values ?? [], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                            data-new="{{ json_encode($log->new_values ?? [], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                            data-agent="{{ $log->user_agent ?? '' }}"
                                            data-subject="{{ $log->subject_type ?? '' }}"
                                            data-subject-id="{{ $log->subject_id ?? '' }}"
                                            data-date="{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, h:i A') }}"
                                            data-user="{{ $log->user_name ?? 'Deleted / Unknown User' }}"
                                            data-branch="{{ $log->branch_name ?? '—' }}"
                                            data-module="{{ $log->module ?? 'General' }}"
                                            data-action="{{ ucfirst(str_replace('_', ' ', $log->action)) }}"
                                            data-description="{{ $log->description ?? 'No description available' }}"
                                            data-ip="{{ $log->ip_address ?? '—' }}">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="audit-empty">
                                        <i class="fas fa-clipboard-list"></i>
                                        <strong>No audit records found</strong>
                                        <span>Try changing the filters or check another company.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="audit-card-body" style="padding-top:0;">
                    <div class="audit-pagination">
                        <div class="audit-pagination-info">
                            Showing
                            <strong>{{ $logs->firstItem() }}</strong>
                            to
                            <strong>{{ $logs->lastItem() }}</strong>
                            of
                            <strong>{{ $logs->total() }}</strong>
                            records
                        </div>
                        <div class="audit-pagination-links">
                            {{ $logs->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            @elseif($logs->total() > 0)
                <div class="audit-card-body" style="padding-top:0;">
                    <div class="audit-pagination-info" style="text-align:right;">
                        Showing {{ $logs->total() }} records
                    </div>
                </div>
            @endif
        </div>

        {{-- DETAILS MODAL --}}
        <div class="audit-modal" id="auditDetailsModal" aria-hidden="true">
            <div class="audit-modal-card">
                <div class="audit-modal-header">
                    <div>
                        <span>Audit Record</span>
                        <h4>Activity Details</h4>
                    </div>
                    <button type="button" class="audit-modal-close" onclick="closeAuditDetails()" aria-label="Close">
                        &times;
                    </button>
                </div>
                <div class="audit-modal-body">
                    <div class="audit-detail-section">
                        <h5>Activity Information</h5>
                        <div class="audit-detail-grid">
                            <div class="audit-detail-item"><span>Date &amp; Time</span><strong id="auditDate">—</strong></div>
                            <div class="audit-detail-item"><span>User</span><strong id="auditUser">—</strong></div>
                            <div class="audit-detail-item"><span>Branch</span><strong id="auditBranch">—</strong></div>
                            <div class="audit-detail-item"><span>Module</span><strong id="auditModule">—</strong></div>
                            <div class="audit-detail-item"><span>Action</span><strong id="auditAction">—</strong></div>
                            <div class="audit-detail-item"><span>IP Address</span><strong id="auditIp">—</strong></div>
                            <div class="audit-detail-item audit-detail-wide"><span>Description</span><strong id="auditDescription">—</strong></div>
                        </div>
                    </div>

                    <div class="audit-detail-section">
                        <h5>Old Values</h5>
                        <div id="auditOldValues" class="audit-json-list"></div>
                    </div>

                    <div class="audit-detail-section">
                        <h5>New Values</h5>
                        <div id="auditNewValues" class="audit-json-list"></div>
                    </div>

                    <div class="audit-detail-section">
                        <h5>Subject Information</h5>
                        <div class="audit-detail-grid">
                            <div class="audit-detail-item"><span>Subject Type</span><strong id="auditSubject">—</strong></div>
                            <div class="audit-detail-item"><span>Record ID</span><strong id="auditSubjectId">—</strong></div>
                        </div>
                    </div>

                    <div class="audit-detail-section">
                        <h5>Browser / Device Information</h5>
                        <div class="audit-agent-box" id="auditAgent">Not available</div>
                    </div>
                </div>
            </div>
        </div>

    @elseif(!$selectedCompany && !$connectionError)

        <div class="audit-card">
            <div class="audit-empty">
                <i class="fas fa-building"></i>
                <strong>Select a Company to Continue</strong>
                <span>Choose a registered company above to view its audit history.</span>
            </div>
        </div>

    @endif

</div>

<script>
function parseAuditData(value) {
    if (!value) return {};
    try {
        let parsed = JSON.parse(value);
        if (typeof parsed === 'string') {
            try { parsed = JSON.parse(parsed); } catch (e) { return { Value: parsed }; }
        }
        return parsed && typeof parsed === 'object' ? parsed : { Value: parsed };
    } catch (e) {
        return { Value: value };
    }
}

function formatAuditLabel(value) {
    return String(value)
        .replace(/_/g, ' ')
        .replace(/([a-z])([A-Z])/g, '$1 $2')
        .replace(/^./, c => c.toUpperCase());
}

function formatAuditValue(value) {
    if (value === null || value === undefined || value === '') return '—';
    if (typeof value === 'object') return JSON.stringify(value, null, 2);
    if (typeof value === 'boolean') return value ? 'Yes' : 'No';
    return String(value);
}

function renderAuditValues(elementId, data) {
    const container = document.getElementById(elementId);
    if (!container) return;
    container.replaceChildren();

    const entries = data && typeof data === 'object' ? Object.entries(data) : [];
    if (!entries.length) {
        const empty = document.createElement('div');
        empty.className = 'audit-json-empty';
        empty.textContent = 'No values recorded for this activity.';
        container.appendChild(empty);
        return;
    }

    entries.forEach(([key, value]) => {
        const row = document.createElement('div');
        row.className = 'audit-json-row';

        const label = document.createElement('div');
        label.className = 'audit-json-key';
        label.textContent = formatAuditLabel(key);

        const content = document.createElement('div');
        content.className = 'audit-json-value';
        content.textContent = formatAuditValue(value);

        row.append(label, content);
        container.appendChild(row);
    });
}

function setAuditText(id, value, fallback = '—') {
    const el = document.getElementById(id);
    if (el) el.textContent = value || fallback;
}

function showAuditDetails(button) {
    renderAuditValues('auditOldValues', parseAuditData(button.dataset.old));
    renderAuditValues('auditNewValues', parseAuditData(button.dataset.new));

    setAuditText('auditDate', button.dataset.date);
    setAuditText('auditUser', button.dataset.user);
    setAuditText('auditBranch', button.dataset.branch);
    setAuditText('auditModule', button.dataset.module);
    setAuditText('auditAction', button.dataset.action);
    setAuditText('auditIp', button.dataset.ip);
    setAuditText('auditDescription', button.dataset.description);
    setAuditText('auditSubject', button.dataset.subject);
    setAuditText('auditSubjectId', button.dataset.subjectId);
    setAuditText('auditAgent', button.dataset.agent, 'Browser information not available');

    const modal = document.getElementById('auditDetailsModal');
    modal.classList.add('show');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeAuditDetails() {
    const modal = document.getElementById('auditDetailsModal');
    if (!modal) return;
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeAuditDetails();
});

document.addEventListener('click', e => {
    const modal = document.getElementById('auditDetailsModal');
    if (modal && e.target === modal) closeAuditDetails();
});
</script>

@endsection