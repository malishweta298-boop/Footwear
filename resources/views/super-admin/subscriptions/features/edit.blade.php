@extends('super-admin.layouts.app')

@section('title', 'Configure Plan Features')
@section('page-heading', 'Module Access Control')
@section('page-description', 'Manage subscription entitlements and platform module availability.')

@section('content')

@php
    $moduleGroups = [
        'Core Platform' => [
            'DASHBOARD', 'USER_MANAGEMENT', 'ROLES_PERMISSIONS',
            'BRANCH_MANAGEMENT', 'ACTIVITY_LOGS',
        ],
        'Products & Procurement' => [
            'PRODUCT_MANAGEMENT', 'SUPPLIER_MANAGEMENT',
            'PURCHASES', 'PURCHASE_RETURNS',
        ],
        'Inventory & Distribution' => [
            'INVENTORY', 'STOCK_TRANSFERS',
        ],
        'Sales & Customers' => [
            'RETAIL_SALES', 'WHOLESALE_SALES', 'SALES_RETURNS',
        ],
        'Finance & Intelligence' => [
            'EXPENSES', 'ACCOUNTING', 'BANK_ACCOUNTS', 'REPORTS',
        ],
    ];

    $moduleIcons = [
        'DASHBOARD' => 'fa-chart-pie',
        'USER_MANAGEMENT' => 'fa-users',
        'ROLES_PERMISSIONS' => 'fa-user-shield',
        'BRANCH_MANAGEMENT' => 'fa-code-branch',
        'ACTIVITY_LOGS' => 'fa-history',
        'PRODUCT_MANAGEMENT' => 'fa-boxes',
        'SUPPLIER_MANAGEMENT' => 'fa-truck',
        'PURCHASES' => 'fa-shopping-cart',
        'PURCHASE_RETURNS' => 'fa-undo',
        'INVENTORY' => 'fa-warehouse',
        'STOCK_TRANSFERS' => 'fa-exchange-alt',
        'RETAIL_SALES' => 'fa-store',
        'WHOLESALE_SALES' => 'fa-building',
        'SALES_RETURNS' => 'fa-reply',
        'EXPENSES' => 'fa-receipt',
        'ACCOUNTING' => 'fa-calculator',
        'BANK_ACCOUNTS' => 'fa-university',
        'REPORTS' => 'fa-chart-bar',
    ];

    /*
    |--------------------------------------------------------------------------
    | Preserve inactive assignments
    |--------------------------------------------------------------------------
    */

    $existingInactiveIds = $plan->modules()
        ->where('subscription_modules.is_active', false)
        ->pluck('subscription_modules.id')
        ->map(fn ($id) => (int) $id)
        ->toArray();

    $oldModuleIds = old('modules', $selectedModules);

    $selectedIds = array_values(array_unique(array_merge(
        array_map('intval', is_array($oldModuleIds) ? $oldModuleIds : []),
        $existingInactiveIds
    )));

    $selectedCount = count($selectedIds);
    $totalModules = $modules->count();
    $assignedCompanies = $plan->subscriptions()->count();
@endphp

<style>
    /* =========================================================
       ZAPCODEX — CONFIGURE PLAN FEATURES
       Locked theme · sidebar #255267
    ========================================================= */
    .pf-workspace {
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

        color: var(--text);
        font-family: var(--f-body);
    }

    .pf-workspace *,
    .pf-workspace *::before,
    .pf-workspace *::after {
        box-sizing: border-box;
    }

    /* ---------- BREADCRUMB ---------- */
    .pf-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 16px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .pf-breadcrumb a {
        color: var(--side);
        text-decoration: none;
    }

    .pf-breadcrumb a:hover {
        color: var(--side-dark);
    }

    .pf-breadcrumb i {
        font-size: 9px;
    }

    /* ---------- HERO ---------- */
    .pf-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 26px 28px;
        border-radius: 16px;
        background: linear-gradient(125deg, var(--side) 0%, var(--side-soft) 100%);
        color: #fff;
        box-shadow: var(--shadow);
    }

    .pf-hero::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        right: -65px;
        top: -130px;
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255, 255, 255, 0.025),
                    0 0 0 58px rgba(255, 255, 255, 0.02);
        pointer-events: none;
    }

    .pf-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .pf-eyebrow {
        margin-bottom: 9px;
        color: rgba(255, 255, 255, 0.70);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .pf-hero h2 {
        margin: 0 0 8px;
        color: #fff;
        font-family: var(--f-head);
        font-size: 25px;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }

    .pf-hero p {
        max-width: 590px;
        margin: 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 12px;
        line-height: 1.6;
    }

    .pf-hero-actions {
        display: flex;
        gap: 9px;
        flex-shrink: 0;
    }

    .pf-hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.12);
        color: #fff !important;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.2s ease;
    }

    .pf-hero-btn:hover {
        background: rgba(255, 255, 255, 0.22);
    }

    /* ---------- OVERVIEW METRICS ---------- */
    .pf-overview {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 19px;
    }

    .pf-metric {
        min-width: 0;
        padding: 16px 17px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--shadow);
    }

    .pf-metric-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .pf-metric-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--pill);
        color: var(--side);
        font-size: 13px;
    }

    .pf-metric-label {
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.55px;
        text-transform: uppercase;
    }

    .pf-metric-value {
        color: var(--side);
        font-family: var(--f-head);
        font-size: 23px;
        font-weight: 800;
        line-height: 1.2;
    }

    .pf-metric-note {
        margin-top: 5px;
        color: var(--muted);
        font-size: 10px;
    }

    /* ---------- MAIN LAYOUT ---------- */
    .pf-main-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 285px;
        gap: 18px;
        align-items: start;
    }

    .pf-card {
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: #fff;
        box-shadow: var(--shadow);
    }

    .pf-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 19px 22px;
        border-bottom: 1px solid var(--line);
    }

    .pf-card-header h4 {
        margin: 0 0 5px;
        color: var(--text);
        font-family: var(--f-head);
        font-size: 14px;
        font-weight: 800;
    }

    .pf-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .pf-header-badge {
        padding: 7px 10px;
        border-radius: 7px;
        background: var(--pill);
        color: var(--side);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ---------- TOOLBAR ---------- */
    .pf-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 12px 20px;
        border-bottom: 1px solid var(--line);
        background: #F8FBFD;
    }

    .pf-toolbar-label {
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
    }

    .pf-toolbar-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .pf-tool-btn {
        padding: 7px 10px;
        border: 1px solid var(--line);
        border-radius: 7px;
        background: #fff;
        color: var(--side);
        font-family: var(--f-body);
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .pf-tool-btn:hover {
        border-color: var(--side);
        background: var(--soft);
        color: var(--side-dark);
    }

    /* ---------- GROUPS ---------- */
    .pf-groups {
        padding: 5px 20px 19px;
    }

    .pf-group {
        padding-top: 18px;
    }

    .pf-group-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 11px;
    }

    .pf-group-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--text);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.55px;
        text-transform: uppercase;
    }

    .pf-group-title::before {
        content: "";
        width: 3px;
        height: 17px;
        border-radius: 4px;
        background: var(--side);
    }

    .pf-group-count {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    /* ---------- MODULE GRID ---------- */
    .pf-module-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .pf-module {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 68px;
        margin: 0;
        padding: 12px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }

    .pf-module:hover {
        border-color: #B8D4E0;
        background: #FAFCFE;
    }

    .pf-module.is-selected {
        border-color: var(--side);
        background: var(--soft);
        box-shadow: 0 0 0 1px var(--side);
    }

    .pf-module.is-inactive {
        border-style: dashed;
        background: #F8FBFD;
        cursor: not-allowed;
        opacity: 0.78;
    }

    .pf-module.is-inactive:hover {
        border-color: var(--line);
        background: #F8FBFD;
    }

    .pf-module-check {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        accent-color: var(--side);
        cursor: pointer;
    }

    .pf-module-check:disabled {
        cursor: not-allowed;
    }

    .pf-module-icon {
        display: grid;
        place-items: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 9px;
        background: var(--pill);
        color: var(--side);
        font-size: 13px;
    }

    .pf-module-copy {
        flex: 1;
        min-width: 0;
    }

    .pf-module-copy strong {
        display: block;
        margin-bottom: 4px;
        color: var(--text);
        font-size: 11px;
        font-weight: 800;
    }

    .pf-module-copy small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        font-weight: 500;
        line-height: 1.4;
    }

    .pf-module-state {
        flex-shrink: 0;
        color: var(--muted);
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .pf-module.is-selected .pf-module-state {
        color: var(--side);
    }

    /* ---------- ERROR ---------- */
    .pf-error {
        margin: 15px 20px 0;
        padding: 11px 13px;
        border: 1px solid #F4D6D6;
        border-radius: 8px;
        background: #FBEAE9;
        color: var(--bad);
        font-size: 11px;
        font-weight: 600;
    }

    /* ---------- SIDEBAR ---------- */
    .pf-sidebar {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .pf-sidebar-card {
        padding: 18px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--shadow);
    }

    .pf-sidebar-title {
        margin-bottom: 13px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.7px;
        text-transform: uppercase;
    }

    .pf-plan-name {
        margin-bottom: 5px;
        color: var(--text);
        font-family: var(--f-head);
        font-size: 19px;
        font-weight: 800;
    }

    .pf-plan-code {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .pf-plan-status {
        display: inline-block;
        margin-top: 12px;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .pf-plan-status.active {
        background: #E4F3EC;
        color: var(--ok);
    }

    .pf-plan-status.inactive {
        background: #FBEAE9;
        color: var(--bad);
    }

    .pf-sidebar-divider {
        height: 1px;
        margin: 15px 0;
        background: var(--line);
    }

    .pf-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .pf-info-row:last-child {
        margin-bottom: 0;
    }

    .pf-info-row span {
        color: var(--muted);
        font-size: 10px;
    }

    .pf-info-row strong {
        color: var(--text);
        font-size: 11px;
        font-weight: 800;
        text-align: right;
    }

    /* ---------- PROGRESS ---------- */
    .pf-selection-progress {
        height: 7px;
        margin: 12px 0 8px;
        overflow: hidden;
        border-radius: 20px;
        background: var(--line);
    }

    .pf-selection-progress span {
        display: block;
        width: 0;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, var(--side), var(--side-soft));
        transition: width 0.2s ease;
    }

    .pf-selection-caption {
        display: flex;
        justify-content: space-between;
        color: var(--muted);
        font-size: 10px;
    }

    .pf-selection-caption strong {
        color: var(--side);
    }

    /* ---------- NOTE ---------- */
    .pf-note {
        padding: 13px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: var(--soft);
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .pf-note strong {
        display: block;
        margin-bottom: 5px;
        color: var(--side);
        font-size: 11px;
    }

    .pf-note i {
        margin-right: 5px;
    }

    /* ---------- STICKY ACTIONS ---------- */
    .pf-sticky-actions {
        position: sticky;
        bottom: 12px;
        z-index: 5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 18px;
        padding: 12px 17px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.97);
        box-shadow: 0 7px 25px rgba(37, 82, 103, 0.09);
        backdrop-filter: blur(10px);
    }

    .pf-save-caption {
        color: var(--muted);
        font-size: 10px;
    }

    .pf-save-caption strong {
        display: block;
        margin-bottom: 3px;
        color: var(--text);
        font-size: 12px;
    }

    .pf-action-buttons {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .pf-cancel-btn,
    .pf-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 8px;
        font-family: var(--f-body);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
    }

    .pf-cancel-btn {
        border: 1px solid var(--line);
        background: #fff;
        color: var(--side) !important;
    }

    .pf-cancel-btn:hover {
        background: var(--soft);
        color: var(--side-dark) !important;
    }

    .pf-save-btn {
        border: 1px solid var(--side);
        background: var(--side);
        color: #fff;
    }

    .pf-save-btn:hover {
        border-color: var(--side-dark);
        background: var(--side-dark);
        color: #fff;
    }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 1100px) {
        .pf-main-layout {
            grid-template-columns: minmax(0, 1fr) 250px;
        }
    }

    @media (max-width: 900px) {
        .pf-overview {
            grid-template-columns: repeat(2, 1fr);
        }

        .pf-main-layout {
            grid-template-columns: 1fr;
        }

        .pf-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .pf-hero-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .pf-hero h2 {
            font-size: 21px;
        }

        .pf-module-grid,
        .pf-sidebar {
            grid-template-columns: 1fr;
        }

        .pf-overview {
            gap: 9px;
        }

        .pf-metric {
            padding: 12px;
        }

        .pf-sticky-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .pf-action-buttons {
            width: 100%;
        }

        .pf-action-buttons > * {
            flex: 1;
        }
    }
</style>

<div class="pf-workspace">

    <div class="pf-breadcrumb">
        <a href="{{ route('super-admin.subscriptions.dashboard') }}">Subscription Management</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('super-admin.subscriptions.features.index') }}">Module Access Control</a>
        <i class="fas fa-chevron-right"></i>
        <span>{{ $plan->plan_name }}</span>
    </div>

    <div class="pf-hero">
        <div class="pf-hero-content">
            <div>
                <div class="pf-eyebrow">Subscription Configuration / Plan Entitlements</div>
                <h2>{{ $plan->plan_name }} — Module Access</h2>
                <p>Define the platform capabilities available to companies subscribed to this plan.</p>
            </div>

            <div class="pf-hero-actions">
                <a href="{{ route('super-admin.subscriptions.features.index') }}" class="pf-hero-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Plans
                </a>
                <a href="{{ route('super-admin.subscriptions.plans.edit', $plan) }}" class="pf-hero-btn">
                    <i class="fas fa-pen"></i>
                    Edit Plan
                </a>
            </div>
        </div>
    </div>

    <div class="pf-overview">
        <div class="pf-metric">
            <div class="pf-metric-top">
                <span class="pf-metric-label">Available Modules</span>
                <span class="pf-metric-icon"><i class="fas fa-cubes"></i></span>
            </div>
            <div class="pf-metric-value">{{ $totalModules }}</div>
            <div class="pf-metric-note">Platform modules registered</div>
        </div>

        <div class="pf-metric">
            <div class="pf-metric-top">
                <span class="pf-metric-label">Selected Modules</span>
                <span class="pf-metric-icon"><i class="fas fa-check-double"></i></span>
            </div>
            <div class="pf-metric-value" id="topSelectedCount">{{ $selectedCount }}</div>
            <div class="pf-metric-note">Included in this subscription tier</div>
        </div>

        <div class="pf-metric">
            <div class="pf-metric-top">
                <span class="pf-metric-label">Subscribed Companies</span>
                <span class="pf-metric-icon"><i class="fas fa-building"></i></span>
            </div>
            <div class="pf-metric-value">{{ $assignedCompanies }}</div>
            <div class="pf-metric-note">Companies assigned to this plan</div>
        </div>

        <div class="pf-metric">
            <div class="pf-metric-top">
                <span class="pf-metric-label">Monthly Pricing</span>
                <span class="pf-metric-icon"><i class="fas fa-wallet"></i></span>
            </div>
            <div class="pf-metric-value" style="font-size:20px;">
                ₹{{ number_format((float) $plan->monthly_price, 2) }}
            </div>
            <div class="pf-metric-note">Plan commercial value</div>
        </div>
    </div>

    <form method="POST"
          action="{{ route('super-admin.subscriptions.features.update', $plan) }}"
          id="moduleAccessForm">
        @csrf
        @method('PUT')

        <div class="pf-main-layout">

            <main class="pf-card">

                <div class="pf-card-header">
                    <div>
                        <h4>Module Entitlement Configuration</h4>
                        <p>Enable the modules that this subscription plan is allowed to access.</p>
                    </div>
                    <span class="pf-header-badge">{{ $totalModules }} REGISTERED</span>
                </div>

                <div class="pf-toolbar">
                    <span class="pf-toolbar-label">
                        <i class="fas fa-sliders-h mr-1"></i>
                        Configure module availability
                    </span>

                    <div class="pf-toolbar-actions">
                        <button type="button" class="pf-tool-btn" id="selectAllModules">Select All</button>
                        <button type="button" class="pf-tool-btn" id="clearAllModules">Clear All</button>
                    </div>
                </div>

                @if($errors->has('modules'))
                    <div class="pf-error">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $errors->first('modules') }}
                    </div>
                @endif

                <div class="pf-groups">

                    @foreach($moduleGroups as $groupName => $groupCodes)

                        @php
                            $groupModules = $modules->filter(
                                fn($module) => in_array($module->module_code, $groupCodes)
                            );
                        @endphp

                        @if($groupModules->isNotEmpty())
                            <section class="pf-group">

                                <div class="pf-group-heading">
                                    <div class="pf-group-title">{{ $groupName }}</div>
                                    <span class="pf-group-count">{{ $groupModules->count() }} MODULES</span>
                                </div>

                                <div class="pf-module-grid">

                                    @foreach($groupModules as $module)

                                        @php
                                            $isChecked = in_array((int) $module->id, $selectedIds);
                                            $isInactive = ! (bool) $module->is_active;
                                        @endphp

                                        <label class="pf-module
                                            {{ $isChecked ? 'is-selected' : '' }}
                                            {{ $isInactive ? 'is-inactive' : '' }}">

                                            <input
                                                type="checkbox"
                                                name="modules[]"
                                                value="{{ $module->id }}"
                                                class="pf-module-check"
                                                {{ $isChecked ? 'checked' : '' }}
                                                {{ $isInactive ? 'disabled' : '' }}
                                            >

                                            <span class="pf-module-icon">
                                                <i class="fas {{ $moduleIcons[$module->module_code] ?? 'fa-puzzle-piece' }}"></i>
                                            </span>

                                            <span class="pf-module-copy">
                                                <strong>{{ $module->module_name }}</strong>
                                                <small>{{ $module->description ?: 'Business module access' }}</small>
                                            </span>

                                            <span class="pf-module-state">
                                                @if($isInactive)
                                                    {{ $isChecked ? 'Inactive · Retained' : 'Inactive' }}
                                                @else
                                                    {{ $isChecked ? 'Enabled' : 'Off' }}
                                                @endif
                                            </span>

                                        </label>

                                    @endforeach

                                </div>
                            </section>
                        @endif

                    @endforeach

                    @php
                        $groupedCodes = collect($moduleGroups)->flatten()->all();
                        $otherModules = $modules->whereNotIn('module_code', $groupedCodes);
                    @endphp

                    @if($otherModules->isNotEmpty())
                        <section class="pf-group">

                            <div class="pf-group-heading">
                                <div class="pf-group-title">Other Modules</div>
                                <span class="pf-group-count">{{ $otherModules->count() }} MODULES</span>
                            </div>

                            <div class="pf-module-grid">

                                @foreach($otherModules as $module)

                                    @php
                                        $isChecked = in_array((int) $module->id, $selectedIds);
                                        $isInactive = ! (bool) $module->is_active;
                                    @endphp

                                    <label class="pf-module
                                        {{ $isChecked ? 'is-selected' : '' }}
                                        {{ $isInactive ? 'is-inactive' : '' }}">

                                        <input
                                            type="checkbox"
                                            name="modules[]"
                                            value="{{ $module->id }}"
                                            class="pf-module-check"
                                            {{ $isChecked ? 'checked' : '' }}
                                            {{ $isInactive ? 'disabled' : '' }}
                                        >

                                        <span class="pf-module-icon">
                                            <i class="fas fa-puzzle-piece"></i>
                                        </span>

                                        <span class="pf-module-copy">
                                            <strong>{{ $module->module_name }}</strong>
                                            <small>{{ $module->description ?: 'Business module access' }}</small>
                                        </span>

                                        <span class="pf-module-state">
                                            @if($isInactive)
                                                {{ $isChecked ? 'Inactive · Retained' : 'Inactive' }}
                                            @else
                                                {{ $isChecked ? 'Enabled' : 'Off' }}
                                            @endif
                                        </span>

                                    </label>

                                @endforeach

                            </div>
                        </section>
                    @endif

                </div>
            </main>

            <aside class="pf-sidebar">

                <div class="pf-sidebar-card">
                    <div class="pf-sidebar-title">Subscription Plan</div>

                    <div class="pf-plan-name">{{ $plan->plan_name }}</div>
                    <div class="pf-plan-code">{{ $plan->plan_code }}</div>

                    <span class="pf-plan-status {{ $plan->status === 'active' ? 'active' : 'inactive' }}">
                        {{ $plan->status }}
                    </span>

                    <div class="pf-sidebar-divider"></div>

                    <div class="pf-info-row">
                        <span>Monthly</span>
                        <strong>₹{{ number_format((float) $plan->monthly_price, 2) }}</strong>
                    </div>

                    <div class="pf-info-row">
                        <span>Quarterly</span>
                        <strong>₹{{ number_format((float) $plan->quarterly_price, 2) }}</strong>
                    </div>

                    <div class="pf-info-row">
                        <span>Yearly</span>
                        <strong>₹{{ number_format((float) $plan->yearly_price, 2) }}</strong>
                    </div>

                    <div class="pf-sidebar-divider"></div>

                    <div class="pf-info-row">
                        <span>Maximum Users</span>
                        <strong>{{ $plan->max_users }}</strong>
                    </div>

                    <div class="pf-info-row">
                        <span>Maximum Branches</span>
                        <strong>{{ $plan->max_branches }}</strong>
                    </div>
                </div>

                <div class="pf-sidebar-card">
                    <div class="pf-sidebar-title">Access Configuration Summary</div>

                    <div class="pf-info-row">
                        <span>Enabled / Retained</span>
                        <strong id="sidebarSelectedCount">{{ $selectedCount }}</strong>
                    </div>

                    <div class="pf-info-row">
                        <span>Registered modules</span>
                        <strong>{{ $totalModules }}</strong>
                    </div>

                    <div class="pf-selection-progress">
                        <span id="selectionProgress"></span>
                    </div>

                    <div class="pf-selection-caption">
                        <span>Selection coverage</span>
                        <strong id="selectionPercentage">0%</strong>
                    </div>
                </div>

                <div class="pf-note">
                    <strong><i class="fas fa-info-circle"></i> Important</strong>
                    Inactive modules cannot be newly assigned. Existing inactive assignments are retained until the module is activated again. Saving these settings updates the plan's module assignments in the central subscription database.
                </div>

            </aside>

        </div>

        <div class="pf-sticky-actions">
            <div class="pf-save-caption">
                <strong>Review your module configuration</strong>
                Your changes will be saved to the central subscription database.
            </div>

            <div class="pf-action-buttons">
                <a href="{{ route('super-admin.subscriptions.features.index') }}" class="pf-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="pf-save-btn">
                    <i class="fas fa-save"></i>
                    Save Access Configuration
                </button>
            </div>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = Array.from(
        document.querySelectorAll('.pf-module-check')
    );

    const countElements = [
        document.getElementById('topSelectedCount'),
        document.getElementById('sidebarSelectedCount')
    ];

    const percentage = document.getElementById('selectionPercentage');
    const progress = document.getElementById('selectionProgress');

    function updateSelection() {

        let selected = 0;

        checkboxes.forEach(function (checkbox) {

            const card = checkbox.closest('.pf-module');
            const state = card.querySelector('.pf-module-state');

            if (checkbox.checked) {
                selected++;
                card.classList.add('is-selected');
            } else {
                card.classList.remove('is-selected');
            }

            if (checkbox.disabled) {
                state.textContent = checkbox.checked
                    ? 'Inactive · Retained'
                    : 'Inactive';
            } else {
                state.textContent = checkbox.checked
                    ? 'Enabled'
                    : 'Off';
            }
        });

        countElements.forEach(function (element) {
            if (element) element.textContent = selected;
        });

        const total = checkboxes.length;
        const percent = total > 0
            ? Math.round((selected / total) * 100)
            : 0;

        percentage.textContent = percent + '%';
        progress.style.width = percent + '%';
    }

    document.getElementById('selectAllModules').addEventListener('click', function () {
        checkboxes.forEach(function (checkbox) {
            if (!checkbox.disabled) {
                checkbox.checked = true;
            }
        });

        updateSelection();
    });

    document.getElementById('clearAllModules').addEventListener('click', function () {
        checkboxes.forEach(function (checkbox) {
            if (!checkbox.disabled) {
                checkbox.checked = false;
            }
        });

        updateSelection();
    });

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelection);
    });

    updateSelection();
});
</script>

@endsection