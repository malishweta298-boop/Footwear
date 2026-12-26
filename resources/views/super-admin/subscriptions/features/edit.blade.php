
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
    .pf-workspace {
        --navy: #12294A;
        --blue: #24507F;
        --accent: #5E8FC5;
        --line: #E2EAF3;
        --muted: #73839A;
        --surface: #FFFFFF;
        --canvas: #F5F8FC;
        color: var(--navy);
    }

    .pf-workspace * { box-sizing: border-box; }

    .pf-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 16px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .pf-breadcrumb a {
        color: var(--blue);
        text-decoration: none;
    }

    .pf-breadcrumb i { font-size: 9px; }

    .pf-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(115deg, #102440 0%, #17375C 55%, #24507F 100%);
        border-radius: 17px;
        padding: 27px 30px;
        color: #fff;
        margin-bottom: 20px;
    }

    .pf-hero:after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        right: -65px;
        top: -130px;
        box-shadow: 0 0 0 28px rgba(255,255,255,.025),
                    0 0 0 58px rgba(255,255,255,.02);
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
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        color: #B9D0EA;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .pf-hero h2 {
        font-size: 25px;
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .pf-hero p {
        color: #DCE8F4;
        font-size: 12px;
        margin: 0;
        max-width: 590px;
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
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,.28);
        color: #fff !important;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        background: rgba(255,255,255,.08);
    }

    .pf-hero-btn:hover { background: rgba(255,255,255,.17); }

    .pf-overview {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 19px;
    }

    .pf-metric {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 16px 17px;
        min-width: 0;
    }

    .pf-metric-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .pf-metric-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        color: var(--blue);
        background: #EAF1FA;
        font-size: 13px;
    }

    .pf-metric-label {
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .55px;
    }

    .pf-metric-value {
        font-size: 23px;
        font-weight: 800;
        line-height: 1.2;
    }

    .pf-metric-note {
        color: var(--muted);
        font-size: 10px;
        margin-top: 5px;
    }

    .pf-main-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 285px;
        gap: 18px;
        align-items: start;
    }

    .pf-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
    }

    .pf-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
    }

    .pf-card-header h4 {
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .pf-card-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .pf-header-badge {
        background: #EAF1FA;
        color: var(--blue);
        border-radius: 7px;
        padding: 7px 10px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pf-toolbar {
        padding: 12px 20px;
        background: #FAFCFE;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pf-toolbar-label {
        color: #526780;
        font-size: 11px;
        font-weight: 700;
    }

    .pf-toolbar-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .pf-tool-btn {
        border: 1px solid #DCE5F0;
        background: #fff;
        color: var(--blue);
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .pf-tool-btn:hover {
        background: #EDF4FC;
        border-color: #B8CDE4;
    }

    .pf-groups { padding: 5px 20px 19px; }

    .pf-group { padding-top: 18px; }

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
        font-size: 11px;
        font-weight: 800;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: .55px;
    }

    .pf-group-title:before {
        content: "";
        height: 17px;
        width: 3px;
        border-radius: 4px;
        background: var(--accent);
    }

    .pf-group-count {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    .pf-module-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .pf-module {
        display: flex;
        align-items: center;
        gap: 11px;
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 12px;
        min-height: 68px;
        cursor: pointer;
        margin: 0;
        background: #fff;
        transition: .18s ease;
    }

    .pf-module:hover {
        border-color: #A7C0DE;
        background: #FAFCFF;
    }

    .pf-module.is-selected {
        border-color: #8EAFD4;
        background: #F1F6FC;
    }

    .pf-module.is-inactive {
        cursor: not-allowed;
        opacity: .78;
        background: #F5F7FA;
        border-style: dashed;
    }

    .pf-module.is-inactive:hover {
        border-color: var(--line);
        background: #F5F7FA;
    }

    .pf-module-check {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        accent-color: #24507F;
        cursor: pointer;
    }

    .pf-module-check:disabled { cursor: not-allowed; }

    .pf-module-icon {
        display: grid;
        place-items: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #EDF3FA;
        color: var(--blue);
        font-size: 13px;
    }

    .pf-module-copy { flex: 1; min-width: 0; }

    .pf-module-copy strong {
        display: block;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .pf-module-copy small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.4;
        font-weight: 500;
    }

    .pf-module-state {
        color: #8A9AAF;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .pf-module.is-selected .pf-module-state { color: #24507F; }

    .pf-error {
        margin: 15px 20px 0;
        padding: 11px 13px;
        color: #A52A2A;
        background: #FFF1F1;
        border: 1px solid #F4D6D6;
        border-radius: 8px;
        font-size: 11px;
    }

    .pf-sidebar {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .pf-sidebar-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 13px;
        padding: 18px;
    }

    .pf-sidebar-title {
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        margin-bottom: 13px;
    }

    .pf-plan-name {
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .pf-plan-code {
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .pf-plan-status {
        display: inline-block;
        padding: 5px 9px;
        background: {{ $plan->status === 'active' ? '#E8F6EF' : '#FFF3E4' }};
        color: {{ $plan->status === 'active' ? '#187348' : '#9A5A17' }};
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        margin-top: 12px;
    }

    .pf-sidebar-divider {
        height: 1px;
        background: #EDF1F6;
        margin: 15px 0;
    }

    .pf-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .pf-info-row:last-child { margin-bottom: 0; }

    .pf-info-row span {
        color: var(--muted);
        font-size: 10px;
    }

    .pf-info-row strong {
        font-size: 11px;
        font-weight: 800;
        text-align: right;
    }

    .pf-selection-progress {
        height: 7px;
        background: #EAF0F7;
        border-radius: 20px;
        overflow: hidden;
        margin: 12px 0 8px;
    }

    .pf-selection-progress span {
        display: block;
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, #24507F, #8DB2DA);
        border-radius: inherit;
        transition: width .2s ease;
    }

    .pf-selection-caption {
        display: flex;
        justify-content: space-between;
        color: var(--muted);
        font-size: 10px;
    }

    .pf-note {
        background: #F0F5FB;
        border: 1px solid #E1EAF5;
        border-radius: 10px;
        padding: 13px;
        color: #496581;
        font-size: 10px;
        line-height: 1.6;
    }

    .pf-note strong {
        display: block;
        color: var(--navy);
        font-size: 11px;
        margin-bottom: 5px;
    }

    .pf-note i { margin-right: 5px; }

    .pf-sticky-actions {
        position: sticky;
        bottom: 12px;
        z-index: 5;
        margin-top: 18px;
        background: rgba(255,255,255,.97);
        backdrop-filter: blur(10px);
        border: 1px solid #DCE5F0;
        border-radius: 12px;
        padding: 12px 17px;
        box-shadow: 0 7px 25px rgba(18,41,74,.09);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .pf-save-caption {
        color: var(--muted);
        font-size: 10px;
    }

    .pf-save-caption strong {
        color: var(--navy);
        display: block;
        font-size: 12px;
        margin-bottom: 3px;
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
        font-size: 11px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
    }

    .pf-cancel-btn {
        color: #526780 !important;
        background: #F2F5F9;
        border: 1px solid #E0E7F0;
    }

    .pf-save-btn {
        color: #fff;
        background: var(--navy);
        border: 1px solid var(--navy);
    }

    .pf-save-btn:hover {
        background: var(--blue);
        color: #fff;
    }

    @media(max-width: 1100px) {
        .pf-main-layout {
            grid-template-columns: minmax(0, 1fr) 250px;
        }
    }

    @media(max-width: 900px) {
        .pf-overview { grid-template-columns: repeat(2, 1fr); }
        .pf-main-layout { grid-template-columns: 1fr; }
        .pf-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .pf-hero-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .pf-hero h2 { font-size: 21px; }

        .pf-module-grid,
        .pf-sidebar { grid-template-columns: 1fr; }

        .pf-overview { gap: 9px; }
        .pf-metric { padding: 12px; }

        .pf-sticky-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .pf-action-buttons { width: 100%; }

        .pf-action-buttons > * { flex: 1; }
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

                    <span class="pf-plan-status">{{ $plan->status }}</span>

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
