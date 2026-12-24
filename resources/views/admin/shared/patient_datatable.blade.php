{{-- 
    Shared Reusable Patient DataTable Component
    Used by:
    - /admin/patient/list (All Patients)
    - /admin/diabetes/report (Diabetes Report)
    - /admin/hypertensio/report (Hypertension Report)
    - /admin/obesity/report (Obesity Report)
    - /admin/Infection/report (Infection Report)
--}}

@php
    $pageTitle = $title ?? 'Clinical Records Database';
    $pageIcon = $icon ?? 'fa-table text-[#1f6e96]';
    $pageSubtitle = $subtitle ?? 'Live clinical tracking & patient management';
    $exportTypeKey = $exportType ?? 'all';
    $showAtRisk = isset($showAtRisk) ? (bool)$showAtRisk : ($exportTypeKey === 'all');

    // Insulin status per patient from all of their visits, the same rule as the analytics page
    $insulinStatuses = $records
        ->map(fn($item) => $item instanceof \App\Models\Patient ? $item : $item->patient)
        ->filter()
        ->unique('id')
        ->mapWithKeys(fn($p) => [$p->id => \App\Models\PatientClinicalRecord::insulinCourse($p->clinicalRecords)['status']]);
@endphp

<!-- DataTables CSS & JS Assets -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<style>
    .table-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        border: 1px solid #e9eff5;
    }

    .stat-card {
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }
    .stat-card:active {
        transform: translateY(0);
    }

    /* Subtle readable font sizing */
    #patientTable {
        font-size: 0.8125rem; /* ~13px */
    }

    #patientTable thead th {
        font-size: 0.8125rem;
        font-weight: 700;
        color: #124263;
        padding: 0.75rem 0.75rem;
        vertical-align: middle;
        white-space: nowrap;
    }

    #patientTable thead th.sorting,
    #patientTable thead th.sorting_asc,
    #patientTable thead th.sorting_desc {
        padding-right: 2rem !important;
    }

    #patientTable tbody td {
        font-size: 0.8125rem;
        padding: 0.65rem 0.75rem;
        vertical-align: middle;
        white-space: nowrap;
        cursor: pointer;
    }

    #patientTable tbody tr:hover td {
        background-color: #f4f9ff;
    }

    /* Child row / dropdown containing only Actions */
    table.dataTable > tbody > tr.child {
        background-color: #f8fcff !important;
    }

    table.dataTable > tbody > tr.child > td.child {
        padding: 0.85rem 1.5rem !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    table.dataTable > tbody > tr.child ul.dtr-details {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    table.dataTable > tbody > tr.child ul.dtr-details li {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0;
        border: none;
    }

    table.dataTable > tbody > tr.child span.dtr-title {
        font-weight: 700;
        color: #1f6e96;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    table.dataTable > tbody > tr.child span.dtr-data {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Custom Sleek Scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #d3dfea;
        border-radius: 12px;
        padding: 0.35rem 0.85rem;
        margin-left: 0.5rem;
        background: #fafdff;
        font-size: 0.8125rem;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #1f6e96;
        box-shadow: 0 0 0 3px rgba(31, 110, 150, 0.1);
        outline: none;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #d3dfea;
        border-radius: 12px;
        padding: 0.3rem 0.85rem;
        background: #fafdff;
        font-size: 0.8125rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.35rem 0.8rem;
        border-radius: 8px;
        border: 1px solid #d3dfea;
        margin: 0 2px;
        background: white;
        font-size: 0.8125rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #1f6e96 !important;
        color: white !important;
        border-color: #1f6e96 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #e6eff7 !important;
        border-color: #1f6e96 !important;
    }

    .badge-status {
        padding: 0.2rem 0.65rem;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-critical {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .badge-warning {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-normal {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 0.85rem;
    }

    .action-btn:hover {
        transform: translateY(-2px);
    }

    .btn-add {
        background: #1f6e96;
        color: white;
        border-radius: 12px;
        padding: 0.45rem 1.1rem;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
    }

    .btn-add:hover {
        background: #16547a;
        box-shadow: 0 4px 12px rgba(31, 110, 150, 0.3);
    }

    .tooltip-trigger {
        position: relative;
        cursor: pointer;
    }

    .value-critical {
        color: #dc2626;
        font-weight: 700;
    }

    .value-warning {
        color: #d97706;
        font-weight: 600;
    }

    .value-normal {
        color: #059669;
        font-weight: 600;
    }

    .status-dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        margin-left: 3px;
    }

    .status-dot.critical {
        background: #dc2626;
    }

    .status-dot.warning {
        background: #d97706;
    }

    .status-dot.normal {
        background: #059669;
    }
</style>

<div class="max-w-full mx-auto">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-[#0b2a3f] flex items-center gap-3">
                <i class="fas {{ $pageIcon }}"></i>
                {{ $pageTitle }}
            </h1>
            <p class="text-xs sm:text-sm text-[#5a7e9a] mt-1">
                <i class="far fa-clock mr-1"></i> {{ $pageSubtitle }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Export CSV Dropdown -->
            <div class="relative" x-data="{ exportDropdownOpen: false }" @click.outside="exportDropdownOpen = false">
                <button type="button"
                    @click="exportDropdownOpen = !exportDropdownOpen"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-3.5 py-2 rounded-xl transition shadow-md shadow-emerald-600/20 flex items-center gap-1.5 focus:outline-none"
                    title="Export options">
                    <i class="fas fa-file-excel"></i>
                    <span>Export CSV</span>
                    <i class="fas fa-chevron-down text-[10px] ml-0.5 transition-transform duration-200" :class="{ 'rotate-180': exportDropdownOpen }"></i>
                </button>

                <div x-show="exportDropdownOpen" x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                    class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50 overflow-hidden text-left">
                    
                    <!-- Option 1: Export All Data -->
                    <a href="{{ route('analytics.disease.export', ['type' => $exportTypeKey, 'scope' => 'all']) }}"
                        @click="exportDropdownOpen = false"
                        class="w-full flex items-center gap-2.5 px-3.5 py-2.5 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition text-left group">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <i class="fas fa-layer-group text-xs"></i>
                        </div>
                        <div>
                            <div class="font-bold text-slate-800 group-hover:text-emerald-800">Export All Data</div>
                            <div class="text-[10px] text-slate-400 font-normal">All visits & clinical records</div>
                        </div>
                    </a>

                    <div class="my-1 border-t border-slate-100"></div>

                    <!-- Option 2: Export with First Visit -->
                    <a href="{{ route('analytics.disease.export', ['type' => $exportTypeKey, 'scope' => 'first_visit']) }}"
                        @click="exportDropdownOpen = false"
                        class="w-full flex items-center gap-2.5 px-3.5 py-2.5 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition text-left group">
                        <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <i class="fas fa-user-clock text-xs"></i>
                        </div>
                        <div>
                            <div class="font-bold text-slate-800 group-hover:text-emerald-800">Export with First Visit</div>
                            <div class="text-[10px] text-slate-400 font-normal">Single first visit record per patient</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- New Record Button -->
            <a href="{{ route('patient.form') }}" class="btn-add text-xs py-2">
                <i class="fas fa-plus mr-1.5"></i>New Record
            </a>

            <!-- Refresh Button -->
            <button
                class="bg-white border border-[#d3dfea] rounded-xl px-3.5 py-2 text-xs text-[#1f5a7a] hover:bg-[#f0f7fe] transition flex items-center gap-1.5"
                onclick="refreshTable()">
                <i class="fas fa-sync-alt"></i>
                <span class="hidden sm:inline">Refresh</span>
            </button>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <!-- Stats Row (Clickable Cohort Filters) -->
        <div class="grid grid-cols-2 {{ $showAtRisk ? 'sm:grid-cols-3 lg:grid-cols-6' : 'sm:grid-cols-5' }} gap-3 mb-4 pb-4 border-b border-[#e9eff5]">
            <!-- Total Patients -->
            <div data-stat-card="all" onclick="filterByStat('all')"
                class="stat-card select-none rounded-xl p-3 text-center border transition-all duration-200 bg-[#f8fcff] border-slate-200 hover:border-slate-300 hover:shadow-sm"
                title="Click to show all patients">
                <span class="text-xs text-[#5a7e9a] uppercase font-semibold">Total Patients</span>
                <p class="text-xl font-bold text-[#0b2a3f]" id="totalRecords">{{ $records->count() }}</p>
                <div class="stat-card-indicator mt-1">
                    <span class="text-[10px] text-slate-400 font-medium">All records</span>
                </div>
            </div>

            <!-- Newly Detected -->
            <div data-stat-card="newly_detected" onclick="filterByStat('newly_detected')"
                class="stat-card select-none rounded-xl p-3 text-center border transition-all duration-200 bg-[#f8fcff] border-slate-200 hover:border-blue-300 hover:shadow-sm"
                title="Click to filter by Newly Detected patients">
                <span class="text-xs text-[#5a7e9a] uppercase font-semibold">Newly Detected</span>
                <p class="text-xl font-bold text-[#1f6e96]" id="newlyDetected">
                    {{ $records->filter(fn($p) => ($p->latestRecord?->newly_detected ?? $p->newly_detected) == 'Yes' || ($p->latestRecord?->newly_detected ?? $p->newly_detected) == 1)->count() }}
                </p>
                <div class="stat-card-indicator mt-1">
                    <span class="text-[10px] text-slate-400 font-medium">Click to filter</span>
                </div>
            </div>

            <!-- On Insulin -->
            <div data-stat-card="on_insulin" onclick="filterByStat('on_insulin')"
                class="stat-card select-none rounded-xl p-3 text-center border transition-all duration-200 bg-[#f8fcff] border-slate-200 hover:border-purple-300 hover:shadow-sm"
                title="Click to filter by patients On Insulin">
                <span class="text-xs text-[#5a7e9a] uppercase font-semibold">On Insulin</span>
                <p class="text-xl font-bold text-[#8b5cf6]" id="onInsulin">
                    {{ $insulinStatuses->filter(fn($status) => $status === 'On insulin')->count() }}
                </p>
                <div class="stat-card-indicator mt-1">
                    <span class="text-[10px] text-slate-400 font-medium">Click to filter</span>
                </div>
            </div>

            <!-- Insulin Stopped -->
            <div data-stat-card="insulin_stopped" onclick="filterByStat('insulin_stopped')"
                class="stat-card select-none rounded-xl p-3 text-center border transition-all duration-200 bg-[#f8fcff] border-slate-200 hover:border-teal-300 hover:shadow-sm"
                title="Click to filter by patients whose insulin was stopped">
                <span class="text-xs text-[#5a7e9a] uppercase font-semibold">Insulin Stopped</span>
                <p class="text-xl font-bold text-[#0d9488]" id="insulinStopped">
                    {{ $insulinStatuses->filter(fn($status) => $status === 'Stopped')->count() }}
                </p>
                <div class="stat-card-indicator mt-1">
                    <span class="text-[10px] text-slate-400 font-medium">Click to filter</span>
                </div>
            </div>

            <!-- Hypertension -->
            <div data-stat-card="hypertension" onclick="filterByStat('hypertension')"
                class="stat-card select-none rounded-xl p-3 text-center border transition-all duration-200 bg-[#f8fcff] border-slate-200 hover:border-red-300 hover:shadow-sm"
                title="Click to filter by Hypertension patients">
                <span class="text-xs text-[#5a7e9a] uppercase font-semibold">Hypertension</span>
                <p class="text-xl font-bold text-[#ef4444]" id="hypertension">
                    {{ $records->filter(fn($p) => ($p->latestRecord?->htn ?? $p->htn) == 'Yes' || ($p->latestRecord?->hypertension ?? $p->hypertension) == 'Hypertension' || floatval($p->latestRecord?->sbp ?? $p->sbp) >= 140 || floatval($p->latestRecord?->dbp ?? $p->dbp) >= 90)->count() }}
                </p>
                <div class="stat-card-indicator mt-1">
                    <span class="text-[10px] text-slate-400 font-medium">Click to filter</span>
                </div>
            </div>

            <!-- At Risk -->
            @if ($showAtRisk)
                <div data-stat-card="at_risk" onclick="filterByStat('at_risk')"
                    class="stat-card select-none rounded-xl p-3 text-center border transition-all duration-200 bg-[#f8fcff] border-slate-200 hover:border-amber-300 hover:shadow-sm"
                    title="Click to filter by At Risk patients">
                    <span class="text-xs text-[#5a7e9a] uppercase font-semibold">At Risk</span>
                    <p class="text-xl font-bold text-[#f59e0b]" id="atRisk">
                        {{ $records->filter(fn($p) => floatval($p->latestRecord?->bmi ?? $p->bmi) > 25 || floatval($p->latestRecord?->hba1c ?? $p->hba1c) > 6.5 || floatval($p->latestRecord?->sbp ?? $p->sbp) > 140 || floatval($p->latestRecord?->dbp ?? $p->dbp) > 90)->count() }}
                    </p>
                    <div class="stat-card-indicator mt-1">
                        <span class="text-[10px] text-slate-400 font-medium">Click to filter</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Active Filter Alert / Clear Filter Bar -->
        <div id="statFilterNotice" class="hidden mb-4 p-2.5 px-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 flex items-center justify-between transition-all">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                <span>Active Cohort Filter: <strong id="statFilterLabel" class="font-bold text-slate-900">Newly Detected</strong></span>
                <span class="text-slate-400">|</span>
                <span class="text-slate-500">Only showing matching patients in the table below</span>
            </div>
            <button type="button" onclick="filterByStat('all')" class="inline-flex items-center gap-1 font-semibold text-slate-700 hover:text-red-700 bg-white border border-slate-200 hover:border-red-200 px-3 py-1 rounded-lg shadow-xs transition">
                <i class="fas fa-times text-[10px]"></i> Clear Filter (Show All)
            </button>
        </div>

        <!-- DataTable (table wrapped by DataTables dom so controls stay fixed) -->
        <table id="patientTable" class="display responsive nowrap w-full min-w-[2150px]" style="width:100%">
            <thead class="bg-[#f4f9ff] text-[#124263]">
                <tr>
                    <th class="w-10 all">Sr no</th>
                    <th class="all">First Visit</th>
                    <th class="all">Patient Name</th>
                    <th class="all">Reg No.</th>
                    <th class="all">Duration DM</th>
                    <th class="all">BMI</th>
                    <th class="all">BP</th>
                    <th class="all">HbA1c</th>
                    <th class="all">Cholesterol</th>
                    <th class="all">LDL</th>
                    <th class="all">Creatinine</th>
                    <th class="all">ACR</th>
                    <th class="all">USG</th>
                    <th class="all">FIB Score</th>
                    <th class="all">Median Stiffness</th>
                    <th class="all">Age/Gender</th>
                    <th class="all">Mobile</th>
                    <th class="all">Diabetes</th>
                    <th class="all">Insulin</th>
                    <th class="all">Status</th>
                    <th class="all">Last Visit</th>
                    <th class="none">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $item)
                    @php
                        if ($item instanceof \App\Models\Patient) {
                            $patient = $item;
                            $clinical = $item->latestRecord;
                        } else {
                            $patient = $item->patient ?? new \App\Models\Patient();
                            $clinical = $item;
                        }

                        $bmi = floatval($clinical->bmi ?? 0);
                        $hba1c = floatval($clinical->hba1c ?? 0);
                        $sbp = floatval($clinical->sbp ?? 0);
                        $dbp = floatval($clinical->dbp ?? 0);
                        $temp = floatval($clinical->temprature ?? $clinical->temperature ?? 98.6);

                        // BMI Status
                        $bmiStatus = 'normal';
                        $bmiLabel = 'Normal';
                        if ($bmi > 25) {
                            $bmiStatus = 'critical';
                            $bmiLabel = 'Obese (>25)';
                        } elseif ($bmi >= 23 && $bmi <= 25) {
                            $bmiStatus = 'warning';
                            $bmiLabel = 'Overweight';
                        }

                        // HbA1c Status
                        $hba1cStatus = 'normal';
                        $hba1cLabel = 'Normal';
                        if ($hba1c >= 6.5) {
                            $hba1cStatus = 'critical';
                            $hba1cLabel = 'Diabetes (>6.5%)';
                        } elseif ($hba1c >= 5.7 && $hba1c < 6.5) {
                            $hba1cStatus = 'warning';
                            $hba1cLabel = 'Pre-Diabetes';
                        }

                        // BP Status
                        $bpStatus = 'normal';
                        $bpLabel = 'Normal';
                        if ($sbp > 140 || $dbp > 90) {
                            $bpStatus = 'critical';
                            $bpLabel = 'Hypertension';
                        } elseif ($sbp > 130 || $dbp > 90) {
                            $bpStatus = 'warning';
                            $bpLabel = 'Pre-Hypertension';
                        }

                        // Overall Status
                        $overallStatus = 'normal';
                        $statusLabel = 'Normal';
                        if (
                            $bmiStatus === 'critical' ||
                            $hba1cStatus === 'critical' ||
                            $bpStatus === 'critical'
                        ) {
                            $overallStatus = 'critical';
                            $statusLabel = 'Critical';
                        } elseif (
                            $bmiStatus === 'warning' ||
                            $hba1cStatus === 'warning' ||
                            $bpStatus === 'warning'
                        ) {
                            $overallStatus = 'warning';
                            $statusLabel = 'At Risk';
                        }

                        $statusBadgeClass =
                            $overallStatus === 'critical'
                                ? 'badge-critical'
                                : ($overallStatus === 'warning'
                                    ? 'badge-warning'
                                    : 'badge-normal');

                        $abnormalCount = 0;
                        if ($bmi > 25) {
                            $abnormalCount++;
                        }
                        if ($hba1c >= 5.7) {
                            $abnormalCount++;
                        }
                        if ($sbp > 130 || $dbp > 90) {
                            $abnormalCount++;
                        }
                        if ($temp > 99.4) {
                            $abnormalCount++;
                        }

                        // First visit on the basis of record_date
                        $firstRecord = $patient->firstRecord
                            ?? ($patient->clinicalRecords && $patient->clinicalRecords->isNotEmpty()
                                ? ($patient->clinicalRecords->filter(fn($r) => !empty($r->record_date))->sortBy('record_date')->first()
                                  ?? $patient->clinicalRecords->sortBy('created_at')->first())
                                : null);

                        $firstVisitDate = $firstRecord?->record_date
                            ? \Carbon\Carbon::parse($firstRecord->record_date)->format('d/m/Y')
                            : ($firstRecord?->created_at
                                ? $firstRecord->created_at->format('d/m/Y')
                                : ($patient->record_date
                                    ? \Carbon\Carbon::parse($patient->record_date)->format('d/m/Y')
                                    : '-'));

                        $firstVisitSortKey = $firstRecord?->record_date
                            ? \Carbon\Carbon::parse($firstRecord->record_date)->format('Y-m-d')
                            : ($firstRecord?->created_at
                                ? $firstRecord->created_at->format('Y-m-d')
                                : ($patient->record_date
                                    ? \Carbon\Carbon::parse($patient->record_date)->format('Y-m-d')
                                    : '0000-00-00'));

                        // Cohort classification flags matching the stats cards
                        $isNewlyDetected = (
                            ($clinical?->newly_detected ?? $patient->newly_detected) == 'Yes' || 
                            ($clinical?->newly_detected ?? $patient->newly_detected) == 1
                        );

                        $insulinStatus = $insulinStatuses[$patient->id] ?? null;
                        $isOnInsulin = $insulinStatus === 'On insulin';
                        $isInsulinStopped = $insulinStatus === 'Stopped';

                        $htnVal = $clinical?->htn ?? $patient->htn;
                        $hypertensionVal = $clinical?->hypertension ?? $patient->hypertension;
                        $sbpVal = floatval($clinical?->sbp ?? $patient->sbp ?? 0);
                        $dbpVal = floatval($clinical?->dbp ?? $patient->dbp ?? 0);
                        $isHypertension = (
                            $htnVal == 'Yes' || 
                            $hypertensionVal == 'Hypertension' || 
                            $sbpVal >= 140 || 
                            $dbpVal >= 90
                        );

                        $bmiVal = floatval($clinical?->bmi ?? $patient->bmi ?? 0);
                        $hba1cVal = floatval($clinical?->hba1c ?? $patient->hba1c ?? 0);
                        $isAtRisk = (
                            $bmiVal > 25 || 
                            $hba1cVal > 6.5 || 
                            $sbpVal > 140 || 
                            $dbpVal > 90
                        );
                    @endphp
                    <tr class="patient-row {{ $isNewlyDetected ? 'is-newly-detected' : '' }} {{ $isOnInsulin ? 'is-on-insulin' : '' }} {{ $isInsulinStopped ? 'is-insulin-stopped' : '' }} {{ $isHypertension ? 'is-hypertension' : '' }} {{ $isAtRisk ? 'is-at-risk' : '' }}"
                        data-is-newly-detected="{{ $isNewlyDetected ? '1' : '0' }}"
                        data-is-on-insulin="{{ $isOnInsulin ? '1' : '0' }}"
                        data-is-hypertension="{{ $isHypertension ? '1' : '0' }}"
                        data-is-at-risk="{{ $isAtRisk ? '1' : '0' }}">
                        <td class="dtr-control">{{ $loop->iteration }}</td>
                        <td data-order="{{ $firstVisitSortKey }}">
                            <span class="font-medium text-slate-700 whitespace-nowrap">{{ $firstVisitDate }}</span>
                        </td>
                        <td>
                            <a href="{{ route('patient.show', $patient->id) }}" class="font-bold text-[#1f6e96] hover:underline">
                                {{ $patient->patient_name ?? 'N/A' }}
                            </a>
                        </td>
                        <td>
                            <span class="font-semibold text-slate-700">{{ $patient->registration_no ?: '-' }}</span>
                            @if(!empty($patient->follow_up_reg_no))
                                <div class="text-[11px] font-mono text-purple-600">
                                    <span class="text-slate-400">F/U:</span> {{ $patient->follow_up_reg_no }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if(!empty($clinical?->duration_of_diabetes))
                                <span class="font-medium text-slate-700">{{ is_numeric($clinical->duration_of_diabetes) ? $clinical->duration_of_diabetes . ' yrs' : $clinical->duration_of_diabetes }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $bmiColor = 'value-normal';
                                if ($bmi > 25) {
                                    $bmiColor = 'value-critical';
                                } elseif ($bmi >= 23) {
                                    $bmiColor = 'value-warning';
                                }
                            @endphp
                            <span class="tooltip-trigger {{ $bmiColor }}" title="BMI: {{ $bmiLabel }}">
                                {{ $clinical?->bmi ?? '-' }}
                                @if ($bmi > 25)
                                    <span class="status-dot critical"></span>
                                @elseif($bmi >= 23)
                                    <span class="status-dot warning"></span>
                                @else
                                    <span class="status-dot normal"></span>
                                @endif
                            </span>
                        </td>
                        <td>
                            @php
                                $bpColor = 'value-normal';
                                if ($sbp > 140 || $dbp > 90) {
                                    $bpColor = 'value-critical';
                                } elseif ($sbp > 130 || $dbp > 90) {
                                    $bpColor = 'value-warning';
                                }
                            @endphp
                            <span class="tooltip-trigger {{ $bpColor }}" title="BP: {{ $bpLabel }}">
                                {{ $clinical && ($clinical->sbp || $clinical->dbp) ? $clinical->sbp . '/' . $clinical->dbp : '-' }}
                                @if ($sbp > 140 || $dbp > 90)
                                    <span class="status-dot critical"></span>
                                @elseif($sbp > 130 || $dbp > 90)
                                    <span class="status-dot warning"></span>
                                @else
                                    <span class="status-dot normal"></span>
                                @endif
                            </span>
                        </td>
                        <td>
                            @php
                                $hba1cColor = 'value-normal';
                                if ($hba1c >= 6.5) {
                                    $hba1cColor = 'value-critical';
                                } elseif ($hba1c >= 5.7) {
                                    $hba1cColor = 'value-warning';
                                }
                            @endphp
                            <span class="tooltip-trigger {{ $hba1cColor }}" title="HbA1c: {{ $hba1cLabel }}">
                                {{ $clinical?->hba1c ? $clinical->hba1c . '%' : '-' }}
                                @if ($hba1c >= 6.5)
                                    <span class="status-dot critical"></span>
                                @elseif($hba1c >= 5.7)
                                    <span class="status-dot warning"></span>
                                @else
                                    <span class="status-dot normal"></span>
                                @endif
                            </span>
                        </td>
                        <td>
                            <span class="font-medium text-slate-700">{{ $clinical?->chol ? (is_numeric($clinical->chol) ? rtrim(rtrim($clinical->chol, '0'), '.') : $clinical->chol) : '-' }}</span>
                        </td>
                        <td>
                            <span class="font-medium text-slate-700">{{ $clinical?->ldl ? (is_numeric($clinical->ldl) ? rtrim(rtrim($clinical->ldl, '0'), '.') : $clinical->ldl) : '-' }}</span>
                        </td>
                        <td>
                            <span class="font-medium text-slate-700">{{ $clinical?->creatinine ? (is_numeric($clinical->creatinine) ? rtrim(rtrim($clinical->creatinine, '0'), '.') : $clinical->creatinine) : '-' }}</span>
                        </td>
                        <td>
                            <span class="font-medium text-slate-700">{{ $clinical?->acr ? (is_numeric($clinical->acr) ? rtrim(rtrim($clinical->acr, '0'), '.') : $clinical->acr) : '-' }}</span>
                        </td>
                        <td>
                            <span class="font-medium text-slate-700">{{ $clinical?->usg ?: '-' }}</span>
                        </td>
                        <td>
                            <span class="font-medium text-slate-700">{{ $clinical?->fib_score ? (is_numeric($clinical->fib_score) ? rtrim(rtrim($clinical->fib_score, '0'), '.') : $clinical->fib_score) : '-' }}</span>
                        </td>
                        <td>
                            <span class="font-medium text-slate-700">{{ $clinical?->median_stiffness ? (is_numeric($clinical->median_stiffness) ? rtrim(rtrim($clinical->median_stiffness, '0'), '.') : $clinical->median_stiffness) : '-' }}</span>
                        </td>
                        <td>{{ $patient->age ? $patient->age . ' yrs' : '-' }} / {{ $patient->gender ?? '-' }}</td>
                        <td>
                            <div>{{ $patient->mobile_no ?? '-' }}</div>
                            @if(!empty($patient->mail))
                                <div class="text-[11px] text-slate-400 truncate max-w-[140px]" title="{{ $patient->mail }}">{{ $patient->mail }}</div>
                            @endif
                        </td>
                        <td>
                            @if ($clinical?->newly_detected == 'Yes' || $clinical?->newly_detected == 1)
                                <span class="badge-status bg-blue-100 text-blue-700"><i class="fas fa-bolt mr-1"></i>New</span>
                            @elseif($clinical?->duration_of_diabetes)
                                <span class="badge-status bg-gray-100 text-gray-600">{{ $clinical->duration_of_diabetes }} yrs</span>
                            @else
                                <span class="badge-status bg-gray-50 text-gray-400">Normal</span>
                            @endif
                        </td>
                        <td>
                            @if ($isOnInsulin)
                                <span class="badge-status bg-purple-100 text-purple-700"><i class="fas fa-syringe mr-1"></i>Active</span>
                            @elseif($isInsulinStopped)
                                <span class="badge-status bg-gray-100 text-gray-600">Stopped</span>
                            @else
                                <span class="badge-status bg-gray-50 text-gray-400">Not on</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-status {{ $statusBadgeClass }}">
                                @if ($overallStatus === 'critical')
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                @elseif($overallStatus === 'warning')
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                @else
                                    <i class="fas fa-check-circle mr-1"></i>
                                @endif
                                {{ $statusLabel }}
                                @if ($abnormalCount > 0)
                                    <span class="ml-1 px-1.5 py-0.5 bg-white/30 rounded-full text-xs">{{ $abnormalCount }}</span>
                                @endif
                            </span>
                            @if ($temp > 99.4)
                                <span class="badge-status badge-critical ml-1"><i class="fas fa-thermometer-half mr-1"></i>Fever</span>
                            @endif
                        </td>
                        <td>
                            <span class="font-medium text-slate-600">{{ $clinical?->record_date ? \Carbon\Carbon::parse($clinical->record_date)->format('d/m/Y') : ($clinical?->created_at ? $clinical->created_at->format('d/m/Y') : ($patient->record_date ? \Carbon\Carbon::parse($patient->record_date)->format('d/m/Y') : '-')) }}</span>
                        </td>
                        <td class="none">
                            <div class="flex items-center gap-2 py-1">
                                <a href="{{ route('patient.show', $patient->id) }}"
                                    class="action-btn bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center" title="View Patient Details">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('addnewReport', $patient->id) }}"
                                    class="action-btn bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center" title="Add Follow-up Visit">
                                    <i class="fas fa-plus"></i>
                                </a>
                                <a href="{{ route('patient.edit', $patient->id) }}"
                                    class="action-btn bg-yellow-50 text-yellow-600 hover:bg-yellow-100 flex items-center justify-center"
                                    title="Edit Patient">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('patient.delete', $patient->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this patient and all clinical records?')"
                                        class="action-btn bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center" title="Delete Patient">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- DataTable Initialization & Scripts -->
<script>
    let patientDataTable;
    let currentStatFilter = 'all';

    // Register DataTables custom search filter for Cohort Cards
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        if (settings.nTable.id !== 'patientTable') {
            return true;
        }
        if (!currentStatFilter || currentStatFilter === 'all') {
            return true;
        }
        const rowNode = settings.aoData[dataIndex]?.nTr;
        if (!rowNode) return true;
        const $tr = $(rowNode);

        if (currentStatFilter === 'newly_detected') {
            return $tr.hasClass('is-newly-detected');
        }
        if (currentStatFilter === 'on_insulin') {
            return $tr.hasClass('is-on-insulin');
        }
        if (currentStatFilter === 'insulin_stopped') {
            return $tr.hasClass('is-insulin-stopped');
        }
        if (currentStatFilter === 'hypertension') {
            return $tr.hasClass('is-hypertension');
        }
        if (currentStatFilter === 'at_risk') {
            return $tr.hasClass('is-at-risk');
        }
        return true;
    });

    function filterByStat(statKey) {
        if (currentStatFilter === statKey) {
            // Clicking the active filter again toggles it off -> resets to all
            currentStatFilter = 'all';
        } else {
            currentStatFilter = statKey;
        }

        updateStatCardUI(currentStatFilter);
        if (patientDataTable) {
            patientDataTable.draw();
        }
    }

    function updateStatCardUI(statKey) {
        // Reset all cards to neutral state
        $('.stat-card').each(function() {
            $(this).removeClass(
                'ring-2 ring-offset-1 ring-[#0b2a3f] ring-[#1f6e96] ring-[#8b5cf6] ring-[#0d9488] ring-[#ef4444] ring-[#f59e0b] ' +
                'bg-slate-100 bg-blue-50/80 bg-purple-50/80 bg-teal-50/80 bg-red-50/80 bg-amber-50/80 ' +
                'border-blue-300 border-purple-300 border-teal-300 border-red-300 border-amber-300 border-slate-300 shadow-sm'
            ).addClass('bg-[#f8fcff] border-slate-200');

            const key = $(this).attr('data-stat-card');
            const $ind = $(this).find('.stat-card-indicator');
            if (key === 'all') {
                $ind.html('<span class="text-[10px] text-slate-400 font-medium">All records</span>');
            } else {
                $ind.html('<span class="text-[10px] text-slate-400 font-medium">Click to filter</span>');
            }
        });

        const $notice = $('#statFilterNotice');
        const $label = $('#statFilterLabel');

        if (statKey === 'all') {
            $notice.addClass('hidden');
            return;
        }

        const $activeCard = $(`[data-stat-card="${statKey}"]`);
        let ringClass = '';
        let bgClass = '';
        let borderClass = '';
        let badgeColor = '';
        let labelText = '';

        if (statKey === 'newly_detected') {
            ringClass = 'ring-[#1f6e96]';
            bgClass = 'bg-blue-50/80';
            borderClass = 'border-blue-300';
            badgeColor = 'bg-blue-100 text-blue-700';
            labelText = 'Newly Detected';
        } else if (statKey === 'on_insulin') {
            ringClass = 'ring-[#8b5cf6]';
            bgClass = 'bg-purple-50/80';
            borderClass = 'border-purple-300';
            badgeColor = 'bg-purple-100 text-purple-700';
            labelText = 'On Insulin';
        } else if (statKey === 'insulin_stopped') {
            ringClass = 'ring-[#0d9488]';
            bgClass = 'bg-teal-50/80';
            borderClass = 'border-teal-300';
            badgeColor = 'bg-teal-100 text-teal-700';
            labelText = 'Insulin Stopped';
        } else if (statKey === 'hypertension') {
            ringClass = 'ring-[#ef4444]';
            bgClass = 'bg-red-50/80';
            borderClass = 'border-red-300';
            badgeColor = 'bg-red-100 text-red-700';
            labelText = 'Hypertension';
        } else if (statKey === 'at_risk') {
            ringClass = 'ring-[#f59e0b]';
            bgClass = 'bg-amber-50/80';
            borderClass = 'border-amber-300';
            badgeColor = 'bg-amber-100 text-amber-700';
            labelText = 'At Risk';
        }

        $activeCard.removeClass('bg-[#f8fcff] border-slate-200')
            .addClass(`ring-2 ring-offset-1 ${ringClass} ${bgClass} ${borderClass} shadow-sm`);
        $activeCard.find('.stat-card-indicator')
            .html(`<span class="inline-flex items-center gap-1 text-[10px] font-bold ${badgeColor} px-2 py-0.5 rounded-full"><i class="fas fa-check text-[8px]"></i> Active</span>`);

        const countText = $activeCard.find('p').text().trim();
        $label.text(`${labelText} (${countText} patients)`);
        $notice.removeClass('hidden');
    }

    $(document).ready(function() {
        patientDataTable = $('#patientTable').DataTable({
            responsive: {
                details: {
                    type: 'inline',
                    target: 0
                }
            },
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [
                [5, 10, 25, 50, -1],
                [5, 10, 25, 50, "All"]
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search patient records...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ patients",
                infoEmpty: "No patient records found",
                infoFiltered: "(filtered from _MAX_ total)",
                paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>',
                    next: '<i class="fas fa-chevron-right"></i>',
                    previous: '<i class="fas fa-chevron-left"></i>'
                }
            },
            dom: '<"flex flex-col sm:flex-row items-center justify-between gap-4 mb-4"lf><"overflow-x-auto custom-scrollbar w-full pb-2"t><"flex flex-col sm:flex-row items-center justify-between gap-4 mt-4"ip>',
            columnDefs: [
                {
                    targets: [0],
                    className: 'dtr-control',
                    orderable: false,
                    searchable: false
                },
                {
                    targets: [-1],
                    orderable: false
                }
            ]
        });

        // Allow clicking anywhere on the row to toggle expansion, while keeping buttons/links working
        $('#patientTable tbody').on('click', 'tr td:not(.dtr-control)', function(e) {
            if ($(e.target).closest('.action-btn, a, button, form, input, select').length) {
                return;
            }
            $(this).closest('tr').find('td.dtr-control').trigger('click');
        });

        // Maintain sequential numbers on sort/filter
        patientDataTable.on('order.dt search.dt draw.dt', function() {
            let info = patientDataTable.page.info();
            patientDataTable.column(0, {
                search: 'applied',
                order: 'applied',
                page: 'current'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });
    });

    function refreshTable() {
        location.reload();
    }
</script>
