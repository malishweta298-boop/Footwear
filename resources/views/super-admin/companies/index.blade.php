@extends('super-admin.layouts.app')

@section('title', 'Company Management')
@section('page-heading', 'Company Management')
@section('page-description', 'Manage registered companies and database connections.')

@push('styles')
<style>
/* =========================================================
   ZAPCODEX — COMPANY MANAGEMENT
   Single colour system · sidebar #255267
   All cards same colour (no dark selected fill)
========================================================= */
.zc {
    --side: #255267;
    --side-dark: #1C4152;
    --side-soft: #2E6178;
    --pill: #CFE6F4;
    --soft: #EEF6FB;
    --text: #16374F;
    --muted: #5B7586;
    --line: #DBE8F0;
    --ok: #247352;
    --bad: #B5423F;
    --shadow: 0 10px 28px -18px rgba(37, 82, 103, 0.35);

    display: grid;
    gap: 18px;
    min-width: 0;
    color: var(--text);
    font-family: 'DM Sans', system-ui, sans-serif;
}

.zc *,
.zc *::before,
.zc *::after { box-sizing: border-box; }

.zc a { text-decoration: none; }
.zc [hidden] { display: none !important; }

/* ---------- HEADER ---------- */
.zc-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 24px;
    border-radius: 16px;
    background: linear-gradient(125deg, var(--side) 0%, var(--side-soft) 100%);
    color: #fff;
    box-shadow: var(--shadow);
}

.zc-head h2 {
    margin: 0;
    font: 700 22px/1.2 'Outfit', system-ui, sans-serif;
    letter-spacing: -0.02em;
}

.zc-head p {
    margin: 5px 0 0;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.78);
}

/* ---------- BUTTONS ---------- */
.zc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 16px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    font: 700 13px 'DM Sans', system-ui, sans-serif;
    cursor: pointer;
    transition: background 0.2s ease, border-color 0.2s ease;
}

.zc-btn:hover {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}

.zc-btn.primary {
    background: #fff;
    border-color: #fff;
    color: var(--side);
}

.zc-btn.primary:hover {
    background: var(--pill);
    border-color: var(--pill);
    color: var(--side-dark);
}

.zc-btn.ghost {
    border: 1px solid var(--line);
    background: #fff;
    color: var(--side);
}

.zc-btn.ghost:hover {
    background: var(--soft);
    color: var(--side-dark);
}

/* ---------- ALERTS ---------- */
.zc-alert {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
}

.zc-alert.success {
    background: #E4F3EC;
    color: var(--ok);
}

.zc-alert.error {
    background: #FBEAE9;
    color: var(--bad);
}

.zc-alert button {
    border: 0;
    background: none;
    color: inherit;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    opacity: 0.7;
}

.zc-alert button:hover { opacity: 1; }

/* ---------- STATUS TABS (same colour on ALL cards) ---------- */
.zc-tabs {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.zc-tab {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    text-align: left;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: #fff;
    color: var(--text);
    font-family: inherit;
    cursor: pointer;
    box-shadow: var(--shadow);
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.zc-tab:hover {
    border-color: #B8D4E0;
    box-shadow: 0 12px 24px -14px rgba(37, 82, 103, 0.28);
}

.zc-tab i {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    flex: none;
    border-radius: 11px;
    background: var(--pill);
    color: var(--side);
    font-size: 16px;
}

.zc-tab span {
    display: block;
    font-size: 12px;
    color: var(--muted);
    font-weight: 600;
}

.zc-tab strong {
    display: block;
    margin-top: 2px;
    font: 700 24px/1.15 'Outfit', system-ui, sans-serif;
    color: var(--side);
}

/* Selected = same card colour, only border + soft tint */
.zc-tab[aria-pressed="true"] {
    background: var(--soft);
    border-color: var(--side);
    box-shadow: 0 0 0 1px var(--side), var(--shadow);
    color: var(--text);
}

.zc-tab[aria-pressed="true"] i {
    background: var(--pill);
    color: var(--side);
}

.zc-tab[aria-pressed="true"] span {
    color: var(--muted);
}

.zc-tab[aria-pressed="true"] strong {
    color: var(--side);
}

/* ---------- CARD ---------- */
.zc-card {
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: var(--shadow);
}

/* ---------- FILTERS ---------- */
.zc-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 12px;
    padding: 16px 18px;
    border-bottom: 1px solid var(--line);
    background: #F8FBFD;
}

.zc-field {
    display: grid;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--muted);
    letter-spacing: 0.02em;
}

.zc-field.grow { flex: 1 1 260px; }

.zc-field input {
    width: 100%;
    min-height: 40px;
    padding: 0 12px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fff;
    color: var(--text);
    font: 400 13px 'DM Sans', system-ui, sans-serif;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.zc-field input:focus {
    border-color: var(--side);
    box-shadow: 0 0 0 3px rgba(37, 82, 103, 0.12);
    outline: none;
}

.zc :focus-visible {
    outline: 2px solid var(--side);
    outline-offset: 2px;
}

/* ---------- TABLE ---------- */
.zc-scroll {
    overflow-x: auto;
}

.zc-table {
    width: 100%;
    min-width: 860px;
    border-collapse: collapse;
    font-size: 13px;
}

.zc-table th {
    padding: 13px 16px;
    background: var(--side);
    color: #fff;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.zc-table td {
    padding: 14px 16px;
    border-bottom: 1px solid var(--line);
    vertical-align: middle;
}

.zc-table tbody tr {
    transition: background 0.15s ease;
}

.zc-table tbody tr:hover {
    background: var(--soft);
}

.zc-table tbody tr:last-child td {
    border-bottom: 0;
}

.zc-table .right {
    text-align: right;
}

.zc-company {
    display: flex;
    align-items: center;
    gap: 12px;
}

.zc-avatar {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    flex: none;
    border-radius: 10px;
    background: var(--pill);
    color: var(--side);
    font-weight: 700;
    font-family: 'Outfit', system-ui, sans-serif;
    font-size: 14px;
}

.zc-table strong {
    display: block;
    font-weight: 700;
    color: var(--text);
}

.zc-table small {
    display: block;
    margin-top: 2px;
    font-size: 12px;
    color: var(--muted);
}

.zc-db {
    font-family: ui-monospace, 'SF Mono', Consolas, monospace;
    font-size: 12px;
    color: var(--side);
    white-space: nowrap;
    background: var(--soft);
    padding: 4px 8px;
    border-radius: 6px;
}

.zc-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
}

.zc-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.zc-badge.active {
    background: #E4F3EC;
    color: var(--ok);
}

.zc-badge.inactive {
    background: #FBEAE9;
    color: var(--bad);
}

.zc-actions {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
}

.zc-actions form { margin: 0; }

.zc-action {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    padding: 0;
    border: 1px solid var(--line);
    border-radius: 9px;
    background: #fff;
    color: var(--side);
    cursor: pointer;
    transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}

.zc-action:hover {
    background: var(--side);
    border-color: var(--side);
    color: #fff;
}

.zc-action.danger {
    color: var(--bad);
}

.zc-action.danger:hover {
    background: var(--bad);
    border-color: var(--bad);
    color: #fff;
}

.zc-table .zc-empty {
    padding: 48px 20px;
    text-align: center;
    color: var(--muted);
}

.zc-table .zc-empty i {
    display: block;
    margin-bottom: 10px;
    font-size: 28px;
    color: var(--side);
    opacity: 0.35;
}

.zc-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 18px;
    border-top: 1px solid var(--line);
    background: #F8FBFD;
    font-size: 12.5px;
    color: var(--muted);
}

.zc-foot strong {
    color: var(--side);
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 900px) {
    .zc-tabs {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {
    .zc-head {
        padding: 18px;
        border-radius: 14px;
    }
    .zc-head h2 { font-size: 19px; }
    .zc-field { flex: 1 1 100%; }
    .zc-filters { padding: 14px; }
}
</style>
@endpush

@section('content')
@php
    $total  = $companies->count();
    $active = $companies->where('status', 'active')->count();
@endphp

<div class="zc">

    {{-- HEADER --}}
    <header class="zc-head">
        <div>
            <h2>Companies</h2>
            <p>Registered companies and their tenant databases</p>
        </div>
        <a href="{{ route('super-admin.companies.create') }}" class="zc-btn primary">
            <i class="fas fa-plus"></i> Add Company
        </a>
    </header>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="zc-alert success" role="status">
            <span>{{ session('success') }}</span>
            <button type="button" data-dismiss aria-label="Close">&times;</button>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="zc-alert error" role="alert">
            <div>
                @if(session('error'))
                    <div>{{ session('error') }}</div>
                @endif
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
            <button type="button" data-dismiss aria-label="Close">&times;</button>
        </div>
    @endif

    {{-- STATUS TABS — all same colour --}}
    <section class="zc-tabs" aria-label="Filter by status">
        <button type="button" class="zc-tab" data-status="" aria-pressed="true">
            <i class="fas fa-building"></i>
            <div>
                <span>All Companies</span>
                <strong>{{ number_format($total) }}</strong>
            </div>
        </button>
        <button type="button" class="zc-tab" data-status="active" aria-pressed="false">
            <i class="fas fa-circle-check"></i>
            <div>
                <span>Active</span>
                <strong>{{ number_format($active) }}</strong>
            </div>
        </button>
        <button type="button" class="zc-tab" data-status="inactive" aria-pressed="false">
            <i class="fas fa-circle-pause"></i>
            <div>
                <span>Inactive</span>
                <strong>{{ number_format($total - $active) }}</strong>
            </div>
        </button>
    </section>

    {{-- TABLE CARD --}}
    <section class="zc-card">
        <div class="zc-filters">
            <label class="zc-field grow">
                Search
                <input type="search"
                       id="companySearch"
                       placeholder="Name, code, email, phone or database"
                       autocomplete="off">
            </label>
            <label class="zc-field">
                Registered from
                <input type="date" id="companyFrom">
            </label>
            <label class="zc-field">
                Registered to
                <input type="date" id="companyTo">
            </label>
            <button type="button" class="zc-btn ghost" id="companyReset">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>

        <div class="zc-scroll" role="region" aria-label="Registered companies" tabindex="0">
            <table class="zc-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Contact</th>
                        <th>Database</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th class="right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                        @php $state = $company->status === 'active' ? 'active' : 'inactive'; @endphp

                        <tr class="company-row"
                            data-search="{{ mb_strtolower($company->company_name.' '.$company->company_code.' '.$company->email.' '.$company->phone.' '.$company->database_name) }}"
                            data-status="{{ $state }}"
                            data-date="{{ $company->created_at?->format('Y-m-d') }}">
                            <td>
                                <div class="zc-company">
                                    <span class="zc-avatar">
                                        {{ mb_strtoupper(mb_substr($company->company_name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <strong>{{ $company->company_name }}</strong>
                                        <small>{{ $company->company_code }} · ID {{ $company->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                {{ $company->email ?: '—' }}
                                <small>{{ $company->phone ?: '—' }}</small>
                            </td>
                            <td>
                                <span class="zc-db">{{ $company->database_name }}</span>
                            </td>
                            <td>
                                <span class="zc-badge {{ $state }}">{{ ucfirst($state) }}</span>
                            </td>
                            <td>{{ $company->created_at?->format('d M Y') ?? '—' }}</td>
                            <td>
                                <div class="zc-actions">
                                    <a href="{{ route('super-admin.companies.show', $company->id) }}"
                                       class="zc-action"
                                       title="View"
                                       aria-label="View {{ $company->company_name }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('super-admin.companies.edit', $company->id) }}"
                                       class="zc-action"
                                       title="Edit"
                                       aria-label="Edit {{ $company->company_name }}">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('super-admin.companies.destroy', $company->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this company? It will be removed from the active list. Its tenant database and historical records will be preserved.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="zc-action danger"
                                                title="Delete"
                                                aria-label="Delete {{ $company->company_name }}">
                                            <i class="fas fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="zc-empty">
                                <i class="fas fa-building"></i>
                                No companies registered. Add a company to get started.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="companyNoMatch" hidden>
                        <td colspan="6" class="zc-empty">
                            <i class="fas fa-search"></i>
                            No companies match your search or filters.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="zc-foot" aria-live="polite">
            <span>
                Showing <strong id="companyVisible">{{ $total }}</strong>
                of <strong>{{ $total }}</strong> companies
            </span>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const search  = document.getElementById('companySearch');
    const from    = document.getElementById('companyFrom');
    const to      = document.getElementById('companyTo');
    const tabs    = document.querySelectorAll('.zc-tab');
    const rows    = [...document.querySelectorAll('.company-row')];
    const noMatch = document.getElementById('companyNoMatch');
    const visible = document.getElementById('companyVisible');
    let status = '';

    function filter() {
        const term = search.value.trim().toLowerCase();
        let count = 0;

        rows.forEach(row => {
            const { search: text, status: state, date } = row.dataset;
            const show = text.includes(term)
                && (!status || state === status)
                && (!from.value || (date && date >= from.value))
                && (!to.value || (date && date <= to.value));

            row.hidden = !show;
            if (show) count++;
        });

        noMatch.hidden = !rows.length || count > 0;
        visible.textContent = count;
    }

    function selectStatus(value) {
        status = value;
        tabs.forEach(tab =>
            tab.setAttribute('aria-pressed', String(tab.dataset.status === value))
        );
        filter();
    }

    tabs.forEach(tab =>
        tab.addEventListener('click', () => selectStatus(tab.dataset.status))
    );

    [search, from, to].forEach(input =>
        input.addEventListener('input', filter)
    );

    document.getElementById('companyReset').addEventListener('click', () => {
        search.value = from.value = to.value = '';
        selectStatus('');
    });

    document.querySelectorAll('[data-dismiss]').forEach(button =>
        button.addEventListener('click', () => button.parentElement.remove())
    );

    filter();
});
</script>
@endpush