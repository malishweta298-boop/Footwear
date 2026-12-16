
@extends('super-admin.layouts.app')

@section('title', 'Plan Features')
@section('page-heading', 'Module Access Control')
@section('page-description', 'Manage module entitlements across subscription plans.')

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

<style>
    .pfi {
        --navy: #12294A;
        --blue: #24507F;
        --accent: #5E8FC5;
        --border: #E2EAF3;
        --muted: #73839A;
        color: var(--navy);
    }

    .pfi * {
        box-sizing: border-box;
    }

    .pfi-hero {
        background: linear-gradient(115deg, #102440 0%, #17375C 55%, #24507F 100%);
        border-radius: 17px;
        padding: 28px 30px;
        color: white;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .pfi-hero:after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        right: -65px;
        top: -135px;
        box-shadow: 0 0 0 30px rgba(255,255,255,.025),
                    0 0 0 60px rgba(255,255,255,.02);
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
        color: #B9D0EA;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        margin-bottom: 9px;
    }

    .pfi-hero h2 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .pfi-hero p {
        color: #DCE8F4;
        font-size: 12px;
        margin: 0;
        max-width: 610px;
    }

    .pfi-hero-tag {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 9px;
        padding: 11px 15px;
        color: white;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pfi-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 20px;
    }

    .pfi-metric {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px 18px;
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
        letter-spacing: .55px;
    }

    .pfi-metric-icon {
        height: 34px;
        width: 34px;
        border-radius: 9px;
        background: #EAF1FA;
        color: var(--blue);
        display: grid;
        place-items: center;
        font-size: 13px;
    }

    .pfi-metric-value {
        font-size: 24px;
        font-weight: 800;
        line-height: 1.2;
    }

    .pfi-metric-note {
        color: var(--muted);
        font-size: 10px;
        margin-top: 5px;
    }

    .pfi-directory {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .pfi-directory-header {
        padding: 20px 23px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .pfi-directory-header h4 {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .pfi-directory-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .pfi-count {
        background: #EAF1FA;
        color: var(--blue);
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pfi-toolbar {
        padding: 13px 21px;
        background: #FAFCFE;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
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
        color: #8495A9;
        font-size: 12px;
    }

    .pfi-search input {
        width: 100%;
        height: 36px;
        border: 1px solid #DCE5F0;
        border-radius: 8px;
        padding: 0 12px 0 34px;
        outline: none;
        color: var(--navy);
        font-size: 11px;
        background: white;
    }

    .pfi-search input:focus {
        border-color: #8DB2DA;
        box-shadow: 0 0 0 3px rgba(94,143,197,.10);
    }

    .pfi-filters {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .pfi-filter {
        height: 36px;
        border: 1px solid #DCE5F0;
        background: white;
        border-radius: 8px;
        padding: 0 11px;
        color: #526780;
        font-size: 10px;
        font-weight: 700;
        outline: none;
    }

    .pfi-plan-grid {
        padding: 21px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .pfi-plan {
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 19px;
        background: #fff;
        transition: .2s ease;
        min-width: 0;
    }

    .pfi-plan:hover {
        border-color: #A5BFDC;
        box-shadow: 0 8px 24px rgba(18,41,74,.06);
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
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #EAF1FA;
        color: var(--blue);
        display: grid;
        place-items: center;
        font-size: 16px;
    }

    .pfi-plan-name {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 4px;
        overflow-wrap: anywhere;
    }

    .pfi-plan-code {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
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
        background: #E8F6EF;
        color: #187348;
    }

    .pfi-status.inactive {
        background: #FFF3E4;
        color: #9A5A17;
    }

    .pfi-price {
        margin: 17px 0;
        padding: 14px;
        border-radius: 10px;
        background: #F5F8FC;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .pfi-price-label {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    .pfi-price-value {
        font-size: 19px;
        font-weight: 800;
        color: var(--navy);
    }

    .pfi-price-period {
        color: var(--muted);
        font-size: 9px;
    }

    .pfi-capacity {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 17px;
    }

    .pfi-capacity-item {
        border: 1px solid #EDF1F6;
        border-radius: 8px;
        padding: 10px 11px;
    }

    .pfi-capacity-item small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        text-transform: uppercase;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .pfi-capacity-item strong {
        font-size: 14px;
        font-weight: 800;
    }

    .pfi-modules-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .pfi-modules-heading strong {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
    }

    .pfi-module-count {
        color: var(--blue);
        background: #EAF1FA;
        padding: 5px 8px;
        border-radius: 6px;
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
        background: #F4F7FB;
        border: 1px solid #E6EDF5;
        border-radius: 6px;
        padding: 6px 8px;
        color: #385779;
        font-size: 9px;
        font-weight: 700;
    }

    .pfi-module-chip i {
        color: #4B8A6B;
        font-size: 8px;
    }

    .pfi-no-modules {
        color: #9AA8B8;
        font-size: 10px;
        padding: 7px 0;
    }

    .pfi-card-footer {
        border-top: 1px solid #EDF1F6;
        margin-top: 17px;
        padding-top: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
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
        background: var(--navy);
        color: white !important;
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .pfi-configure:hover {
        background: var(--blue);
    }

    .pfi-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 55px 20px;
        color: var(--muted);
    }

    .pfi-empty i {
        font-size: 32px;
        color: #A8BBD1;
        margin-bottom: 14px;
    }

    .pfi-empty h5 {
        color: var(--navy);
        font-weight: 800;
        font-size: 15px;
    }

    .pfi-empty p {
        font-size: 11px;
    }

    .pfi-no-results {
        display: none;
        padding: 35px;
        text-align: center;
        color: var(--muted);
        font-size: 12px;
    }

    @media(max-width: 1000px) {
        .pfi-metrics {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 767px) {
        .pfi-plan-grid {
            grid-template-columns: 1fr;
        }

        .pfi-hero-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .pfi-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .pfi-search {
            width: 100%;
        }

        .pfi-filters {
            width: 100%;
        }

        .pfi-filter {
            flex: 1;
        }
    }

    @media(max-width: 480px) {
        .pfi-metrics {
            grid-template-columns: 1fr 1fr;
        }

        .pfi-metric {
            padding: 12px;
        }

        .pfi-metric-value {
            font-size: 20px;
        }

        .pfi-directory-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="pfi">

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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('planSearch');
    const status = document.getElementById('statusFilter');
    const moduleFilter = document.getElementById('moduleFilter');
    const cards = document.querySelectorAll('.pfi-plan');
    const noResults = document.getElementById('noResults');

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

@endsection
