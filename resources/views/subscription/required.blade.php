
@extends('layouts.admin')

@section('title', 'Choose Your Subscription Plan')
@section('page-title', 'Choose Your Subscription Plan')

@section('content')

@php
    use App\Models\PlatformSetting;
    use App\Models\CentralCompany;

    $moduleLabel = fn ($code) => ucwords(strtolower(str_replace('_', ' ', $code ?: 'Included Module')));
    $visibleItems = 7;
    $planList = $plans->values();

    $hasPricedPlans = $planList->contains(fn ($plan) =>
        (float) $plan->monthly_price > 0 ||
        (float) $plan->quarterly_price > 0 ||
        (float) $plan->yearly_price > 0
    );

    $codesOf = fn ($plan) => $plan->modules->pluck('module_code')->filter()->values();

    // Temporary Super Admin WhatsApp number.
    // Replace with the actual number when available.
    $superAdminWhatsApp = '91XXXXXXXXXX';

    // Current company details.
    $company = CentralCompany::find(session('central_company_id'));

    $companyName = $company->company_name
        ?? $company->name
        ?? 'Company';

    // Existing support WhatsApp settings.
    $supportSettings = PlatformSetting::whereIn('setting_key', [
        'support_whatsapp_number_1',
        'support_whatsapp_number_2',
    ])->pluck('setting_value', 'setting_key');

    $whatsappNumbers = [
        $supportSettings['support_whatsapp_number_1'] ?? null,
        $supportSettings['support_whatsapp_number_2'] ?? null,
    ];

    $whatsappNumbers = collect($whatsappNumbers)
        ->filter()
        ->map(fn ($number) => preg_replace('/\D+/', '', $number))
        ->filter()
        ->unique()
        ->values();
@endphp

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A;
        --navy-2:#17375C;
        --royal:#24507F;
        --blue:#3F73AD;
        --sky:#8DB2DA;
        --sky-md:#B9D0EA;
        --sky-lt:#DCE8F4;
        --mist:#EEF4FB;
        --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63;
        --ok-soft:#E1F3EA;
        --warn:#9A6A12;
        --warn-soft:#FFF1D6;
        --f-head:'Outfit',system-ui,sans-serif;
        --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2);
        font-family:var(--f-body);
    }

    .zap-ui *, .zap-ui *::before, .zap-ui *::after {
        box-sizing:border-box;
    }

    .zap-ui a { text-decoration:none; }
    .zap-ui [hidden] { display:none !important; }

    .zap-ui .pl-top {
        max-width:1160px;
        margin:0 auto 1.1rem;
    }

    .zap-ui .zap-back {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:9px 18px;
        border-radius:999px;
        background:#fff;
        color:var(--royal);
        font-size:12.5px;
        font-weight:700;
        box-shadow:0 10px 20px -14px rgba(18,41,74,.6);
        transition:.2s ease;
    }

    .zap-ui .zap-back:hover {
        background:var(--royal);
        color:#fff;
        transform:translateX(-2px);
    }

    .zap-ui .pl-panel {
        position:relative;
        max-width:1160px;
        margin:0 auto 1.2rem;
        padding:34px 30px 24px;
        border-radius:30px;
        background:#fff;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 24px 48px -30px rgba(18,41,74,.6);
    }

    .zap-ui .pl-close {
        position:absolute;
        top:20px;
        right:20px;
        width:40px;
        height:40px;
        display:grid;
        place-items:center;
        border:1px solid var(--line);
        border-radius:50%;
        background:#fff;
        color:var(--royal);
        font-size:.95rem;
    }

    .zap-ui .pl-close:hover {
        background:var(--royal);
        color:#fff;
    }

    .zap-ui .pl-head {
        text-align:center;
        margin-bottom:26px;
    }

    .zap-ui .pl-title {
        margin:0 0 6px;
        font-family:var(--f-head);
        font-size:clamp(1.55rem,2.6vw,2.1rem);
        font-weight:700;
        color:var(--navy);
    }

    .zap-ui .pl-sub {
        margin:0 auto;
        max-width:560px;
        font-size:14px;
        color:var(--muted);
    }

    .zap-ui .pl-access {
        display:inline-flex;
        align-items:center;
        gap:12px;
        margin:18px auto 0;
        padding:10px 18px 10px 12px;
        border-radius:18px;
        background:var(--warn-soft);
        text-align:left;
    }

    .zap-ui .pl-access-ico {
        width:34px;
        height:34px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:11px;
        background:#fff;
        color:var(--warn);
    }

    .zap-ui .pl-access small {
        display:block;
        font-size:10px;
        font-weight:700;
        letter-spacing:.14em;
        text-transform:uppercase;
        color:var(--warn);
    }

    .zap-ui .pl-access strong {
        display:block;
        font-size:13.5px;
        color:var(--navy);
    }

    .zap-ui .pl-access p {
        margin:1px 0 0;
        font-size:12px;
        color:#7A5A1E;
    }

    .zap-ui .pl-tabs {
        display:inline-flex;
        gap:4px;
        margin-top:20px;
        padding:5px;
        border-radius:999px;
        background:var(--mist);
        border:1px solid var(--line);
    }

    .zap-ui .pl-tab {
        padding:9px 22px;
        border:0;
        border-radius:999px;
        background:transparent;
        color:var(--royal);
        font:700 13px var(--f-body);
        cursor:pointer;
    }

    .zap-ui .pl-tab.active {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff;
        box-shadow:0 10px 18px -12px rgba(36,80,127,.9);
    }

    .zap-ui .pl-grid {
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(300px,390px));
        justify-content:center;
        gap:22px;
        align-items:stretch;
    }

    .zap-ui .pl-shell {
        display:flex;
        flex-direction:column;
        padding:6px;
        border-radius:26px;
        background:var(--mist);
        transition:.2s ease;
    }

    .zap-ui .pl-shell:hover {
        transform:translateY(-4px);
        box-shadow:0 24px 38px -26px rgba(18,41,74,.6);
    }

    .zap-ui .pl-shell.is-featured {
        background:linear-gradient(180deg,#CFE0F2 0%,#E4EEF8 100%);
        box-shadow:0 0 0 2px var(--blue);
    }

    .zap-ui .pl-strip {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        min-height:40px;
        padding:9px 16px 8px;
        font-size:12.5px;
        font-weight:700;
        color:var(--royal);
    }

    .zap-ui .pl-tag {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:3px 11px;
        border-radius:999px;
        background:var(--royal);
        color:#fff;
        font-size:10.5px;
        font-weight:700;
        text-transform:uppercase;
    }

    .zap-ui .pl-card {
        flex:1;
        display:flex;
        flex-direction:column;
        padding:24px 22px 22px;
        border-radius:22px;
        background:#fff;
        border:1px solid var(--line);
    }

    .zap-ui .pl-name {
        margin:0;
        font-family:var(--f-head);
        font-size:1.6rem;
        font-weight:600;
        color:var(--navy);
        text-transform:capitalize;
    }

    .zap-ui .pl-desc {
        margin:6px 0 0;
        min-height:40px;
        font-size:13px;
        line-height:1.55;
        color:var(--muted);
    }

    .zap-ui .pl-price {
        display:flex;
        align-items:center;
        gap:12px;
        margin:20px 0 6px;
        min-height:52px;
    }

    .zap-ui .pl-amount {
        font-family:var(--f-head);
        font-size:2.7rem;
        font-weight:600;
        color:var(--navy);
        line-height:1;
    }

    .zap-ui .pl-per {
        display:flex;
        flex-direction:column;
        gap:1px;
        font-size:12px;
        color:var(--muted);
    }

    .zap-ui .pl-per span:first-child {
        font-weight:600;
        color:var(--navy-2);
    }

    .zap-ui .pl-bill {
        margin:0;
        min-height:20px;
        font-size:12.5px;
        color:var(--muted);
    }

    .zap-ui .pl-divider {
        height:1px;
        margin:18px 0 16px;
        border:0;
        background:var(--line);
    }

    .zap-ui .pl-features { flex:1; }

    .zap-ui .pl-lead {
        margin:0 0 12px;
        font-size:13.5px;
        font-weight:600;
        color:var(--navy-2);
    }

    .zap-ui .pl-list {
        list-style:none;
        margin:0;
        padding:0;
    }

    .zap-ui .pl-feature {
        display:flex;
        align-items:flex-start;
        gap:11px;
        margin-bottom:11px;
        font-size:13.5px;
        line-height:1.45;
        color:var(--navy-2);
    }

    .zap-ui .pl-feature i {
        flex:none;
        width:20px;
        height:20px;
        margin-top:1px;
        display:grid;
        place-items:center;
        border-radius:50%;
        background:var(--ok-soft);
        color:var(--ok);
        font-size:9px;
    }

    .zap-ui .pl-feature.is-meta i {
        background:var(--sky-lt);
        color:var(--blue);
    }

    .zap-ui .pl-feature.is-extra { display:none; }
    .zap-ui .pl-shell.is-open .pl-feature.is-extra { display:flex; }

    .zap-ui .pl-more {
        margin:2px 0 0;
        padding:0;
        border:0;
        background:transparent;
        color:var(--royal);
        font:700 12.5px var(--f-body);
        cursor:pointer;
    }

    .zap-ui .pl-cta { margin-top:20px; }

    .zap-ui .pl-cycle-label {
        display:block;
        margin-bottom:7px;
        font-size:12px;
        font-weight:700;
        color:var(--navy-2);
    }

    .zap-ui .pl-cycle-select {
        width:100%;
        min-height:43px;
        margin-bottom:12px;
        padding:9px 12px;
        border:1px solid var(--line);
        border-radius:11px;
        background:#fff;
        color:var(--navy-2);
        font:600 13px var(--f-body);
    }

    .zap-ui .zap-btn {
        display:flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        width:100%;
        padding:12px 22px;
        border:0;
        border-radius:14px;
        font:700 13.5px var(--f-body);
        cursor:pointer;
        transition:.2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff;
        box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-soft {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-ui .zap-btn.is-soft:hover {
        background:var(--royal);
        color:#fff;
    }

    .zap-ui .pl-foot {
        margin:24px 0 0;
        text-align:center;
        font-size:12.5px;
        color:var(--muted);
    }

    .zap-ui .pl-foot i {
        margin-right:6px;
        color:var(--blue);
    }

    .zap-ui .pl-support {
        max-width:760px;
        margin:26px auto 0;
        padding:20px;
        border:1px solid var(--line);
        border-radius:20px;
        background:var(--mist);
        text-align:center;
    }

    .zap-ui .pl-support h5 {
        margin:0 0 5px;
        font-family:var(--f-head);
        color:var(--navy);
        font-weight:700;
    }

    .zap-ui .pl-support p {
        margin:0 0 14px;
        color:var(--muted);
        font-size:13px;
    }

    .zap-ui .pl-whatsapp-list {
        display:flex;
        flex-wrap:wrap;
        justify-content:center;
        gap:10px;
    }

    .zap-ui .pl-whatsapp {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:11px 18px;
        border-radius:12px;
        background:#E4F4EA;
        color:#176B3A;
        font-size:13px;
        font-weight:700;
    }

    .zap-ui .pl-whatsapp:hover {
        background:#176B3A;
        color:#fff;
    }

    .zap-ui .pl-empty {
        max-width:520px;
        margin:10px auto 6px;
        padding:40px 20px;
        text-align:center;
        color:var(--muted);
    }

    .zap-ui .pl-empty i {
        display:block;
        margin-bottom:12px;
        font-size:34px;
        color:var(--sky);
    }

    .zap-ui .pl-empty h5 {
        margin:0 0 6px;
        font-family:var(--f-head);
        color:var(--navy);
    }

    .zap-ui .pl-empty p {
        margin:0;
        font-size:13.5px;
    }

    @media (max-width:767.98px) {
        .zap-ui .pl-panel {
            padding:30px 16px 20px;
            border-radius:24px;
        }

        .zap-ui .pl-close {
            top:14px;
            right:14px;
        }

        .zap-ui .pl-head {
            padding:0 36px;
        }
    }

    @media (max-width:575.98px) {
        .zap-ui .pl-grid { grid-template-columns:1fr; }
        .zap-ui .pl-tab { padding:9px 14px; }
        .zap-ui .pl-amount { font-size:2.3rem; }
        .zap-ui .pl-access { display:flex; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui * { transition:none !important; }
    }
</style>

<div class="container-fluid zap-ui zap-plans">

    <div class="pl-top">
        <a href="{{ route('dashboard') }}" class="zap-back">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>
    </div>

    <section class="pl-panel">

        <a href="{{ route('dashboard') }}"
           class="pl-close"
           title="Back to Dashboard"
           aria-label="Back to Dashboard">
            <i class="fas fa-xmark"></i>
        </a>

        <header class="pl-head">

            <h2 class="pl-title">Select your plan</h2>

            <p class="pl-sub">
                Upgrade your subscription and unlock more business capabilities.
            </p>

            <div class="pl-access">
                <span class="pl-access-ico">
                    <i class="fas fa-lock"></i>
                </span>

                <div>
                    <small>Access required for</small>
                    <strong>{{ $moduleName }}</strong>

                    @if(!empty($reason))
                        <p>{{ $reason }}</p>
                    @endif
                </div>
            </div>

            @if($planList->isNotEmpty() && $hasPricedPlans)
                <div>
                    <div class="pl-tabs" role="tablist" aria-label="Billing cycle">
                        <button type="button" class="pl-tab active"
                                role="tab" aria-selected="true"
                                data-period="monthly">
                            Monthly
                        </button>

                        <button type="button" class="pl-tab"
                                role="tab" aria-selected="false"
                                data-period="quarterly">
                            Quarterly
                        </button>

                        <button type="button" class="pl-tab"
                                role="tab" aria-selected="false"
                                data-period="yearly">
                            Yearly
                        </button>
                    </div>
                </div>
            @endif

        </header>

        @if($planList->isNotEmpty())

            <div class="pl-grid">

                @foreach($planList as $plan)

                    @php
                        $previous = $loop->first ? null : $planList[$loop->index - 1];

                        $codes = $codesOf($plan);
                        $prevCodes = $previous ? $codesOf($previous) : collect();

                        $includesPrev = $previous
                            && $prevCodes->isNotEmpty()
                            && $prevCodes->diff($codes)->isEmpty();

                        $showCodes = $includesPrev
                            ? $codes->diff($prevCodes)->values()
                            : $codes;

                        $leadText = $includesPrev
                            ? 'Everything in ' . $previous->plan_name . ' and:'
                            : 'Included in this plan:';

                        $items = collect();

                        if (!is_null($plan->max_users)) {
                            $items->push([
                                'fa-users',
                                'Up to ' . $plan->max_users . ' users',
                                true
                            ]);
                        }

                        if (!is_null($plan->max_branches)) {
                            $items->push([
                                'fa-store',
                                'Up to ' . $plan->max_branches . ' branches',
                                true
                            ]);
                        }

                        foreach ($showCodes as $code) {
                            $items->push([
                                'fa-check',
                                $moduleLabel($code),
                                false
                            ]);
                        }

                        if ($plan->modules->isEmpty()) {
                            $items->push([
                                'fa-info',
                                'Contact Super Admin for module details.',
                                true
                            ]);
                        }

                        $extraCount = max(0, $items->count() - $visibleItems);
                        $monthlyPrice = (float) $plan->monthly_price;
                        $quarterlyPrice = (float) $plan->quarterly_price;
                        $yearlyPrice = (float) $plan->yearly_price;
                    @endphp

                    <article class="pl-shell {{ $loop->first ? 'is-featured' : '' }}">

                        <div class="pl-strip">
                            <span class="pl-strip-text">Billed monthly</span>

                            @if($loop->first)
                                <span class="pl-tag">
                                    <i class="fas fa-star"></i>
                                    Recommended
                                </span>
                            @endif
                        </div>

                        <div class="pl-card">

                            <h4 class="pl-name">{{ $plan->plan_name }}</h4>

                            <p class="pl-desc">
                                {{ $plan->description ?: 'Business subscription plan with access to included modules.' }}
                            </p>

                            <div class="pl-price">
                                <strong class="pl-amount"
                                        data-monthly="{{ $monthlyPrice }}"
                                        data-quarterly="{{ $quarterlyPrice }}"
                                        data-yearly="{{ $yearlyPrice }}">
                                    {{ $monthlyPrice > 0 ? '₹' . number_format($monthlyPrice, 2) : '—' }}
                                </strong>

                                <span class="pl-per" {{ $monthlyPrice > 0 ? '' : 'hidden' }}>
                                    <span class="pl-per-a">per month</span>
                                    <span class="pl-per-b">billed monthly</span>
                                </span>
                            </div>

                            <p class="pl-bill">
                                {{ $monthlyPrice > 0 ? 'Billed every month.' : 'Not available for this billing cycle.' }}
                            </p>

                            <hr class="pl-divider">

                            <div class="pl-features">

                                <p class="pl-lead">{{ $leadText }}</p>

                                <ul class="pl-list">
                                    @foreach($items as $item)
                                        <li class="pl-feature
                                            {{ $item[2] ? 'is-meta' : '' }}
                                            {{ $loop->iteration > $visibleItems ? 'is-extra' : '' }}">

                                            <i class="fas {{ $item[0] }}"></i>
                                            <span>{{ $item[1] }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                @if($extraCount > 0)
                                    <button type="button"
                                            class="pl-more"
                                            aria-expanded="false"
                                            data-more="Show {{ $extraCount }} more"
                                            data-less="Show less">
                                        Show {{ $extraCount }} more
                                    </button>
                                @endif

                            </div>

                            <div class="pl-cta">

                                <label class="pl-cycle-label"
                                       for="billing-cycle-{{ $plan->id }}">
                                    Select Billing Cycle
                                </label>

                                <select id="billing-cycle-{{ $plan->id }}"
                                        class="pl-cycle-select"
                                        required>

                                    <option value="monthly"
                                        {{ $monthlyPrice <= 0 ? 'disabled' : '' }}>
                                        Monthly
                                        {{ $monthlyPrice > 0 ? '(₹' . number_format($monthlyPrice, 2) . ')' : '(Not available)' }}
                                    </option>

                                    <option value="quarterly"
                                        {{ $quarterlyPrice <= 0 ? 'disabled' : '' }}>
                                        Quarterly
                                        {{ $quarterlyPrice > 0 ? '(₹' . number_format($quarterlyPrice, 2) . ')' : '(Not available)' }}
                                    </option>

                                    <option value="yearly"
                                        {{ $yearlyPrice <= 0 ? 'disabled' : '' }}>
                                        Yearly
                                        {{ $yearlyPrice > 0 ? '(₹' . number_format($yearlyPrice, 2) . ')' : '(Not available)' }}
                                    </option>

                                </select>

                                <button type="button"
                                        class="zap-btn {{ $loop->first ? 'is-primary' : 'is-soft' }} js-subscription-whatsapp"
                                        data-plan-id="{{ $plan->id }}"
                                        data-plan-name="{{ $plan->plan_name }}"
                                        data-company-name="{{ $companyName }}"
                                        data-monthly="{{ $monthlyPrice }}"
                                        data-quarterly="{{ $quarterlyPrice }}"
                                        data-yearly="{{ $yearlyPrice }}">

                                    <i class="fab fa-whatsapp"></i>
                                    Request {{ $plan->plan_name }}

                                </button>

                            </div>

                        </div>
                    </article>

                @endforeach

            </div>

            <p class="pl-foot">
                <i class="fas fa-circle-info"></i>
                Clicking Request opens WhatsApp with your subscription details for Super Admin.
            </p>

            @if($whatsappNumbers->isNotEmpty())

                <div class="pl-support">

                    <h5>Need help choosing a plan?</h5>

                    <p>
                        Contact our support team on WhatsApp.
                        A pre-filled message will open for you to review and send.
                    </p>

                    <div class="pl-whatsapp-list">

                        @foreach($whatsappNumbers as $index => $number)

                            @php
                                $message = 'Hello, I need assistance with my ZAPCODEX Footwear subscription. I need access to: ' . $moduleName . '. Please help me choose the right plan.';

                                $whatsappUrl = 'https://wa.me/' . $number
                                    . '?text=' . urlencode($message);
                            @endphp

                            <a href="{{ $whatsappUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="pl-whatsapp">

                                <i class="fab fa-whatsapp"></i>
                                WhatsApp Support {{ $index + 1 }}

                            </a>

                        @endforeach

                    </div>
                </div>

            @endif

        @else

            <div class="pl-empty">
                <i class="fas fa-box-open"></i>
                <h5>No Active Plans Available</h5>
                <p>Please contact your Super Admin for subscription assistance.</p>
            </div>

        @endif

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Temporary Super Admin WhatsApp number.
    // Update this value when the actual number is available.
    const superAdminWhatsApp = @json($superAdminWhatsApp);

    const tabs = Array.from(document.querySelectorAll('.pl-tab'));
    const cards = document.querySelectorAll('.pl-shell');

    const monthsInPeriod = {
        monthly: 1,
        quarterly: 3,
        yearly: 12
    };

    const billedLabel = {
        monthly: 'billed monthly',
        quarterly: 'billed quarterly',
        yearly: 'billed yearly'
    };

    const billedLine = {
        quarterly: 'billed every 3 months',
        yearly: 'billed once a year'
    };

    function money(value) {
        return '₹' + value.toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Open WhatsApp with the selected subscription request.
    document.querySelectorAll('.js-subscription-whatsapp').forEach(function (button) {

        button.addEventListener('click', function () {

            const planId = button.dataset.planId;
            const planName = button.dataset.planName;
            const companyName = button.dataset.companyName;

            const cycleSelect = document.getElementById(
                'billing-cycle-' + planId
            );

            const cycle = cycleSelect.value;

            const prices = {
                monthly: parseFloat(button.dataset.monthly) || 0,
                quarterly: parseFloat(button.dataset.quarterly) || 0,
                yearly: parseFloat(button.dataset.yearly) || 0
            };

            const amount = prices[cycle];

            if (!cycle || !amount || amount <= 0) {
                alert('Please select an available billing cycle.');
                return;
            }

            if (!superAdminWhatsApp || /X/.test(superAdminWhatsApp)) {
                alert(
                    'Super Admin WhatsApp number is not configured yet. ' +
                    'Please add the actual WhatsApp number before using this feature.'
                );
                return;
            }

            const billingCycle = cycle.charAt(0).toUpperCase() + cycle.slice(1);

            const message =
                'Hello Super Admin,\n\n' +
                'I would like to request a subscription upgrade for my company.\n\n' +
                'Company Name: ' + companyName + '\n' +
                'Subscription Plan: ' + planName + '\n' +
                'Billing Cycle: ' + billingCycle + '\n' +
                'Subscription Amount: ' + money(amount) + '\n\n' +
                'Please review my subscription upgrade request and guide me through the next steps.\n\n' +
                'Thank you.\n' +
                'ZAPCODEX Footwear';

            const whatsappUrl =
                'https://wa.me/' + superAdminWhatsApp +
                '?text=' + encodeURIComponent(message);

            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
        });

    });

    function updatePrices(period) {

        cards.forEach(function (card) {

            const amountEl = card.querySelector('.pl-amount[data-monthly]');

            if (!amountEl) {
                return;
            }

            const per = card.querySelector('.pl-per');
            const perB = card.querySelector('.pl-per-b');
            const bill = card.querySelector('.pl-bill');
            const strip = card.querySelector('.pl-strip-text');

            const total = parseFloat(amountEl.dataset[period]) || 0;
            const monthly = parseFloat(amountEl.dataset.monthly) || 0;

            if (total <= 0) {
                amountEl.textContent = '—';
                per.hidden = true;
                bill.textContent = 'Not available for this billing cycle.';
                strip.textContent = 'Not available';
                return;
            }

            const perMonth = total / monthsInPeriod[period];

            amountEl.textContent = money(perMonth);
            per.hidden = false;
            perB.textContent = billedLabel[period];

            if (period === 'monthly') {
                bill.textContent = 'Billed every month.';
                strip.textContent = 'Billed monthly';
                return;
            }

            bill.textContent = money(total) + ' ' + billedLine[period] + '.';

            const percent = monthly > 0
                ? Math.round((1 - perMonth / monthly) * 100)
                : 0;

            if (percent > 0) {
                strip.innerHTML =
                    '<i class="fas fa-tag"></i> Save ' +
                    percent + '% with ' + period + ' billing';
            } else {
                strip.textContent = 'Billed ' + period;
            }
        });

        tabs.forEach(function (tab) {

            const active = tab.dataset.period === period;

            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.tabIndex = active ? 0 : -1;
        });
    }

    tabs.forEach(function (tab, index) {

        tab.addEventListener('click', function () {
            updatePrices(tab.dataset.period);
        });

        tab.addEventListener('keydown', function (event) {

            if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
                return;
            }

            event.preventDefault();

            const step = event.key === 'ArrowRight' ? 1 : -1;

            const next = tabs[
                (index + step + tabs.length) % tabs.length
            ];

            next.focus();
            updatePrices(next.dataset.period);
        });
    });

    document.querySelectorAll('.pl-more').forEach(function (button) {

        button.addEventListener('click', function () {

            const shell = button.closest('.pl-shell');
            const open = shell.classList.toggle('is-open');

            button.setAttribute('aria-expanded', open ? 'true' : 'false');

            button.textContent = open
                ? button.dataset.less
                : button.dataset.more;
        });
    });

    if (tabs.length) {
        updatePrices('monthly');
    }

});
</script>

@endsection
