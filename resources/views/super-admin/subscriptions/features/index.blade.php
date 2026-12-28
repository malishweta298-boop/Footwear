@extends('super-admin.layouts.app')

@section('title', 'Plan Features')
@section('page-heading', 'Plan Features')
@section('page-description', 'Manage module entitlements across subscription plans.')

@push('styles')
<style>
    /* =========================================================
       ZAPCODEX — PLAN FEATURES
       Locked theme · sidebar #255267
    ========================================================= */
    .pfi {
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
        --f-head: 'Outfit', system-ui, sans-serif;
        --f-body: 'DM Sans', system-ui, sans-serif;

        display: grid;
        gap: 18px;
        min-width: 0;
        color: var(--text);
        font-family: var(--f-body);
    }

    .pfi *,
    .pfi *::before,
    .pfi *::after { box-sizing: border-box; }

    /* ---------- HEADER ---------- */
    .pfi-hero {
        position: relative;
        overflow: hidden;
        padding: 22px 24px;
        border-radius: 16px;
        background: linear-gradient(125deg, var(--side) 0%, var(--side-soft) 100%);
        color: #fff;
        box-shadow: var(--shadow);
    }

    .pfi-hero::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 50%;
        right: -65px;
        top: -135px;
        box-shadow: 0 0 0 30px rgba(255, 255, 255, 0.025),
                    0 0 0 60px rgba(255, 255, 255, 0.02);
    }

    .pfi-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .pfi-eyebrow {
        margin-bottom: 9px;
        color: rgba(255, 255, 255, 0.72);
        font-family: var(--f-head);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.3px;
    }

    .pfi-hero h2 {
        margin: 0 0 8px;
        font-family: var(--f-head);
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .pfi-hero p {
        margin: 0;
        max-width: 610px;
        color: rgba(255, 255, 255, 0.78);
        font-size: 12px;
        line-height: 1.6;
    }

    .pfi-hero-tag {
        padding: 11px 15px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ---------- METRICS ---------- */
    .pfi-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .pfi-metric {
        padding: 16px 18px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--shadow);
    }

    .pfi-metric-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .pfi-metric-label {
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.55px;
    }

    .pfi-metric-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--pill);
        color: var(--side);
        font-size: 13px;
    }

    .pfi-metric-value {
        color: var(--side);
        font-family: var(--f-head);
        font-size: 24px;
        font-weight: 800;
        line-height: 1.2;
    }

    .pfi-metric-note {
        margin-top: 5px;
        color: var(--muted);
        font-size: 10px;
    }

    /* ---------- DIRECTORY CARD ---------- */
    .pfi-directory {
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: #fff;
        box-shadow: var(--shadow);
    }

    .pfi-directory-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 20px 23px;
        border-bottom: 1px solid var(--line);
    }

    .pfi-directory-header h4 {
        margin: 0 0 5px;
        color: var(--text);
        font-family: var(--f-head);
        font-size: 15px;
        font-weight: 800;
    }

    .pfi-directory-header p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .pfi-count {
        padding: 7px 11px;
        border-radius: 7px;
        background: var(--pill);
        color: var(--side);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ---------- TOOLBAR ---------- */
    .pfi-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 13px 21px;
        border-bottom: 1px solid var(--line);
        background: #F8FBFD;
    }

    .pfi-search {
        position: relative;
        width: 300px;
        max-width: 100%;
    }

    .pfi-search i {
        position: absolute;
        left: 12px;
        top: 11px;
        color: var(--muted);
        font-size: 12px;
    }

    .pfi-search input {
        width: 100%;
        height: 36px;
        padding: 0 12px 0 34px;
        border: 1px solid var(--line);
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-size: 11px;
    }

    .pfi-search input:focus {
        border-color: var(--side);
        box-shadow: 0 0 0 3px rgba(37, 82, 103, 0.12);
    }

    .pfi-filters {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .pfi-filter {
        height: 36px;
        padding: 0 11px;
        border: 1px solid var(--line);
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-size: 10px;
        font-weight: 700;
    }

    .pfi-filter:focus {
        border-color: var(--side);
        box-shadow: 0 0 0 3px rgba(37, 82, 103, 0.12);
    }

    /* ---------- PLAN CARDS ---------- */
    .pfi-plan-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        padding: 21px;
    }

    .pfi-plan {
        min-width: 0;
        padding: 19px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .pfi-plan:hover {
        border-color: #B8D4E0;
        box-shadow: 0 12px 24px -14px rgba(37, 82, 103, 0.28);
        transform: translateY(-2px);
    }

    .pfi-plan-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
    }

    .pfi-plan-identity {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .pfi-plan-icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 11px;
        background: var(--pill);
        color: var(--side);
        font-size: 16px;
    }

    .pfi-plan-name {
        margin: 0 0 4px;
        overflow-wrap: anywhere;
        color: var(--text);
        font-family: var(--f-head);
        font-size: 15px;
        font-weight: 800;
    }

    .pfi-plan-code {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .pfi-status {
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pfi-status.active {
        background: #E4F3EC;
        color: var(--ok);
    }

    .pfi-status.inactive {
        background: #FBEAE9;
        color: var(--bad);
    }

    /* ---------- PRICE ---------- */
    .pfi-price {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 17px 0;
        padding: 14px;
        border-radius: 10px;
        background: var(--soft);
    }

    .pfi-price-label {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    .pfi-price-value {
        color: var(--side);
        font-family: var(--f-head);
        font-size: 19px;
        font-weight: 800;
    }

    .pfi-price-period {
        color: var(--muted);
        font-size: 9px;
    }

    /* ---------- CAPACITY ---------- */
    .pfi-capacity {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 17px;
    }

    .pfi-capacity-item {
        padding: 10px 11px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #fff;
    }

    .pfi-capacity-item small {
        display: block;
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .pfi-capacity-item strong {
        color: var(--text);
        font-size: 14px;
        font-weight: 800;
    }

    /* ---------- MODULES ---------- */
    .pfi-modules-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .pfi-modules-heading strong {
        color: var(--text);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.45px;
    }

    .pfi-module-count {
        padding: 5px 8px;
        border-radius: 6px;
        background: var(--pill);
        color: var(--side);
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pfi-module-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        min-height: 32px;
    }

    .pfi-module-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 8px;
        border: 1px solid var(--line);
        border-radius: 6px;
        background: var(--soft);
        color: var(--side);
        font-size: 9px;
        font-weight: 700;
    }

    .pfi-module-chip i {
        color: var(--ok);
        font-size: 8px;
    }

    .pfi-no-modules {
        padding: 7px 0;
        color: var(--muted);
        font-size: 10px;
    }

    /* ---------- CARD FOOTER ---------- */
    .pfi-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 17px;
        padding-top: 14px;
        border-top: 1px solid var(--line);
    }

    .pfi-footer-note {
        color: var(--muted);
        font-size: 9px;
    }

    .pfi-configure {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 9px 12px;
        border: 0;
        border-radius: 7px;
        background: var(--side);
        color: #fff !important;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background 0.2s ease;
    }

    .pfi-configure:hover {
        background: var(--side-dark);
        color: #fff;
    }

    /* ---------- EMPTY STATES ---------- */
    .pfi-empty {
        grid-column: 1 / -1;
        padding: 55px 20px;
        text-align: center;
        color: var(--muted);
    }

    .pfi-empty i {
        margin-bottom: 14px;
        color: var(--side);
        font-size: 32px;
        opacity: 0.35;
    }

    .pfi-empty h5 {
        margin: 0 0 6px;
        color: var(--text);
        font-family: var(--f-head);
        font-size: 15px;
        font-weight: 800;
    }

    .pfi-empty p {
        margin-bottom: 14px;
        font-size: 11px;
    }

    .pfi-no-results {
        display: none;
        padding: 35px;
        text-align: center;
        color: var(--muted);
        font-size: 12px;
    }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 1000px) {
        .pfi-metrics { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 767px) {
        .pfi-plan-grid { grid-template-columns: 1fr; }
        .pfi-hero-content { align-items: flex-start; flex-direction: column; }
        .pfi-toolbar { align-items: stretch; flex-direction: column; }
        .pfi-search { width: 100%; }
        .pfi-filters { width: 100%; }
        .pfi-filter { flex: 1; }
    }

    @media (max-width: 480px) {
        .pfi-metrics { grid-template-columns: 1fr 1fr; }
        .pfi-metric { padding: 12px; }
        .pfi-metric-value { font-size: 20px; }
        .pfi-directory-header { align-items: flex-start; flex-direction: column; }
    }
</style>
@endpush

@section('content')

@php
    $totalPlans = $plans->count();
    $activePlans = $plans->where('status', 'active')->count();
    $inactivePlans = $plans->where('status', 'inactive')->count();
    $totalAssignedModules = $plans->sum('modules_count');
    $averageModules = $totalPlans > 0
        ? round($totalAssignedModules / $totalPlans, 1)
        : 0;
@endphp

<div class="pfi">

    {{-- HEADER --}}
    <section class="pfi-hero">
        <div class="pfi-hero-content">
            <div>
                <div class="pfi-eyebrow">Platform Administration / Subscription Governance</div>
                <h2>Module Access Control</h2>
                <p>
                    Manage the business capabilities included in every subscription tier.
                    Configure plan entitlements from one central control workspace.
                </p>
            </div>

            <div class="pfi-hero-tag">
                <i class="fas fa-shield-alt mr-1"></i>
                CENTRAL FEATURE GOVERNANCE
            </div>
        </div>
    </section>

    {{-- METRICS --}}
    <section class="pfi-metrics">

        <div class="pfi-metric">
            <div class="pfi-metric-top">
                <span class="pfi-metric-label">Subscription Plans</span>
                <span class="pfi-metric-icon"><i class="fas fa-layer-group"></i></span>
            </div>
            <div class="pfi-metric-value">{{ $totalPlans }}</div>
            <div class="pfi-metric-note">Total plans configured</div>
        </div>

        <div class="pfi-metric">
            <div class="pfi-metric-top">
                <span class="pfi-metric-label">Active Plans</span>
                <span class="pfi-metric-icon"><i class="fas fa-check-circle"></i></span>
            </div>
            <div class="pfi-metric-value">{{ $activePlans }}</div>
            <div class="pfi-metric-note">Currently available plans</div>
        </div>

        <div class="pfi-metric">
            <div class="pfi-metric-top">
                <span class="pfi-metric-label">Inactive Plans</span>
                <span class="pfi-metric-icon"><i class="fas fa-pause-circle"></i></span>
            </div>
            <div class="pfi-metric-value">{{ $inactivePlans }}</div>
            <div class="pfi-metric-note">Unavailable for new assignments</div>
        </div>

        <div class="pfi-metric">
            <div class="pfi-metric-top">
                <span class="pfi-metric-label">Average Modules</span>
                <span class="pfi-metric-icon"><i class="fas fa-puzzle-piece"></i></span>
            </div>
            <div class="pfi-metric-value">{{ $averageModules }}</div>
            <div class="pfi-metric-note">Assigned modules per plan</div>
        </div>

    </section>

    {{-- DIRECTORY --}}
    <section class="pfi-directory">

        <div class="pfi-directory-header">
            <div>
                <h4>Subscription Plan Directory</h4>
                <p>Review plan configurations, compare entitlements and manage module availability.</p>
            </div>

            <span class="pfi-count">{{ $totalPlans }} TOTAL PLANS</span>
        </div>

        <div class="pfi-toolbar">

            <div class="pfi-search">
                <i class="fas fa-search"></i>
                <input type="text"
                       id="planSearch"
                       placeholder="Search by plan name or plan code...">
            </div>

            <div class="pfi-filters">
                <select id="statusFilter" class="pfi-filter">
                    <option value="">All Plan Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <select id="moduleFilter" class="pfi-filter">
                    <option value="">All Module Coverage</option>
                    <option value="configured">Modules Configured</option>
                    <option value="empty">No Modules Assigned</option>
                </select>
            </div>

        </div>

        <div class="pfi-plan-grid" id="planGrid">

            @forelse($plans as $plan)

                <article class="pfi-plan"
                         data-name="{{ strtolower($plan->plan_name) }}"
                         data-code="{{ strtolower($plan->plan_code) }}"
                         data-status="{{ $plan->status }}"
                         data-modules="{{ $plan->modules_count > 0 ? 'configured' : 'empty' }}">

                    <div class="pfi-plan-top">
                        <div class="pfi-plan-identity">
                            <div class="pfi-plan-icon">
                                <i class="fas fa-layer-group"></i>
                            </div>

                            <div>
                                <h5 class="pfi-plan-name">{{ $plan->plan_name }}</h5>
                                <div class="pfi-plan-code">{{ $plan->plan_code }}</div>
                            </div>
                        </div>

                        <span class="pfi-status {{ $plan->status === 'active' ? 'active' : 'inactive' }}">
                            {{ ucfirst($plan->status) }}
                        </span>
                    </div>

                    <div class="pfi-price">
                        <div>
                            <div class="pfi-price-label">Monthly Subscription</div>
                            <div class="pfi-price-period">Standard billing rate</div>
                        </div>

                        <div class="pfi-price-value">
                            ₹{{ number_format((float) $plan->monthly_price, 2) }}
                        </div>
                    </div>

                    <div class="pfi-capacity">
                        <div class="pfi-capacity-item">
                            <small><i class="fas fa-users mr-1"></i> User Capacity</small>
                            <strong>{{ $plan->max_users }} Users</strong>
                        </div>

                        <div class="pfi-capacity-item">
                            <small><i class="fas fa-code-branch mr-1"></i> Branch Capacity</small>
                            <strong>{{ $plan->max_branches }} Branches</strong>
                        </div>
                    </div>

                    <div class="pfi-modules-heading">
                        <strong>Included Business Modules</strong>
                        <span class="pfi-module-count">
                            {{ $plan->modules_count }} ENABLED
                        </span>
                    </div>

                    <div class="pfi-module-list">
                        @forelse($plan->modules as $module)
                            <span class="pfi-module-chip">
                                <i class="fas fa-check"></i>
                                {{ $module->module_name }}
                            </span>
                        @empty
                            <span class="pfi-no-modules">
                                No modules assigned. Configure this plan to define its access.
                            </span>
                        @endforelse
                    </div>

                    <div class="pfi-card-footer">
                        <span class="pfi-footer-note">
                            <i class="fas fa-cog mr-1"></i>
                            Entitlement configuration
                        </span>

                        <a href="{{ route('super-admin.subscriptions.features.edit', $plan) }}"
                           class="pfi-configure">
                            Configure Modules
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                </article>

            @empty

                <div class="pfi-empty">
                    <i class="fas fa-layer-group"></i>
                    <h5>No Subscription Plans Available</h5>
                    <p>Create a subscription plan before configuring module access.</p>

                    <a href="{{ route('super-admin.subscriptions.plans.create') }}"
                       class="pfi-configure">
                        <i class="fas fa-plus"></i>
                        Create Subscription Plan
                    </a>
                </div>

            @endforelse

        </div>

        <div class="pfi-no-results" id="noResults">
            <i class="fas fa-search mb-2"></i>
            <div>No plans match your current search or filters.</div>
        </div>

    </section>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('planSearch');
    const status = document.getElementById('statusFilter');
    const moduleFilter = document.getElementById('moduleFilter');
    const cards = document.querySelectorAll('.pfi-plan');
    const noResults = document.getElementById('noResults');

    if (!search || !status || !moduleFilter) return;

    function filterPlans() {

        const keyword = search.value.trim().toLowerCase();
        const selectedStatus = status.value;
        const selectedModules = moduleFilter.value;

        let visible = 0;

        cards.forEach(function (card) {

            const matchesSearch =
                card.dataset.name.includes(keyword) ||
                card.dataset.code.includes(keyword);

            const matchesStatus =
                !selectedStatus ||
                card.dataset.status === selectedStatus;

            const matchesModules =
                !selectedModules ||
                card.dataset.modules === selectedModules;

            const show = matchesSearch && matchesStatus && matchesModules;

            card.style.display = show ? '' : 'none';

            if (show) visible++;
        });

        noResults.style.display = visible === 0 && cards.length > 0
            ? 'block'
            : 'none';
    }

    search.addEventListener('input', filterPlans);
    status.addEventListener('change', filterPlans);
    moduleFilter.addEventListener('change', filterPlans);

});
</script>
@endpush