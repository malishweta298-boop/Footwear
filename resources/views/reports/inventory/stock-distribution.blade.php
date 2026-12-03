
@extends('layouts.admin')

@section('title', 'Stock Distribution')

@section('content')

@php
    $userBranchId = auth()->user()->branch_id ?? null;

    $activeTab = ($activeTab ?? 'size') === 'colour' ? 'colour' : 'size';

    $rows = $activeTab === 'size' ? $sizeRows : $colourRows;

    $reportLabel = $activeTab === 'size'
        ? 'Size-wise Stock'
        : 'Colour-wise Stock';

    $selectedBranch = $branches->firstWhere('id', $selectedBranchId ?? null);

    $selectedBranchName = $selectedBranch->branch_name
        ?? ($userBranchId ? 'Assigned Branch' : 'All Accessible Branches');

    $generatedAt = now()->format('d M Y, h:i A');
    $generatedDate = now()->format('d M Y');
    $generatedTime = now()->format('h:i A');

    $totalVariants = (int) ($totals->variant_count ?? 0);
    $physicalQuantity = (float) ($totals->physical_quantity ?? 0);
    $reservedQuantity = (float) ($totals->reserved_quantity ?? 0);
    $availableQuantity = (float) ($totals->available_quantity ?? 0);
    $totalGroups = $rows->count();
@endphp

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-report {
        --navy: #12294A;
        --navy2: #17375C;
        --blue: #3F73AD;
        --sky: #8DB2DA;
        --mist: #EEF4FB;
        --line: #DCE5EF;
        --muted: #71839A;
        --green: #247A57;
        --green-bg: #EAF5EF;

        font-family: 'DM Sans', sans-serif;
        color: var(--navy2);
    }

    .zap-report *,
    .zap-report *::before,
    .zap-report *::after {
        box-sizing: border-box;
    }

    /* =========================================
       SCREEN HEADER
    ========================================= */

    .zap-report .report-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        padding: 25px 28px;
        margin-bottom: 22px;
        border: 1px solid #DCE8F4;
        border-radius: 22px;
        background: linear-gradient(120deg, #EAF2FB, #C9DDF1);
    }

    .zap-report .hero-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .zap-report .hero-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        flex: 0 0 58px;
        background: #fff;
        border: 1px solid #DCE5EF;
        border-radius: 17px;
        color: var(--blue);
        font-size: 23px;
    }

    .zap-report .eyebrow {
        margin: 0 0 5px;
        color: var(--blue);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .zap-report .hero-title {
        margin: 0;
        color: var(--navy);
        font-family: 'Outfit', sans-serif;
        font-size: 27px;
        font-weight: 800;
    }

    .zap-report .hero-subtitle {
        margin: 4px 0 0;
        color: #536D8B;
        font-size: 12px;
    }

    .zap-report .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border: 0;
        border-radius: 30px;
        background: var(--navy2);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .zap-report .action-btn:hover {
        background: var(--blue);
        transform: translateY(-1px);
    }

    /* =========================================
       FILTER PANEL
    ========================================= */

    .zap-report .filter-panel,
    .zap-report .report-panel {
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid var(--line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(23, 55, 92, .04);
    }

    .zap-report .filter-form {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 13px;
    }

    .zap-report .filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 220px;
    }

    .zap-report .filter-group label {
        color: var(--navy2);
        font-size: 11px;
        font-weight: 800;
    }

    .zap-report .filter-group select {
        width: 100%;
        height: 42px;
        padding: 0 13px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: #fff;
        color: var(--navy2);
        font: 500 12px 'DM Sans', sans-serif;
        outline: none;
    }

    .zap-report .filter-group select:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(63, 115, 173, .12);
    }

    .zap-report .filter-btn {
        height: 42px;
        padding: 0 20px;
        border: 0;
        border-radius: 10px;
        background: var(--navy2);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .zap-report .filter-btn:hover {
        background: var(--blue);
    }

    .zap-report .reset-link {
        display: inline-flex;
        align-items: center;
        height: 42px;
        padding: 0 12px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .zap-report .reset-link:hover {
        color: var(--navy);
    }

    /* =========================================
       SCREEN STATISTICS
       These cards are screen-only.
    ========================================= */

    .zap-report .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .zap-report .stat-card {
        padding: 18px;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: #fff;
        transition: .2s ease;
    }

    .zap-report .stat-card:hover {
        border-color: #B9D0EA;
        transform: translateY(-2px);
    }

    .zap-report .stat-label {
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .zap-report .stat-value {
        margin-top: 8px;
        color: var(--navy);
        font: 800 25px 'Outfit', sans-serif;
    }

    .zap-report .stat-note {
        margin-top: 4px;
        color: var(--muted);
        font-size: 10px;
    }

    /* =========================================
       REPORT CONTENT
    ========================================= */

    .zap-report .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 17px;
    }

    .zap-report .section-heading h3 {
        margin: 0;
        color: var(--navy);
        font: 800 18px 'Outfit', sans-serif;
    }

    .zap-report .section-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .zap-report .tabs {
        display: flex;
        gap: 8px;
        width: max-content;
        max-width: 100%;
        padding: 5px;
        margin-bottom: 18px;
        border-radius: 13px;
        background: var(--mist);
    }

    .zap-report .tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 9px;
        color: #627891;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .zap-report .tab:hover {
        color: var(--navy);
        background: rgba(255, 255, 255, .65);
    }

    .zap-report .tab.active {
        background: #fff;
        color: var(--navy);
        box-shadow: 0 2px 8px rgba(23, 55, 92, .09);
    }

    .zap-report .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .zap-report .report-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }

    .zap-report .report-table thead th {
        padding: 13px 14px;
        background: #F1F5FA;
        color: #526B87;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .zap-report .report-table tbody td {
        padding: 14px;
        border-bottom: 1px solid #EDF1F6;
        color: var(--navy2);
        font-size: 12px;
    }

    .zap-report .report-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .zap-report .report-table tbody tr:hover {
        background: #F8FAFD;
    }

    .zap-report .name-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 800;
    }

    .zap-report .colour-dot {
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
        border: 1px solid #DCE5EF;
        border-radius: 50%;
    }

    .zap-report .quantity {
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .zap-report .available {
        color: var(--green);
    }

    .zap-report .count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 20px;
        background: var(--mist);
        color: var(--blue);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .zap-report .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: var(--muted);
    }

    .zap-report .empty-state i {
        display: block;
        margin-bottom: 12px;
        color: var(--sky);
        font-size: 30px;
    }

    .zap-report .empty-state strong {
        display: block;
        margin-bottom: 5px;
        color: var(--navy);
        font: 700 16px 'Outfit', sans-serif;
    }

    .zap-report .report-footer {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 16px;
        color: var(--muted);
        font-size: 10px;
    }

    /* =========================================
       PRINT-ONLY CONTENT
    ========================================= */

    .zap-report .print-only {
        display: none;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 900px) {
        .zap-report .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .zap-report .report-hero {
            padding: 20px;
        }

        .zap-report .hero-title {
            font-size: 22px;
        }

        .zap-report .stats-grid {
            gap: 9px;
        }

        .zap-report .stat-card {
            padding: 13px;
        }

        .zap-report .stat-value {
            font-size: 21px;
        }

        .zap-report .filter-group {
            min-width: 100%;
        }

        .zap-report .filter-btn {
            flex: 1;
        }

        .zap-report .tabs {
            width: 100%;
        }

        .zap-report .tab {
            flex: 1;
            padding: 10px 8px;
        }

        .zap-report .report-panel {
            padding: 14px;
        }
    }

    /* =========================================
       LOCKED PROFESSIONAL PRINT DESIGN
    ========================================= */

    @media print {

        @page {
            size: A4 landscape;
            margin: 12mm 11mm;
        }

        html,
        body {
            width: 100% !important;
            background: #fff !important;
            font-family: 'DM Sans', sans-serif !important;
        }

        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Hide application navigation and controls */
        .zap-report .no-print,
        .zap-report .filter-panel,
        .zap-report .tabs,
        .zap-report .action-btn,
        .zap-report .stats-grid {
            display: none !important;
        }

        /* Remove screen panel styling */
        .zap-report .report-panel {
            padding: 0 !important;
            margin: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: #fff !important;
        }

        /* Hide screen hero */
        .zap-report .report-hero {
            display: none !important;
        }

        /* Show print-only elements */
        .zap-report .print-only {
            display: block !important;
        }

        /* Professional company masthead */
        .zap-report .print-masthead {
            padding-bottom: 15px;
            margin-bottom: 17px;
            border-bottom: 3px solid #17375C;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .zap-report .print-brand-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid #DCE5EF;
        }

        .zap-report .print-brand {
            color: #12294A;
            font-family: 'Outfit', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .zap-report .print-brand-sub {
            margin-top: 3px;
            color: #71839A;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .zap-report .print-document-label {
            padding: 7px 12px;
            border: 1px solid #B9D0EA;
            border-radius: 4px;
            color: #24507F;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .zap-report .print-title-area {
            padding: 15px 0 11px;
        }

        .zap-report .print-eyebrow {
            margin: 0 0 5px;
            color: #3F73AD;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .zap-report .print-title {
            margin: 0;
            color: #12294A;
            font-family: 'Outfit', sans-serif;
            font-size: 25px;
            font-weight: 800;
        }

        .zap-report .print-description {
            margin: 5px 0 0;
            color: #627891;
            font-size: 10px;
        }

        /* Report information grid */
        .zap-report .print-info-grid {
            width: 100% !important;
            min-width: 0 !important;
            margin-top: 12px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .zap-report .print-info-grid td {
            width: 25%;
            padding: 9px 11px;
            border: 1px solid #DCE5EF;
            vertical-align: top;
        }

        .zap-report .print-info-label {
            display: block;
            margin-bottom: 5px;
            color: #71839A;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .zap-report .print-info-value {
            display: block;
            color: #17375C;
            font-size: 10px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* Summary grid - no statistic cards in print */
        .zap-report .print-summary-heading {
            margin: 17px 0 7px;
            color: #17375C;
            font-family: 'Outfit', sans-serif;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .zap-report .print-summary-grid {
            width: 100% !important;
            min-width: 0 !important;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .zap-report .print-summary-grid th {
            padding: 8px 10px;
            border: 1px solid #DCE5EF;
            background: #EEF4FB !important;
            color: #526B87;
            text-align: left;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .zap-report .print-summary-grid td {
            padding: 9px 10px;
            border: 1px solid #DCE5EF;
            color: #17375C;
            font-size: 11px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        /* Report section heading */
        .zap-report .section-heading {
            margin: 18px 0 9px;
            padding-bottom: 8px;
            border-bottom: 1px solid #DCE5EF;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .zap-report .section-heading h3 {
            color: #12294A !important;
            font-size: 15px !important;
        }

        .zap-report .section-heading p {
            color: #71839A !important;
            font-size: 9px !important;
        }

        .zap-report .count-badge {
            padding: 5px 9px !important;
            border: 1px solid #B9D0EA !important;
            border-radius: 3px !important;
            background: #EEF4FB !important;
            color: #24507F !important;
            font-size: 9px !important;
        }

        /* Main report table */
        .zap-report .table-wrap {
            overflow: visible !important;
        }

        .zap-report .report-table {
            width: 100% !important;
            min-width: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed;
        }

        .zap-report .report-table thead {
            display: table-header-group;
        }

        .zap-report .report-table thead th {
            padding: 10px 9px !important;
            border: 1px solid #B9CBE0 !important;
            background: #17375C !important;
            color: #fff !important;
            text-align: left;
            font-size: 8px !important;
            font-weight: 800 !important;
            letter-spacing: .5px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .zap-report .report-table tbody td {
            padding: 9px !important;
            border: 1px solid #DCE5EF !important;
            color: #17375C !important;
            font-size: 9px !important;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .zap-report .report-table tbody tr:nth-child(even) {
            background: #F5F8FC !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .zap-report .report-table tbody tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .zap-report .report-table tbody tr:last-child td {
            border-bottom: 1px solid #DCE5EF !important;
        }

        .zap-report .name-cell {
            gap: 7px;
            color: #12294A !important;
            font-size: 9px !important;
        }

        .zap-report .colour-dot {
            width: 14px !important;
            height: 14px !important;
            flex-basis: 14px !important;
            print-color-adjust: exact !important;
            -webkit-print-color-adjust: exact !important;
        }

        .zap-report .quantity {
            font-weight: 800 !important;
            font-variant-numeric: tabular-nums;
        }

        .zap-report .available {
            color: #247A57 !important;
        }

        .zap-report .report-table .count-badge {
            padding: 0 !important;
            border: 0 !important;
            background: transparent !important;
            color: #17375C !important;
        }

        /* Empty state */
        .zap-report .empty-state {
            padding: 25px 15px !important;
            border: 1px solid #DCE5EF;
            color: #71839A !important;
        }

        .zap-report .empty-state i {
            display: none !important;
        }

        .zap-report .empty-state strong {
            color: #17375C !important;
            font-size: 12px !important;
        }

        /* Footer */
        .zap-report .report-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 15px;
            padding-top: 9px;
            border-top: 1px solid #B9CBE0;
            color: #71839A !important;
            font-size: 8px !important;
        }

        .zap-report .print-confidential {
            margin-top: 5px;
            color: #8A98A9;
            text-align: center;
            font-size: 7px;
        }

        /* Keep important report blocks together */
        .zap-report .print-summary-grid,
        .zap-report .print-info-grid,
        .zap-report .section-heading {
            page-break-inside: avoid;
            break-inside: avoid;
        }
    }
</style>

<div class="zap-report">

    {{-- =========================================
         SCREEN HEADER
    ========================================= --}}

    <div class="report-hero">
        <div class="hero-left">

            <div class="hero-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <div>
                <p class="eyebrow">ZAPCODEX · INVENTORY REPORTS</p>

                <h1 class="hero-title">Stock Distribution</h1>

                <p class="hero-subtitle">
                    Understand your inventory distribution by size and colour.
                </p>
            </div>

        </div>

        <button type="button"
                class="action-btn no-print"
                onclick="window.print()">

            <i class="fas fa-print"></i>
            Print Professional Report

        </button>
    </div>

    {{-- =========================================
         BRANCH FILTER
    ========================================= --}}

    <div class="filter-panel no-print">

        <form method="GET"
              action="{{ route('reports.inventory.stock-distribution') }}"
              class="filter-form">

            <input type="hidden" name="view" value="{{ $activeTab }}">

            <div class="filter-group">

                <label for="branch_id">Select Branch</label>

                <select name="branch_id" id="branch_id">

                    @if(!$userBranchId)
                        <option value="">
                            All Accessible Branches
                        </option>
                    @endif

                    @foreach($branches as $branch)

                        <option value="{{ $branch->id }}"
                            {{ (string)($selectedBranchId ?? '') === (string)$branch->id ? 'selected' : '' }}>

                            {{ $branch->branch_name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <button type="submit" class="filter-btn">
                <i class="fas fa-filter"></i>
                Apply Filter
            </button>

            <a class="reset-link"
               href="{{ route('reports.inventory.stock-distribution', ['view' => $activeTab]) }}">

                Reset

            </a>

        </form>

    </div>

    {{-- =========================================
         SCREEN STATISTICS
         Hidden completely in print mode.
    ========================================= --}}

    <div class="stats-grid">

        <div class="stat-card">

            <div class="stat-label">Product Variants</div>

            <div class="stat-value">
                {{ number_format($totalVariants) }}
            </div>

            <div class="stat-note">
                Distinct variants in stock records
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-label">Physical Stock</div>

            <div class="stat-value">
                {{ number_format($physicalQuantity, 3) }}
            </div>

            <div class="stat-note">
                Total recorded quantity
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-label">Reserved Stock</div>

            <div class="stat-value">
                {{ number_format($reservedQuantity, 3) }}
            </div>

            <div class="stat-note">
                Quantity reserved
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-label">Available Stock</div>

            <div class="stat-value">
                {{ number_format($availableQuantity, 3) }}
            </div>

            <div class="stat-note">
                Physical less reserved
            </div>

        </div>

    </div>

    {{-- =========================================
         MAIN REPORT PANEL
    ========================================= --}}

    <div class="report-panel">

        {{-- =====================================
             PROFESSIONAL PRINT MASTHEAD
        ====================================== --}}

        <div class="print-only print-masthead">

            <div class="print-brand-row">

                <div>
                    <div class="print-brand">
                        ZAPCODEX
                    </div>

                    <div class="print-brand-sub">
                        Footwear Management System
                    </div>
                </div>

                <div class="print-document-label">
                    Official Inventory Report
                </div>

            </div>

            <div class="print-title-area">

                <p class="print-eyebrow">
                    Inventory Management · Stock Analysis
                </p>

                <h1 class="print-title">
                    Stock Distribution Report
                </h1>

                <p class="print-description">
                    Detailed inventory distribution grouped by product
                    {{ $activeTab === 'size' ? 'size' : 'colour' }}.
                </p>

            </div>

            {{-- REPORT INFORMATION GRID --}}

            <table class="print-info-grid">

                <tbody>

                    <tr>

                        <td>
                            <span class="print-info-label">
                                Report Name
                            </span>

                            <span class="print-info-value">
                                Stock Distribution
                            </span>
                        </td>

                        <td>
                            <span class="print-info-label">
                                Report Category
                            </span>

                            <span class="print-info-value">
                                Inventory Management
                            </span>
                        </td>

                        <td>
                            <span class="print-info-label">
                                Distribution Type
                            </span>

                            <span class="print-info-value">
                                {{ $reportLabel }}
                            </span>
                        </td>

                        <td>
                            <span class="print-info-label">
                                Selected Branch
                            </span>

                            <span class="print-info-value">
                                {{ $selectedBranchName }}
                            </span>
                        </td>

                    </tr>

                    <tr>

                        <td>
                            <span class="print-info-label">
                                Generated Date
                            </span>

                            <span class="print-info-value">
                                {{ $generatedDate }}
                            </span>
                        </td>

                        <td>
                            <span class="print-info-label">
                                Generated Time
                            </span>

                            <span class="print-info-value">
                                {{ $generatedTime }}
                            </span>
                        </td>

                        <td>
                            <span class="print-info-label">
                                Total Groups
                            </span>

                            <span class="print-info-value">
                                {{ number_format($totalGroups) }}
                            </span>
                        </td>

                        <td>
                            <span class="print-info-label">
                                Report Status
                            </span>

                            <span class="print-info-value">
                                {{ $rows->isEmpty() ? 'No Records Found' : 'Generated Successfully' }}
                            </span>
                        </td>

                    </tr>

                </tbody>

            </table>

            {{-- INVENTORY SUMMARY GRID --}}

            <h3 class="print-summary-heading">
                Inventory Summary
            </h3>

            <table class="print-summary-grid">

                <thead>
                    <tr>
                        <th>Product Variants</th>
                        <th>Physical Quantity</th>
                        <th>Reserved Quantity</th>
                        <th>Available Quantity</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>

                        <td>
                            {{ number_format($totalVariants) }}
                        </td>

                        <td>
                            {{ number_format($physicalQuantity, 3) }}
                        </td>

                        <td>
                            {{ number_format($reservedQuantity, 3) }}
                        </td>

                        <td>
                            {{ number_format($availableQuantity, 3) }}
                        </td>

                    </tr>
                </tbody>

            </table>

        </div>

        {{-- =====================================
             REPORT SECTION HEADING
        ====================================== --}}

        <div class="section-heading">

            <div>

                <h3>
                    {{ $reportLabel }}
                </h3>

                <p>
                    Stock quantities grouped by
                    {{ $activeTab === 'size' ? 'product size' : 'product colour' }}.
                </p>

            </div>

            <span class="count-badge">
                {{ number_format($totalGroups) }} Groups
            </span>

        </div>

        {{-- =====================================
             REPORT TABS
        ====================================== --}}

        <div class="tabs no-print">

            <a href="{{ route('reports.inventory.stock-distribution', [
                    'view' => 'size',
                    'branch_id' => $selectedBranchId
                ]) }}"
               class="tab {{ $activeTab === 'size' ? 'active' : '' }}">

                <i class="fas fa-ruler"></i>
                Size-wise Stock

            </a>

            <a href="{{ route('reports.inventory.stock-distribution', [
                    'view' => 'colour',
                    'branch_id' => $selectedBranchId
                ]) }}"
               class="tab {{ $activeTab === 'colour' ? 'active' : '' }}">

                <i class="fas fa-palette"></i>
                Colour-wise Stock

            </a>

        </div>

        {{-- =====================================
             DISTRIBUTION DATA TABLE
        ====================================== --}}

        <div class="table-wrap">

            @if($rows->isEmpty())

                <div class="empty-state">

                    <i class="fas fa-box-open"></i>

                    <strong>
                        No stock distribution found
                    </strong>

                    <span>
                        There are no stock records for this selection yet.
                    </span>

                </div>

            @else

                <table class="report-table">

                    <thead>

                        <tr>

                            <th style="width: 6%;">
                                #
                            </th>

                            <th style="width: 24%;">
                                {{ $activeTab === 'size' ? 'Size' : 'Colour' }}
                            </th>

                            <th style="width: 12%;">
                                Variants
                            </th>

                            <th style="width: 12%;">
                                Branches
                            </th>

                            <th style="width: 15%;">
                                Physical Quantity
                            </th>

                            <th style="width: 15%;">
                                Reserved Quantity
                            </th>

                            <th style="width: 16%;">
                                Available Quantity
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($rows as $index => $row)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>

                                    <div class="name-cell">

                                        @if($activeTab === 'colour')

                                            @php
                                                $hex = $row->hex_code ?? '';

                                                $validHex = is_string($hex)
                                                    && preg_match('/^#[0-9A-Fa-f]{6}$/', $hex);
                                            @endphp

                                            <span class="colour-dot"
                                                  style="background-color: {{ $validHex ? $hex : '#DCE8F4' }};">
                                            </span>

                                        @else

                                            <i class="fas fa-ruler-combined"
                                               style="color: #8DB2DA;">
                                            </i>

                                        @endif

                                        {{ $row->distribution_name }}

                                    </div>

                                </td>

                                <td>
                                    <span class="count-badge">
                                        {{ number_format($row->variant_count) }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($row->branch_count) }}
                                </td>

                                <td class="quantity">
                                    {{ number_format((float)$row->physical_quantity, 3) }}
                                </td>

                                <td class="quantity">
                                    {{ number_format((float)$row->reserved_quantity, 3) }}
                                </td>

                                <td class="quantity available">
                                    {{ number_format((float)$row->available_quantity, 3) }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @endif

        </div>

        {{-- =====================================
             REPORT FOOTER
        ====================================== --}}

        <div class="report-footer">

            <span>
                Report: {{ $reportLabel }}
            </span>

            <span>
                Generated: {{ $generatedAt }}
            </span>

            <span>
                ZAPCODEX Footwear Management System
            </span>

        </div>

        <div class="print-only print-confidential">
            System-generated inventory report · ZAPCODEX Footwear Management System
        </div>

    </div>

</div>

@endsection
