
@extends('super-admin.layouts.app')

@section('title', 'Audit Logs')
@section('page-heading', 'Audit Logs')
@section('page-description', 'Company-wise audit trail and operational activity review.')

@section('content')

<div class="audit-page">

    {{-- PAGE HEADER --}}
    <div class="audit-hero">
        <div>
            <span class="audit-eyebrow">SYSTEM CONTROL / AUDIT LOGS</span>
            <h2>Audit Log Directory</h2>
            <p>Review company activities, user actions and operational changes from their respective databases.</p>
        </div>
        <div class="audit-hero-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
    </div>

    {{-- COMPANY SELECTOR --}}
    <div class="audit-panel">
        <div class="audit-panel-heading">
            <div>
                <h4><i class="fas fa-building"></i> Select Company</h4>
                <p>Select a company to inspect its audit records.</p>
            </div>
        </div>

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

    {{-- SELECTED COMPANY --}}
    @if($selectedCompany && !$connectionError)

        <div class="audit-company-summary">
            <div class="audit-company-avatar">
                <i class="fas fa-building"></i>
            </div>

            <div class="audit-company-info">
                <span>SELECTED COMPANY</span>
                <h3>{{ $selectedCompany->company_name }}</h3>
                <p>
                    Company Code: {{ $selectedCompany->company_code }}
                    <span class="audit-dot">•</span>
                    Database: {{ $selectedCompany->database_name }}
                </p>
            </div>

            <span class="audit-status">
                <i class="fas fa-check-circle"></i> Connected
            </span>
        </div>

        {{-- FILTERS --}}
        <div class="audit-panel">
            <div class="audit-panel-heading">
                <div>
                    <h4><i class="fas fa-filter"></i> Filter Audit Records</h4>
                    <p>Narrow down records using the available filters.</p>
                </div>

                <a href="{{ route('super-admin.audit-logs.index', ['company_id' => $selectedCompany->id]) }}"
                   class="audit-reset">
                    <i class="fas fa-undo"></i> Reset Filters
                </a>
            </div>

            <form method="GET" action="{{ route('super-admin.audit-logs.index') }}" class="audit-filter-grid">
                <input type="hidden" name="company_id" value="{{ $selectedCompany->id }}">

                <div class="audit-field audit-search-field">
                    <label>Search</label>
                    <input type="text" name="search"
                           value="{{ $filters['search'] }}"
                           placeholder="Search description, user, module or IP">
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

                <div class="audit-filter-actions">
                    <button type="submit" class="audit-btn audit-btn-primary">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>

        {{-- AUDIT RECORDS --}}
        <div class="audit-panel audit-record-panel">
            <div class="audit-panel-heading">
                <div>
                    <h4><i class="fas fa-history"></i> Company Activity Records</h4>
                    <p>Read-only records retrieved from the selected company's database.</p>
                </div>

                <span class="audit-record-count">
                    {{ $logs->total() }} Records
                </span>
            </div>

            <div class="audit-table-wrapper">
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
                            <th class="audit-details-heading">Details</th>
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
                                    <span class="audit-module">
                                        {{ $log->module ?? 'General' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="audit-action">
                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </td>

                                <td class="audit-description">
                                    {{ $log->description ?? 'No description available' }}
                                </td>

                                <td class="audit-ip">
                                    {{ $log->ip_address ?? '—' }}
                                </td>

                                <td class="audit-details-cell">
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
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="audit-empty">
                                    <i class="fas fa-clipboard-list"></i>
                                    <strong>No audit records found</strong>
                                    <span>Try changing the filters or check another company.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($logs->hasPages())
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
            @else
                <div class="audit-pagination-info audit-single-page-info">
                    Showing {{ $logs->total() }} records
                </div>
            @endif
        </div>

        {{-- DETAILS MODAL --}}
        <div class="audit-modal" id="auditDetailsModal" aria-hidden="true">
            <div class="audit-modal-card">

                <div class="audit-modal-header">
                    <div>
                        <span>AUDIT RECORD</span>
                        <h4>Activity Details</h4>
                    </div>

                    <button type="button" onclick="closeAuditDetails()" aria-label="Close">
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

        <div class="audit-empty-state">
            <i class="fas fa-building"></i>
            <h4>Select a Company to Continue</h4>
            <p>Choose a registered company above to view its audit history.</p>
        </div>

    @endif

</div>

<style>
.audit-page {
    font-family: 'DM Sans', sans-serif;
    color: #263B55;
}

/* HERO */
.audit-hero {
    background: linear-gradient(120deg, #12294A, #24507F);
    color: #fff;
    border-radius: 15px;
    padding: 27px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
}

.audit-eyebrow {
    font-size: 10px;
    letter-spacing: 1.5px;
    color: #B9D0EA;
    font-weight: 700;
}

.audit-hero h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 25px;
    font-weight: 700;
    margin: 8px 0;
}

.audit-hero p {
    color: #DCE8F4;
    font-size: 13px;
    margin: 0;
}

.audit-hero-icon {
    font-size: 42px;
    color: #B9D0EA;
    padding-right: 12px;
}

/* PANELS */
.audit-panel {
    background: #fff;
    border: 1px solid #E1E9F2;
    border-radius: 13px;
    padding: 21px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(18,41,74,.035);
}

.audit-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.audit-panel-heading h4 {
    font-family: 'Outfit', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #12294A;
    margin: 0 0 5px;
}

.audit-panel-heading h4 i {
    color: #3F73AD;
    margin-right: 7px;
}

.audit-panel-heading p {
    font-size: 12px;
    color: #8291A4;
    margin: 0;
}

/* FORMS */
.audit-company-form {
    display: flex;
    align-items: end;
    gap: 13px;
}

.audit-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
}

.audit-company-form .audit-field {
    width: min(440px, 100%);
}

.audit-field label {
    font-size: 11px;
    font-weight: 700;
    color: #52647A;
}

.audit-field input,
.audit-field select {
    height: 40px;
    width: 100%;
    border: 1px solid #DCE5EF;
    border-radius: 7px;
    padding: 0 11px;
    color: #263B55;
    font-size: 12px;
    background: #fff;
    outline: none;
}

.audit-field input:focus,
.audit-field select:focus {
    border-color: #3F73AD;
    box-shadow: 0 0 0 3px rgba(63,115,173,.09);
}

.audit-btn {
    height: 40px;
    border: 0;
    border-radius: 7px;
    padding: 0 17px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
    white-space: nowrap;
}

.audit-btn-primary {
    background: #17375C;
    color: #fff !important;
}

.audit-btn-primary:hover {
    background: #24507F;
    color: #fff !important;
}

/* COMPANY SUMMARY */
.audit-company-summary {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 17px 20px;
    background: #F5F8FC;
    border: 1px solid #DCE8F4;
    border-radius: 11px;
    margin-bottom: 20px;
}

.audit-company-avatar {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #DCE8F4;
    color: #24507F;
    display: grid;
    place-items: center;
    font-size: 18px;
}

.audit-company-info {
    flex: 1;
    min-width: 0;
}

.audit-company-info > span {
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #7D91A9;
}

.audit-company-info h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 17px;
    color: #12294A;
    margin: 3px 0;
    font-weight: 700;
}

.audit-company-info p {
    color: #72849A;
    font-size: 11px;
    margin: 0;
    overflow-wrap: anywhere;
}

.audit-dot {
    padding: 0 5px;
}

.audit-status {
    background: #E6F4EC;
    color: #267449;
    border-radius: 20px;
    padding: 7px 11px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.audit-status i {
    margin-right: 4px;
}

/* FILTERS */
.audit-filter-grid {
    display: grid;
    grid-template-columns: minmax(190px, 1.7fr) repeat(4, minmax(115px, 1fr)) auto;
    gap: 12px;
    align-items: end;
}

.audit-filter-actions {
    display: flex;
    align-items: end;
}

.audit-reset {
    font-size: 11px;
    color: #3F73AD;
    text-decoration: none;
    font-weight: 700;
    white-space: nowrap;
}

.audit-reset:hover {
    color: #12294A;
}

/* RECORD COUNT */
.audit-record-count {
    background: #EEF4FB;
    color: #24507F;
    border-radius: 20px;
    padding: 7px 11px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

/* TABLE */
.audit-table-wrapper {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    border: 1px solid #E8EEF5;
    border-radius: 8px;
}

.audit-table {
    width: 100%;
    min-width: 1300px;
    border-collapse: separate;
    border-spacing: 0;
    table-layout: auto;
}

.audit-table thead th {
    background: #F2F6FB;
    color: #60758F;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .5px;
    padding: 14px 12px;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid #E0E8F1;
}

.audit-table tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid #EDF1F6;
    font-size: 11px;
    color: #40546D;
    vertical-align: middle;
}

.audit-table tbody tr:last-child td {
    border-bottom: 0;
}

.audit-table tbody tr:hover {
    background: #F9FBFE;
}

.audit-table th:first-child,
.audit-table td:first-child {
    min-width: 120px;
}

.audit-table th:nth-child(2),
.audit-table td:nth-child(2) {
    min-width: 145px;
}

.audit-table th:nth-child(3),
.audit-table td:nth-child(3) {
    min-width: 115px;
}

.audit-table th:nth-child(4),
.audit-table td:nth-child(4) {
    min-width: 125px;
}

.audit-table th:nth-child(5),
.audit-table td:nth-child(5) {
    min-width: 115px;
}

.audit-table th:nth-child(6),
.audit-table td:nth-child(6) {
    min-width: 230px;
    max-width: 300px;
}

.audit-table th:nth-child(7),
.audit-table td:nth-child(7) {
    min-width: 125px;
}

.audit-table .audit-details-heading,
.audit-table .audit-details-cell {
    width: 155px;
    min-width: 155px;
    max-width: 155px;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
}

.audit-date strong,
.audit-date span {
    display: block;
    white-space: nowrap;
}

.audit-date strong {
    color: #263B55;
    font-size: 11px;
}

.audit-date span {
    color: #8999AB;
    font-size: 10px;
    margin-top: 3px;
}

.audit-module {
    display: inline-block;
    background: #EEF4FB;
    color: #24507F;
    border-radius: 5px;
    padding: 5px 8px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.audit-action {
    display: inline-block;
    color: #52647A;
    font-weight: 700;
    font-size: 10px;
    white-space: nowrap;
}

.audit-description {
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.audit-ip {
    white-space: nowrap;
}

/* DETAILS BUTTON */
.audit-detail-btn {
    width: 118px;
    min-width: 118px;
    height: 36px;
    padding: 0 10px;
    border: 1px solid #C9D9EA;
    color: #24507F;
    background: #fff;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    white-space: nowrap;
    box-sizing: border-box;
    transition: .2s ease;
}

.audit-detail-btn:hover {
    background: #EEF4FB;
    border-color: #8DB2DA;
    color: #12294A;
}

.audit-detail-btn i {
    font-size: 11px;
}

/* EMPTY TABLE */
.audit-empty {
    text-align: center;
    padding: 45px !important;
    color: #8091A5 !important;
}

.audit-empty i,
.audit-empty strong,
.audit-empty span {
    display: block;
}

.audit-empty i {
    font-size: 25px;
    margin-bottom: 10px;
    color: #8DB2DA;
}

.audit-empty strong {
    color: #334C68;
    margin-bottom: 5px;
}

.audit-empty span {
    font-size: 11px;
}

/* PAGINATION */
.audit-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    padding: 18px 2px 2px;
    border-top: 1px solid #E8EEF5;
    margin-top: 15px;
}

.audit-pagination-info {
    font-size: 11px;
    color: #72849A;
}

.audit-pagination-info strong {
    color: #24507F;
}

.audit-pagination-links {
    display: flex;
    align-items: center;
}

.audit-pagination-links nav {
    display: flex;
    align-items: center;
}

.audit-pagination-links nav > div:first-child {
    display: none;
}

.audit-pagination-links .pagination {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    margin: 0;
    padding: 0;
}

.audit-pagination-links .page-item {
    list-style: none;
}

.audit-pagination-links .page-link {
    min-width: 34px;
    height: 34px;
    padding: 0 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #DCE5EF;
    border-radius: 7px !important;
    background: #fff;
    color: #526A84;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: none;
}

.audit-pagination-links .page-link:hover {
    background: #EEF4FB;
    border-color: #8DB2DA;
    color: #17375C;
}

.audit-pagination-links .page-item.active .page-link {
    background: #17375C;
    color: #fff;
    border-color: #17375C;
}

.audit-pagination-links .page-item.disabled .page-link {
    color: #B7C2CF;
    background: #F7F9FC;
    cursor: not-allowed;
}

.audit-pagination-links svg {
    width: 14px;
    height: 14px;
}

.audit-single-page-info {
    text-align: right;
    padding-top: 15px;
}

/* EMPTY STATE */
.audit-empty-state {
    background: #fff;
    border: 1px dashed #C9D9EA;
    border-radius: 12px;
    padding: 45px 20px;
    text-align: center;
    color: #8291A4;
    margin-bottom: 20px;
}

.audit-empty-state > i {
    font-size: 32px;
    color: #8DB2DA;
    margin-bottom: 12px;
}

.audit-empty-state h4 {
    font-family: 'Outfit', sans-serif;
    font-size: 17px;
    color: #24507F;
}

.audit-empty-state p {
    font-size: 12px;
    margin: 0;
}

/* ERROR */
.audit-alert {
    display: flex;
    gap: 13px;
    padding: 16px;
    background: #FFF7E8;
    border: 1px solid #F1D9A7;
    border-radius: 10px;
    color: #805D20;
    margin-bottom: 20px;
    font-size: 12px;
}

.audit-alert > i {
    font-size: 19px;
}

.audit-alert p {
    margin: 5px 0;
}

.audit-alert span {
    font-size: 10px;
}

/* DETAILS MODAL */
.audit-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(10, 25, 45, .58);
    padding: 25px;
    align-items: center;
    justify-content: center;
}

.audit-modal.show {
    display: flex;
}

.audit-modal-card {
    background: #fff;
    border-radius: 13px;
    width: 100%;
    max-width: 680px;
    max-height: 85vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
}

.audit-modal-header {
    padding: 19px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #E5EBF2;
}

.audit-modal-header span {
    color: #8296AE;
    font-size: 9px;
    letter-spacing: 1px;
    font-weight: 700;
}

.audit-modal-header h4 {
    font-family: 'Outfit', sans-serif;
    color: #12294A;
    font-size: 18px;
    margin: 4px 0 0;
}

.audit-modal-header button {
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 7px;
    background: #F1F5F9;
    font-size: 25px;
    line-height: 1;
    color: #73869B;
    cursor: pointer;
}

.audit-modal-header button:hover {
    background: #E5EDF6;
    color: #12294A;
}

.audit-modal-body {
    padding: 20px 22px;
}

.audit-detail-section {
    margin-bottom: 20px;
}

.audit-detail-section:last-child {
    margin-bottom: 0;
}

.audit-detail-section h5 {
    font-size: 11px;
    font-weight: 700;
    color: #24507F;
    margin-bottom: 8px;
}

.audit-detail-section pre {
    background: #F3F6FA;
    border: 1px solid #E2EAF2;
    border-radius: 7px;
    padding: 12px;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    font-size: 11px;
    color: #40546D;
    max-height: 220px;
    overflow: auto;
    margin: 0;
}

.audit-detail-section p {
    font-size: 11px;
    color: #52647A;
    overflow-wrap: anywhere;
}

.audit-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.audit-detail-item {
    min-width: 0;
    padding: 11px 12px;
    border: 1px solid #E4EBF3;
    border-radius: 8px;
    background: #F8FAFD;
}

.audit-detail-item span {
    display: block;
    margin-bottom: 5px;
    color: #8291A4;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .45px;
}

.audit-detail-item strong {
    display: block;
    color: #344B65;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.5;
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
    grid-template-columns: minmax(120px, .8fr) minmax(0, 1.5fr);
    gap: 12px;
    padding: 10px 12px;
    border: 1px solid #E4EBF3;
    border-radius: 7px;
    background: #F8FAFD;
    font-size: 11px;
}

.audit-json-key {
    color: #60758F;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.audit-json-value {
    color: #344B65;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
}

.audit-json-empty {
    padding: 12px;
    border: 1px dashed #D7E1EC;
    border-radius: 7px;
    color: #8998A9;
    background: #FAFBFD;
    font-size: 11px;
}

.audit-agent-box {
    padding: 12px;
    border: 1px solid #E4EBF3;
    border-radius: 7px;
    background: #F8FAFD;
    color: #52647A;
    font-size: 11px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* RESPONSIVE */
@media(max-width: 1200px) {
    .audit-filter-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media(max-width: 650px) {
    .audit-hero {
        padding: 22px;
    }

    .audit-hero-icon {
        display: none;
    }

    .audit-company-form {
        flex-direction: column;
        align-items: stretch;
    }

    .audit-company-form .audit-field {
        width: 100%;
    }

    .audit-filter-grid {
        grid-template-columns: 1fr 1fr;
    }

    .audit-company-summary {
        flex-wrap: wrap;
    }

    .audit-status {
        margin-left: 60px;
    }

    .audit-pagination {
        flex-direction: column;
        align-items: flex-start;
    }

    .audit-panel {
        padding: 15px;
    }

    .audit-panel-heading {
        align-items: flex-start;
    }
}

@media(max-width: 420px) {
    .audit-filter-grid {
        grid-template-columns: 1fr;
    }

    .audit-detail-grid {
        grid-template-columns: 1fr;
    }

    .audit-json-row {
        grid-template-columns: 1fr;
        gap: 5px;
    }
}
</style>

<script>
function parseAuditData(value) {
    if (!value) return {};

    try {
        let parsed = JSON.parse(value);

        // Some legacy records may contain JSON encoded as a string.
        if (typeof parsed === 'string') {
            try {
                parsed = JSON.parse(parsed);
            } catch (error) {
                return { Value: parsed };
            }
        }

        return parsed && typeof parsed === 'object' ? parsed : { Value: parsed };
    } catch (error) {
        return { Value: value };
    }
}

function formatAuditLabel(value) {
    return String(value)
        .replace(/_/g, ' ')
        .replace(/([a-z])([A-Z])/g, '$1 $2')
        .replace(/^./, character => character.toUpperCase());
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

    const entries = data && typeof data === 'object'
        ? Object.entries(data)
        : [];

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
    const element = document.getElementById(id);
    if (element) element.textContent = value || fallback;
}

function showAuditDetails(button) {
    const oldData = parseAuditData(button.dataset.old);
    const newData = parseAuditData(button.dataset.new);

    renderAuditValues('auditOldValues', oldData);
    renderAuditValues('auditNewValues', newData);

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

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') closeAuditDetails();
});

document.addEventListener('click', function(event) {
    const modal = document.getElementById('auditDetailsModal');

    if (modal && event.target === modal) closeAuditDetails();
});
</script>

@endsection
