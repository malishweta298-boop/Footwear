
@extends('super-admin.layouts.app')

@section('title', 'Subscription Plan Management')
@section('page-heading', 'Subscription Plan Management')
@section('page-description', 'Manage subscription packages, pricing, platform capacity and feature availability.')

@section('content')

@php
    $currency = \App\Models\PlatformSetting::where('setting_key', 'default_currency')
        ->value('setting_value') ?? 'INR';

    $symbol = match ($currency) {
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        default => $currency . ' ',
    };

    $assignedPlans = \App\Models\CompanySubscription::select('subscription_plan_id')
        ->whereNotNull('subscription_plan_id')
        ->distinct()
        ->count('subscription_plan_id');

    $formatPrice = fn ($amount) => $symbol . number_format((float) $amount, 2);

    $hasFilters = request()->filled('search') || request()->filled('status');
    $createPlanUrl = route('super-admin.subscriptions.plans.create');
@endphp

<style>
    .plan-page {
        --navy: #12294A;
        --navy-light: #193B63;
        --blue: #24507F;
        --accent: #3F73AD;
        --pale: #EEF4FB;
        --border: #E2EAF3;
        --muted: #78899E;
        --text: #304963;

        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .plan-page,
    .plan-page * {
        box-sizing: border-box;
    }

    .plan-page a {
        text-decoration: none !important;
    }

    /* PAGE HEADER */

    .plan-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 22px;
        padding: 26px 28px;
        margin-bottom: 23px;
        background: linear-gradient(115deg, #12294A, #193B63 65%, #24507F);
        border-radius: 12px;
        color: #FFFFFF;
    }

    .plan-intro-content {
        max-width: 680px;
    }

    .plan-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 11px;
        color: #B9D0EA;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .plan-intro h2 {
        margin: 0 0 8px;
        color: #FFFFFF;
        font-size: 22px;
        font-weight: 800;
    }

    .plan-intro p {
        margin: 0;
        color: #D2E1F1;
        font-size: 12px;
        line-height: 1.7;
    }

    /* CREATE BUTTON - HIGH VISIBILITY */

    .plan-create-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 9px !important;
        flex-shrink: 0;
        position: relative;
        z-index: 5;
        min-height: 42px;
        padding: 0 18px;
        background: #FFFFFF !important;
        border: 1px solid #FFFFFF !important;
        border-radius: 7px;
        color: #12294A !important;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.2;
        visibility: visible !important;
        opacity: 1 !important;
        cursor: pointer;
        white-space: nowrap;
    }

    .plan-create-btn:hover,
    .plan-create-btn:focus {
        background: #EEF4FB !important;
        border-color: #EEF4FB !important;
        color: #12294A !important;
    }

    .plan-create-btn-dark {
        background: #12294A !important;
        border-color: #12294A !important;
        color: #FFFFFF !important;
    }

    .plan-create-btn-dark:hover,
    .plan-create-btn-dark:focus {
        background: #24507F !important;
        border-color: #24507F !important;
        color: #FFFFFF !important;
    }

    /* ALERTS */

    .plan-alert {
        padding: 12px 15px;
        margin-bottom: 17px;
        border-radius: 8px;
        font-size: 12px;
    }

    /* SECTION STRUCTURE */

    .plan-section {
        margin-bottom: 24px;
    }

    .plan-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
        margin-bottom: 13px;
    }

    .plan-section-heading h5 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
    }

    .plan-section-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .plan-section-caption {
        padding: 6px 10px;
        background: var(--pale);
        border: 1px solid var(--border);
        border-radius: 6px;
        color: var(--blue);
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* SUMMARY */

    .plan-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .plan-summary-card {
        min-height: 112px;
        padding: 16px 17px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 9px;
    }

    .plan-summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 13px;
    }

    .plan-summary-label {
        color: var(--muted);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    .plan-summary-icon {
        display: grid;
        place-items: center;
        width: 31px;
        height: 31px;
        background: var(--pale);
        border-radius: 7px;
        color: var(--blue);
        font-size: 12px;
    }

    .plan-summary-value {
        display: block;
        color: var(--navy);
        font-size: 25px;
        font-weight: 800;
        line-height: 1.1;
    }

    .plan-summary-description {
        margin-top: 5px;
        color: var(--muted);
        font-size: 10px;
    }

    /* REGISTER WORKSPACE */

    .plan-workspace {
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 11px;
    }

    .plan-workspace-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--border);
    }

    .plan-workspace-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .plan-workspace-icon {
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        background: var(--pale);
        border-radius: 8px;
        color: var(--blue);
        font-size: 14px;
    }

    .plan-workspace-title h5 {
        margin: 0 0 4px;
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
    }

    .plan-workspace-title p {
        margin: 0;
        color: var(--muted);
        font-size: 10px;
    }

    .plan-workspace-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
    }

    .plan-record-count {
        padding: 8px 10px;
        background: #F5F8FC;
        border: 1px solid var(--border);
        border-radius: 6px;
        color: var(--blue);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* FILTERS */

    .plan-filter-area {
        padding: 15px 20px;
        background: #FAFCFE;
        border-bottom: 1px solid var(--border);
    }

    .plan-filter-heading {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        color: #536B84;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .plan-filter-form {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .plan-filter-controls {
        display: flex;
        align-items: center;
        flex: 1;
        flex-wrap: wrap;
        gap: 9px;
    }

    .plan-search-box {
        position: relative;
        width: min(340px, 100%);
    }

    .plan-search-box i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #91A0B2;
        font-size: 11px;
    }

    .plan-input,
    .plan-select {
        width: 100%;
        height: 39px;
        padding: 0 12px;
        background: #FFFFFF;
        border: 1px solid #DCE5EF;
        border-radius: 7px;
        color: var(--navy);
        outline: none;
        font-family: inherit;
        font-size: 11px;
    }

    .plan-search-box .plan-input {
        padding-left: 34px;
    }

    .plan-select {
        width: 175px;
    }

    .plan-input:focus,
    .plan-select:focus {
        border-color: #8DB2DA;
        box-shadow: 0 0 0 3px rgba(94,143,197,.10);
    }

    .plan-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .plan-filter-button,
    .plan-reset-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 0 14px;
        border-radius: 7px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .plan-filter-button {
        background: var(--navy);
        border: 1px solid var(--navy);
        color: #FFFFFF;
    }

    .plan-filter-button:hover {
        background: var(--blue);
        border-color: var(--blue);
    }

    .plan-reset-button {
        background: #FFFFFF;
        border: 1px solid var(--border);
        color: #60748A !important;
    }

    .plan-reset-button:hover {
        background: var(--pale);
        color: var(--navy) !important;
    }

    /* TABLE */

    .plan-table-container {
        width: 100%;
        overflow-x: auto;
    }

    .plan-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
    }

    .plan-table thead th {
        padding: 13px 15px;
        background: #F5F8FC;
        border-bottom: 1px solid var(--border);
        color: #75869B;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .plan-table tbody td {
        padding: 15px;
        border-bottom: 1px solid #EDF1F6;
        color: var(--text);
        font-size: 11px;
        vertical-align: middle;
    }

    .plan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .plan-table tbody tr:hover {
        background: #FAFCFF;
    }

    .plan-identity {
        min-width: 185px;
    }

    .plan-name {
        margin-bottom: 5px;
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
    }

    .plan-code {
        color: #8292A5;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .4px;
    }

    .plan-description {
        max-width: 210px;
        margin-top: 6px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .plan-custom-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 8px;
        padding: 5px 7px;
        background: #F1F4FA;
        border-radius: 5px;
        color: #5C6E84;
        font-size: 8px;
        font-weight: 800;
    }

    .plan-price-cell {
        min-width: 110px;
    }

    .plan-price-period {
        display: block;
        margin-bottom: 5px;
        color: #8796A8;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .plan-price-value {
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .plan-capacity {
        min-width: 125px;
    }

    .plan-capacity-row {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 7px;
        color: #526B85;
        font-size: 10px;
        white-space: nowrap;
    }

    .plan-capacity-row:last-child {
        margin-bottom: 0;
    }

    .plan-capacity-row i {
        width: 13px;
        color: #7897BA;
    }

    .plan-module-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 9px;
        background: var(--pale);
        border: 1px solid #E3ECF6;
        border-radius: 6px;
        color: #315E8B;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .plan-assignment-value {
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
    }

    .plan-assignment-label {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 9px;
    }

    .plan-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .plan-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .plan-status.active {
        background: #E8F6EF;
        color: #218354;
    }

    .plan-status.inactive {
        background: #F0F2F5;
        color: #778498;
    }

    .plan-status.other {
        background: #FFF5E8;
        color: #A56B1E;
    }

    /* ACTIONS */

    .plan-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .plan-action-button {
        display: inline-grid;
        place-items: center;
        width: 32px;
        height: 32px;
        background: #FFFFFF;
        border: 1px solid #E1E9F2;
        border-radius: 6px;
        color: var(--blue);
        font-size: 11px;
        cursor: pointer;
    }

    .plan-action-button:hover {
        background: var(--pale);
        border-color: #C7D9EC;
        color: var(--navy);
    }

    .plan-action-button.delete {
        color: #C45B65;
    }

    .plan-action-button.delete:hover {
        background: #FFF1F2;
        border-color: #F2D5D8;
    }

    /* EMPTY STATE */

    .plan-empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .plan-empty-icon {
        display: grid;
        place-items: center;
        width: 58px;
        height: 58px;
        margin: 0 auto 15px;
        background: var(--pale);
        border-radius: 12px;
        color: var(--blue);
        font-size: 21px;
    }

    .plan-empty-state h4 {
        margin: 0 0 7px;
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
    }

    .plan-empty-state p {
        max-width: 430px;
        margin: 0 auto 18px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    /* PAGINATION */

    .plan-table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 14px 20px;
        background: #FCFDFE;
        border-top: 1px solid var(--border);
    }

    .plan-pagination-info {
        color: var(--muted);
        font-size: 10px;
    }

    .plan-pagination-info strong {
        color: var(--navy);
    }

    .plan-table-footer .pagination {
        margin: 0;
    }

    /* RESPONSIVE */

    @media(max-width: 1100px) {
        .plan-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 767px) {
        .plan-intro {
            align-items: flex-start;
            flex-direction: column;
            padding: 22px 20px;
        }

        .plan-intro h2 {
            font-size: 20px;
        }

        .plan-intro .plan-create-btn {
            width: 100%;
        }

        .plan-workspace-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 15px;
        }

        .plan-workspace-actions {
            width: 100%;
            justify-content: space-between;
        }

        .plan-workspace-actions .plan-create-btn {
            flex: 1;
        }

        .plan-filter-area {
            padding: 14px 15px;
        }

        .plan-filter-form,
        .plan-filter-controls {
            width: 100%;
        }

        .plan-filter-controls {
            align-items: stretch;
            flex-direction: column;
        }

        .plan-search-box,
        .plan-select {
            width: 100%;
        }

        .plan-filter-actions {
            width: 100%;
        }

        .plan-filter-button,
        .plan-reset-button {
            flex: 1;
        }

        .plan-table-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width: 430px) {
        .plan-summary-grid {
            grid-template-columns: 1fr;
        }

        .plan-workspace-actions {
            align-items: stretch;
            flex-direction: column;
        }
    }
</style>

<div class="plan-page">

    {{-- 01. PAGE HEADER --}}

    <section class="plan-intro">

        <div class="plan-intro-content">

            <div class="plan-breadcrumb">
                <i class="fas fa-cubes"></i>
                <span>Subscription Management</span>
                <i class="fas fa-chevron-right"></i>
                <span>Plan Catalogue</span>
            </div>

            <h2>Subscription Plan Catalogue</h2>

            <p>
                Manage commercial packages across the ZAPCODEX platform.
                Configure pricing, company capacity, module coverage and plan availability.
            </p>

        </div>

        <a href="{{ $createPlanUrl }}"
           class="plan-create-btn"
           aria-label="Create a new subscription plan">

            <i class="fas fa-plus"></i>
            Create Subscription Plan

        </a>

    </section>


    {{-- 02. SYSTEM FEEDBACK --}}

    @if(session('success'))
        <div class="alert alert-success plan-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger plan-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger plan-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ $errors->first() }}
        </div>
    @endif


    {{-- 03. PORTFOLIO OVERVIEW --}}

    <section class="plan-section">

        <div class="plan-section-heading">
            <div>
                <h5>Portfolio Overview</h5>
                <p>Summary of configured subscription packages and their availability.</p>
            </div>

            <span class="plan-section-caption">
                <i class="fas fa-chart-pie mr-1"></i>
                PLAN SUMMARY
            </span>
        </div>

        <div class="plan-summary-grid">

            <div class="plan-summary-card">
                <div class="plan-summary-top">
                    <span class="plan-summary-label">Total Plans</span>
                    <span class="plan-summary-icon">
                        <i class="fas fa-layer-group"></i>
                    </span>
                </div>
                <strong class="plan-summary-value">{{ number_format($totalPlans) }}</strong>
                <div class="plan-summary-description">Registered subscription packages</div>
            </div>

            <div class="plan-summary-card">
                <div class="plan-summary-top">
                    <span class="plan-summary-label">Active Plans</span>
                    <span class="plan-summary-icon">
                        <i class="fas fa-check-circle"></i>
                    </span>
                </div>
                <strong class="plan-summary-value">{{ number_format($activePlans) }}</strong>
                <div class="plan-summary-description">Available for new subscriptions</div>
            </div>

            <div class="plan-summary-card">
                <div class="plan-summary-top">
                    <span class="plan-summary-label">Inactive Plans</span>
                    <span class="plan-summary-icon">
                        <i class="fas fa-pause-circle"></i>
                    </span>
                </div>
                <strong class="plan-summary-value">{{ number_format($inactivePlans) }}</strong>
                <div class="plan-summary-description">Currently unavailable for assignment</div>
            </div>

            <div class="plan-summary-card">
                <div class="plan-summary-top">
                    <span class="plan-summary-label">Plans In Use</span>
                    <span class="plan-summary-icon">
                        <i class="fas fa-building"></i>
                    </span>
                </div>
                <strong class="plan-summary-value">{{ number_format($assignedPlans) }}</strong>
                <div class="plan-summary-description">Distinct plans assigned to companies</div>
            </div>

        </div>

    </section>


    {{-- 04. PLAN ADMINISTRATION --}}

    <section class="plan-section">

        <div class="plan-section-heading">
            <div>
                <h5>Plan Administration</h5>
                <p>Search, review and maintain subscription packages configured on the platform.</p>
            </div>
        </div>

        <div class="plan-workspace">

            {{-- REGISTER HEADER AND CREATE ACTION --}}

            <div class="plan-workspace-header">

                <div class="plan-workspace-title">

                    <div class="plan-workspace-icon">
                        <i class="fas fa-list-ul"></i>
                    </div>

                    <div>
                        <h5>Subscription Plan Register</h5>
                        <p>Plan identity, commercial terms, capacity and management controls.</p>
                    </div>

                </div>

                <div class="plan-workspace-actions">

                    <span class="plan-record-count">
                        {{ number_format($plans->total()) }} RECORDS
                    </span>

                    <a href="{{ $createPlanUrl }}"
                       class="plan-create-btn plan-create-btn-dark">

                        <i class="fas fa-plus"></i>
                        Create Plan

                    </a>

                </div>

            </div>


            {{-- SEARCH AND FILTERS --}}

            <div class="plan-filter-area">

                <div class="plan-filter-heading">
                    <i class="fas fa-filter"></i>
                    Search and Filter Records
                </div>

                <form method="GET"
                      action="{{ route('super-admin.subscriptions.plans.index') }}"
                      class="plan-filter-form">

                    <div class="plan-filter-controls">

                        <div class="plan-search-box">
                            <i class="fas fa-search"></i>

                            <input
                                type="text"
                                name="search"
                                class="plan-input"
                                placeholder="Search by plan name or code..."
                                value="{{ request('search') }}"
                            >
                        </div>

                        <select name="status" class="plan-select">
                            <option value="">All Plan Statuses</option>

                            <option value="active"
                                @selected(request('status') === 'active')>
                                Active
                            </option>

                            <option value="inactive"
                                @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>

                    </div>

                    <div class="plan-filter-actions">

                        <button type="submit" class="plan-filter-button">
                            <i class="fas fa-search"></i>
                            Apply Filters
                        </button>

                        @if($hasFilters)
                            <a href="{{ route('super-admin.subscriptions.plans.index') }}"
                               class="plan-reset-button">
                                <i class="fas fa-redo-alt"></i>
                                Reset
                            </a>
                        @endif

                    </div>

                </form>

            </div>


            {{-- 05. PLAN RECORDS --}}

            @if($plans->count())

                <div class="plan-table-container">

                    <table class="plan-table">

                        <thead>
                            <tr>
                                <th>Plan Information</th>
                                <th>Monthly Price</th>
                                <th>Quarterly Price</th>
                                <th>Annual Price</th>
                                <th>Capacity</th>
                                <th>Modules</th>
                                <th>Assignments</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($plans as $plan)

                                <tr>

                                    <td>
                                        <div class="plan-identity">

                                            <div class="plan-name">
                                                {{ $plan->plan_name }}
                                            </div>

                                            <div class="plan-code">
                                                PLAN CODE: {{ $plan->plan_code }}
                                            </div>

                                            @if($plan->description)
                                                <div class="plan-description">
                                                    {{ \Illuminate\Support\Str::limit($plan->description, 70) }}
                                                </div>
                                            @endif

                                            @if($plan->is_custom_pricing)
                                                <span class="plan-custom-label">
                                                    <i class="fas fa-handshake"></i>
                                                    CUSTOM PRICING
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                    <td>
                                        <div class="plan-price-cell">
                                            <span class="plan-price-period">Monthly</span>
                                            <strong class="plan-price-value">
                                                {{ $formatPrice($plan->monthly_price) }}
                                            </strong>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="plan-price-cell">
                                            <span class="plan-price-period">Quarterly</span>
                                            <strong class="plan-price-value">
                                                {{ $formatPrice($plan->quarterly_price) }}
                                            </strong>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="plan-price-cell">
                                            <span class="plan-price-period">Annually</span>
                                            <strong class="plan-price-value">
                                                {{ $formatPrice($plan->yearly_price) }}
                                            </strong>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="plan-capacity">

                                            <div class="plan-capacity-row">
                                                <i class="fas fa-users"></i>
                                                <strong>{{ number_format($plan->max_users) }}</strong>
                                                Users
                                            </div>

                                            <div class="plan-capacity-row">
                                                <i class="fas fa-code-branch"></i>
                                                <strong>{{ number_format($plan->max_branches) }}</strong>
                                                Branches
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        <span class="plan-module-badge">
                                            <i class="fas fa-puzzle-piece"></i>
                                            {{ $plan->modules_count }} Modules
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="plan-assignment-value">
                                            {{ number_format($plan->subscriptions_count) }}
                                        </strong>
                                        <span class="plan-assignment-label">Subscriptions</span>
                                    </td>

                                    <td>
                                        @php
                                            $statusClass = match (strtolower($plan->status ?? '')) {
                                                'active' => 'active',
                                                'inactive' => 'inactive',
                                                default => 'other',
                                            };
                                        @endphp

                                        <span class="plan-status {{ $statusClass }}">
                                            {{ ucfirst($plan->status ?? 'Unknown') }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="plan-actions">

                                            <a href="{{ route('super-admin.subscriptions.plans.edit', $plan) }}"
                                               class="plan-action-button"
                                               title="Edit Subscription Plan"
                                               aria-label="Edit {{ $plan->plan_name }}">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('super-admin.subscriptions.plans.destroy', $plan) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this subscription plan?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="plan-action-button delete"
                                                        title="Delete Subscription Plan"
                                                        aria-label="Delete {{ $plan->plan_name }}">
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


                {{-- TABLE FOOTER --}}

                <div class="plan-table-footer">

                    <div class="plan-pagination-info">
                        Showing
                        <strong>{{ $plans->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $plans->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ number_format($plans->total()) }}</strong>
                        subscription plans
                    </div>

                    <nav aria-label="Subscription plan pagination">
                        {{ $plans->appends(request()->query())->links() }}
                    </nav>

                </div>

            @else

                {{-- EMPTY STATE --}}

                <div class="plan-empty-state">

                    <div class="plan-empty-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>

                    <h4>
                        {{ $hasFilters
                            ? 'No Matching Subscription Plans'
                            : 'No Subscription Plans Available' }}
                    </h4>

                    <p>
                        {{ $hasFilters
                            ? 'No plans match the current search or status filters. Adjust your filters or reset the search.'
                            : 'No subscription plans have been configured yet. Create your first plan to begin managing platform packages.' }}
                    </p>

                    @if($hasFilters)

                        <a href="{{ route('super-admin.subscriptions.plans.index') }}"
                           class="plan-reset-button">
                            <i class="fas fa-redo-alt"></i>
                            Clear Filters
                        </a>

                    @else

                        <a href="{{ $createPlanUrl }}"
                           class="plan-create-btn plan-create-btn-dark">
                            <i class="fas fa-plus"></i>
                            Create First Subscription Plan
                        </a>

                    @endif

                </div>

            @endif

        </div>

    </section>

</div>

@endsection
