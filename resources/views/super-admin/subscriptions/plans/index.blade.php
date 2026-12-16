
@extends('super-admin.layouts.app')

@section('title', 'All Subscription Plans')
@section('page-heading', 'Subscription Plan Management')
@section('page-description', 'Centralised administration of subscription packages, commercial pricing and platform capacity.')

@section('content')

@php
    $currency = \App\Models\PlatformSetting::where('setting_key', 'default_currency')->value('setting_value') ?? 'INR';

    $symbol = match ($currency) {
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        default => $currency . ' ',
    };

    $assignedPlans = \App\Models\CompanySubscription::select('subscription_plan_id')
        ->distinct()
        ->count('subscription_plan_id');

    $formatPrice = fn ($amount) => $symbol . number_format((float) $amount, 2);
@endphp

<style>
    .spm {
        --navy: #12294A;
        --navy-2: #193B63;
        --blue: #24507F;
        --accent: #5E8FC5;
        --light: #EEF4FB;
        --border: #E2EAF3;
        --muted: #75859B;
        --text: #263F5D;
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .spm * {
        box-sizing: border-box;
    }

    /* PAGE HEADER */

    .spm-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(115deg, #12294A 0%, #193B63 58%, #24507F 100%);
        border-radius: 17px;
        padding: 29px 31px;
        color: white;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px rgba(18,41,74,.10);
    }

    .spm-header::before {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        right: 8%;
        top: -190px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
    }

    .spm-header::after {
        content: '';
        position: absolute;
        width: 210px;
        height: 210px;
        right: 16%;
        bottom: -165px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
    }

    .spm-header-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 22px;
    }

    .spm-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #BDD5EF;
        margin-bottom: 11px;
    }

    .spm-header h2 {
        color: white;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -.55px;
        margin: 0 0 8px;
    }

    .spm-header p {
        color: #D2E1F1;
        font-size: 12px;
        margin: 0;
        max-width: 600px;
        line-height: 1.7;
    }

    .spm-header-action {
        flex-shrink: 0;
    }

    .spm-create-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 9px;
        background: #fff;
        color: var(--navy) !important;
        text-decoration: none !important;
        font-size: 12px;
        font-weight: 750;
        transition: .2s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,.10);
    }

    .spm-create-btn:hover {
        background: #EAF2FC;
        transform: translateY(-2px);
    }

    /* SECTION HEADINGS */

    .spm-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
        margin: 0 0 13px;
    }

    .spm-section-heading h5 {
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .spm-section-heading p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .spm-section-tag {
        color: var(--blue);
        background: #EEF4FB;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* PORTFOLIO METRICS */

    .spm-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 14px;
        margin-bottom: 25px;
    }

    .spm-metric {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 17px 18px;
        min-height: 119px;
        transition: .2s ease;
    }

    .spm-metric:hover {
        border-color: #B9D0EA;
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(18,41,74,.05);
    }

    .spm-metric-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .spm-metric-label {
        color: var(--muted);
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .55px;
    }

    .spm-metric-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #EEF4FB;
        color: var(--blue);
        font-size: 13px;
    }

    .spm-metric-value {
        display: block;
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
        color: var(--navy);
        letter-spacing: -.7px;
    }

    .spm-metric-foot {
        color: var(--muted);
        font-size: 10px;
        margin-top: 7px;
    }

    /* NOTIFICATIONS */

    .spm-alert {
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 17px;
    }

    /* DIRECTORY */

    .spm-directory {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(18,41,74,.025);
    }

    .spm-directory-top {
        padding: 19px 21px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .spm-directory-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .spm-directory-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        background: #EEF4FB;
        color: var(--blue);
        border-radius: 10px;
        font-size: 15px;
    }

    .spm-directory-title h5 {
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .spm-directory-title p {
        color: var(--muted);
        font-size: 10px;
        margin: 0;
    }

    .spm-total-records {
        padding: 7px 11px;
        background: #F3F7FB;
        color: var(--blue);
        border: 1px solid #E4EDF7;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* FILTERS */

    .spm-filters {
        padding: 15px 21px;
        background: #FAFCFE;
        border-bottom: 1px solid var(--border);
    }

    .spm-filter-form {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .spm-filter-left,
    .spm-filter-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .spm-search-wrap {
        position: relative;
    }

    .spm-search-wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #91A0B2;
        font-size: 11px;
    }

    .spm-search {
        width: 260px;
        height: 38px;
        border: 1px solid #DCE5EF;
        border-radius: 8px;
        padding: 8px 12px 8px 34px;
        font-size: 11px;
        color: var(--navy);
        outline: none;
        background: white;
    }

    .spm-select {
        height: 38px;
        min-width: 140px;
        padding: 7px 11px;
        border: 1px solid #DCE5EF;
        border-radius: 8px;
        background: #fff;
        color: var(--text);
        font-size: 11px;
        outline: none;
    }

    .spm-search:focus,
    .spm-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(94,143,197,.10);
    }

    .spm-filter-btn {
        height: 38px;
        padding: 0 16px;
        border: 0;
        border-radius: 8px;
        background: var(--navy);
        color: white;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
    }

    .spm-filter-btn:hover {
        background: var(--blue);
    }

    .spm-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        padding: 0 13px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: white;
        color: #64778E !important;
        text-decoration: none !important;
        font-size: 11px;
        font-weight: 650;
    }

    /* TABLE */

    .spm-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .spm-table {
        width: 100%;
        min-width: 1080px;
        border-collapse: collapse;
    }

    .spm-table thead th {
        padding: 13px 16px;
        background: #F5F8FC;
        border-bottom: 1px solid var(--border);
        color: #75869B;
        font-size: 9px;
        text-align: left;
        font-weight: 800;
        letter-spacing: .65px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .spm-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #EDF1F6;
        vertical-align: middle;
        font-size: 11px;
    }

    .spm-table tbody tr {
        transition: background .15s ease;
    }

    .spm-table tbody tr:hover {
        background: #F8FBFF;
    }

    .spm-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .spm-plan-cell {
        min-width: 185px;
    }

    .spm-plan-name {
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .spm-plan-code {
        color: var(--muted);
        font-size: 9px;
        letter-spacing: .4px;
        font-weight: 650;
    }

    .spm-plan-description {
        color: #8190A2;
        font-size: 10px;
        margin-top: 5px;
        max-width: 200px;
        line-height: 1.5;
    }

    /* PRICING CELLS */

    .spm-price {
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .spm-price-period {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 9px;
    }

    .spm-price-heading {
        display: block;
        color: #8392A5;
        font-size: 9px;
        font-weight: 650;
        margin-bottom: 5px;
    }

    .spm-custom {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 5px;
        background: #F1F4FA;
        color: #5C6E84;
        font-size: 9px;
        font-weight: 750;
    }

    /* CAPACITY */

    .spm-capacity {
        min-width: 125px;
    }

    .spm-capacity-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #455E7A;
        font-size: 10px;
        margin-bottom: 7px;
        white-space: nowrap;
    }

    .spm-capacity-item:last-child {
        margin-bottom: 0;
    }

    .spm-capacity-item i {
        width: 13px;
        color: #7897BA;
        font-size: 10px;
    }

    .spm-module-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EEF4FB;
        color: #315E8B;
        border-radius: 6px;
        padding: 7px 9px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .spm-assigned {
        color: #425B77;
        font-size: 11px;
        font-weight: 750;
    }

    /* STATUS */

    .spm-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .spm-status::before {
        content: '';
        width: 6px;
        height: 6px;
        background: currentColor;
        border-radius: 50%;
    }

    .spm-status.active {
        color: #218354;
        background: #E8F6EF;
    }

    .spm-status.inactive {
        color: #778498;
        background: #F0F2F5;
    }

    /* ACTIONS */

    .spm-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .spm-action {
        display: inline-grid;
        place-items: center;
        width: 32px;
        height: 32px;
        border: 1px solid #E1E9F2;
        border-radius: 7px;
        background: white;
        color: var(--blue);
        cursor: pointer;
        text-decoration: none !important;
        font-size: 11px;
        transition: .18s ease;
    }

    .spm-action:hover {
        background: #EEF4FB;
        border-color: #C7D9EC;
        color: var(--navy);
    }

    .spm-action.delete {
        color: #C45B65;
    }

    .spm-action.delete:hover {
        background: #FFF1F2;
        border-color: #F2D5D8;
    }

    /* EMPTY STATE */

    .spm-empty {
        text-align: center;
        padding: 65px 20px;
    }

    .spm-empty-icon {
        display: grid;
        place-items: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 17px;
        background: #EEF4FB;
        color: var(--blue);
        border-radius: 16px;
        font-size: 23px;
    }

    .spm-empty h4 {
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .spm-empty p {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 17px;
    }

    /* FOOTER */

    .spm-table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-top: 1px solid var(--border);
        background: #FCFDFE;
    }

    .spm-record-info {
        color: var(--muted);
        font-size: 10px;
    }

    .spm-table-footer nav {
        display: flex;
        justify-content: flex-end;
    }

    .spm-table-footer .pagination {
        margin: 0;
    }

    /* RESPONSIVE */

    @media(max-width: 1050px) {
        .spm-metrics {
            grid-template-columns: repeat(2, minmax(0,1fr));
        }
    }

    @media(max-width: 767px) {
        .spm-header {
            padding: 23px 20px;
        }

        .spm-header-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .spm-header h2 {
            font-size: 20px;
        }

        .spm-metrics {
            gap: 10px;
        }

        .spm-metric {
            padding: 14px;
        }

        .spm-filter-form,
        .spm-filter-left,
        .spm-filter-right {
            width: 100%;
        }

        .spm-filter-left {
            flex-direction: column;
            align-items: stretch;
        }

        .spm-search-wrap,
        .spm-search,
        .spm-select {
            width: 100%;
        }

        .spm-directory-top {
            padding: 15px;
        }

        .spm-filters {
            padding: 13px 15px;
        }

        .spm-table-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width: 430px) {
        .spm-metrics {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="spm">

    {{-- =====================================================
         01. PAGE HEADER
    ====================================================== --}}

    <section class="spm-header">
        <div class="spm-header-content">

            <div>
                <div class="spm-eyebrow">
                    <i class="fas fa-cubes"></i>
                    PLATFORM COMMERCIAL CONTROL
                </div>

                <h2>Subscription Plan Catalogue</h2>

                <p>
                    Design and manage the commercial structure of ZAPCODEX.
                    Control subscription pricing, company capacity and available platform features.
                </p>
            </div>

            <div class="spm-header-action">
                <a href="{{ route('super-admin.subscriptions.plans.create') }}" class="spm-create-btn">
                    <i class="fas fa-plus"></i>
                    Create New Plan
                    <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

        </div>
    </section>


    {{-- =====================================================
         02. FLASH MESSAGES
    ====================================================== --}}

    @if(session('success'))
        <div class="alert alert-success spm-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger spm-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger spm-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ $errors->first() }}
        </div>
    @endif


    {{-- =====================================================
         03. PLAN PORTFOLIO OVERVIEW
    ====================================================== --}}

    <div class="spm-section-heading">
        <div>
            <h5>Plan Portfolio Overview</h5>
            <p>Current configuration and availability across the subscription catalogue.</p>
        </div>

        <span class="spm-section-tag">
            <i class="fas fa-chart-pie mr-1"></i>
            LIVE SUMMARY
        </span>
    </div>

    <div class="spm-metrics">

        <div class="spm-metric">
            <div class="spm-metric-top">
                <span class="spm-metric-label">Total Plans</span>
                <span class="spm-metric-icon"><i class="fas fa-layer-group"></i></span>
            </div>

            <strong class="spm-metric-value">{{ number_format($totalPlans) }}</strong>
            <div class="spm-metric-foot">All registered subscription packages</div>
        </div>

        <div class="spm-metric">
            <div class="spm-metric-top">
                <span class="spm-metric-label">Active Plans</span>
                <span class="spm-metric-icon"><i class="fas fa-check-circle"></i></span>
            </div>

            <strong class="spm-metric-value">{{ number_format($activePlans) }}</strong>
            <div class="spm-metric-foot">Available for new subscriptions</div>
        </div>

        <div class="spm-metric">
            <div class="spm-metric-top">
                <span class="spm-metric-label">Inactive Plans</span>
                <span class="spm-metric-icon"><i class="fas fa-pause-circle"></i></span>
            </div>

            <strong class="spm-metric-value">{{ number_format($inactivePlans) }}</strong>
            <div class="spm-metric-foot">Currently unavailable for assignment</div>
        </div>

        <div class="spm-metric">
            <div class="spm-metric-top">
                <span class="spm-metric-label">Plans In Use</span>
                <span class="spm-metric-icon"><i class="fas fa-building"></i></span>
            </div>

            <strong class="spm-metric-value">{{ number_format($assignedPlans) }}</strong>
            <div class="spm-metric-foot">Distinct plans assigned to companies</div>
        </div>

    </div>


    {{-- =====================================================
         04. PLAN DIRECTORY
    ====================================================== --}}

    <div class="spm-directory">

        <div class="spm-directory-top">

            <div class="spm-directory-title">
                <div class="spm-directory-icon">
                    <i class="fas fa-list-ul"></i>
                </div>

                <div>
                    <h5>Subscription Plan Directory</h5>
                    <p>Commercial packages, pricing, capacity and access configuration.</p>
                </div>
            </div>

            <span class="spm-total-records">
                {{ number_format($plans->total()) }} RECORDS
            </span>

        </div>


        {{-- SEARCH AND FILTERS --}}

        <div class="spm-filters">

            <form method="GET"
                  action="{{ route('super-admin.subscriptions.plans.index') }}"
                  class="spm-filter-form">

                <div class="spm-filter-left">

                    <div class="spm-search-wrap">
                        <i class="fas fa-search"></i>

                        <input
                            type="text"
                            name="search"
                            class="spm-search"
                            placeholder="Search by plan name or plan code..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <select name="status" class="spm-select">
                        <option value="">All Plan Statuses</option>
                        <option value="active" @selected(request('status') === 'active')>
                            Active Plans
                        </option>
                        <option value="inactive" @selected(request('status') === 'inactive')>
                            Inactive Plans
                        </option>
                    </select>

                </div>

                <div class="spm-filter-right">

                    <button type="submit" class="spm-filter-btn">
                        <i class="fas fa-filter mr-1"></i>
                        Apply Filters
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('super-admin.subscriptions.plans.index') }}"
                           class="spm-reset">
                            <i class="fas fa-redo-alt mr-1"></i>
                            Reset
                        </a>
                    @endif

                </div>

            </form>

        </div>


        {{-- PLAN TABLE --}}

        @if($plans->count())

            <div class="spm-table-wrap">

                <table class="spm-table">

                    <thead>
                        <tr>
                            <th>Subscription Package</th>
                            <th>Monthly Pricing</th>
                            <th>Quarterly Pricing</th>
                            <th>Annual Pricing</th>
                            <th>Company Capacity</th>
                            <th>Module Coverage</th>
                            <th>Companies</th>
                            <th>Availability</th>
                            <th>Management</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($plans as $plan)

                            <tr>

                                {{-- PACKAGE IDENTITY --}}

                                <td>
                                    <div class="spm-plan-cell">

                                        <div class="spm-plan-name">
                                            {{ $plan->plan_name }}
                                        </div>

                                        <div class="spm-plan-code">
                                            CODE: {{ $plan->plan_code }}
                                        </div>

                                        @if($plan->description)
                                            <div class="spm-plan-description">
                                                {{ \Illuminate\Support\Str::limit($plan->description, 65) }}
                                            </div>
                                        @endif

                                        @if($plan->is_custom_pricing)
                                            <span class="spm-custom mt-2">
                                                <i class="fas fa-handshake mr-1"></i>
                                                CUSTOM PRICING
                                            </span>
                                        @endif

                                    </div>
                                </td>


                                {{-- MONTHLY --}}

                                <td>
                                    <span class="spm-price-heading">PER MONTH</span>

                                    <div class="spm-price">
                                        {{ $formatPrice($plan->monthly_price) }}
                                    </div>
                                </td>


                                {{-- QUARTERLY --}}

                                <td>
                                    <span class="spm-price-heading">PER QUARTER</span>

                                    <div class="spm-price">
                                        {{ $formatPrice($plan->quarterly_price) }}
                                    </div>
                                </td>


                                {{-- YEARLY --}}

                                <td>
                                    <span class="spm-price-heading">PER YEAR</span>

                                    <div class="spm-price">
                                        {{ $formatPrice($plan->yearly_price) }}
                                    </div>
                                </td>


                                {{-- CAPACITY --}}

                                <td>
                                    <div class="spm-capacity">

                                        <div class="spm-capacity-item">
                                            <i class="fas fa-users"></i>
                                            <strong>{{ number_format($plan->max_users) }}</strong>
                                            Users
                                        </div>

                                        <div class="spm-capacity-item">
                                            <i class="fas fa-code-branch"></i>
                                            <strong>{{ number_format($plan->max_branches) }}</strong>
                                            Branches
                                        </div>

                                    </div>
                                </td>


                                {{-- MODULES --}}

                                <td>
                                    <span class="spm-module-count">
                                        <i class="fas fa-puzzle-piece"></i>
                                        {{ $plan->modules_count }} Modules
                                    </span>
                                </td>


                                {{-- COMPANY ASSIGNMENTS --}}

                                <td>
                                    <span class="spm-assigned">
                                        {{ number_format($plan->subscriptions_count) }}
                                    </span>
                                    <span class="spm-price-period">Subscriptions</span>
                                </td>


                                {{-- STATUS --}}

                                <td>
                                    <span class="spm-status {{ $plan->status }}">
                                        {{ ucfirst($plan->status) }}
                                    </span>
                                </td>


                                {{-- ACTIONS --}}

                                <td>
                                    <div class="spm-actions">

                                        <a href="{{ route('super-admin.subscriptions.plans.edit', $plan) }}"
                                           class="spm-action"
                                           title="Edit Plan">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('super-admin.subscriptions.plans.destroy', $plan) }}"
                                              onsubmit="return confirm('Are you sure you want to delete {{ addslashes($plan->plan_name) }}?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="spm-action delete"
                                                    title="Delete Plan">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            <div class="spm-table-footer">

                <div class="spm-record-info">
                    Showing
                    <strong>{{ $plans->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $plans->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $plans->total() }}</strong>
                    subscription plans
                </div>

                <nav aria-label="Subscription plan pagination">
                    {{ $plans->links() }}
                </nav>

            </div>

        @else

            {{-- EMPTY STATE --}}

            <div class="spm-empty">

                <div class="spm-empty-icon">
                    <i class="fas fa-layer-group"></i>
                </div>

                <h4>
                    {{ request()->hasAny(['search', 'status']) ? 'No Matching Plans Found' : 'Your Plan Catalogue Is Empty' }}
                </h4>

                <p>
                    {{ request()->hasAny(['search', 'status'])
                        ? 'No subscription plans match your current search or filter criteria.'
                        : 'Create your first subscription package to begin managing company plans and pricing.' }}
                </p>

                @if(request()->hasAny(['search', 'status']))

                    <a href="{{ route('super-admin.subscriptions.plans.index') }}"
                       class="spm-create-btn">
                        <i class="fas fa-redo-alt"></i>
                        Clear Filters
                    </a>

                @else

                    <a href="{{ route('super-admin.subscriptions.plans.create') }}"
                       class="spm-create-btn">
                        <i class="fas fa-plus"></i>
                        Create First Plan
                    </a>

                @endif

            </div>

        @endif

    </div>

</div>

@endsection
