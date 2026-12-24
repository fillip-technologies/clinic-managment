@extends('admin.loyout.master')
@section('content')
    <!-- Chart.js and DataTables Assets -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <style>
        /* Custom DataTables Styling for Tailwind Theme */
        .dataTables_wrapper {
            font-size: 0.8rem;
            color: #475569;
            margin-top: 0.5rem;
        }
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 0.75rem;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.35rem 1.75rem 0.35rem 0.75rem;
            font-size: 0.75rem;
            background-color: #f8fafc;
            outline: none;
            cursor: pointer;
        }
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 0.75rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.4rem 0.75rem;
            font-size: 0.75rem;
            background-color: #f8fafc;
            outline: none;
            margin-left: 0.5rem;
        }
        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
        .dataTables_wrapper .dataTables_info {
            font-size: 0.75rem;
            color: #64748b;
            padding-top: 1rem;
        }
        .dataTables_wrapper .dataTables_paginate {
            padding-top: 1rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.5rem !important;
            padding: 0.3rem 0.75rem !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            border: 1px solid transparent !important;
            margin: 0 2px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #4f46e5 !important;
            color: #ffffff !important;
            border: 1px solid #4f46e5 !important;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.3);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) {
            background: #f1f5f9 !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0 !important;
        }
        table.dataTable.no-footer {
            border-bottom: 1px solid #e2e8f0;
        }
        table.dataTable thead th {
            border-bottom: 1px solid #e2e8f0 !important;
        }
    </style>

    <div class="space-y-7 max-w-7xl mx-auto pb-10">

        <!-- Page Header & Diagnostic Matrix Reference Banner -->
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative z-30">
            <!-- Decorative Glow Background (Isolated with its own overflow-hidden) -->
            <div class="absolute inset-0 rounded-3xl overflow-hidden pointer-events-none">
                <div class="absolute right-0 top-0 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl -mr-20 -mt-20"></div>
            </div>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-white/10 relative z-20">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/30 text-indigo-200 border border-indigo-400/30 flex items-center gap-1.5">
                            <i class="fas fa-microscope text-indigo-300"></i> Medical Research & Disease Analytics
                        </span>
                        <span class="text-xs text-slate-400">
                            Population Health Cohort Analysis
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                        Epidemiological & Disease Matrix Analytics
                    </h1>
                    <p class="text-xs text-slate-300 mt-1 max-w-2xl">
                        Comprehensive disease prevalence, pre-condition early detection, multi-morbidity cross-tabulation, and clinical research metrics based on standardized diagnostic criteria.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="bg-white/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/10 text-center">
                        <span class="text-[10px] uppercase font-bold text-slate-300 block">Total Patients</span>
                        <span class="text-lg font-black text-white">{{ $totalPatients }}</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/10 text-center">
                        <span class="text-[10px] uppercase font-bold text-slate-300 block">Clinical Records</span>
                        <span class="text-lg font-black text-white">{{ $totalConsultations }}</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/10 text-center">
                        <span class="text-[10px] uppercase font-bold text-slate-300 block">Multi-Morbidity</span>
                        <span class="text-lg font-black text-amber-300">
                            {{ $totalConsultations > 0 ? round(($multiMorbidity / $totalConsultations) * 100, 1) : 0 }}%
                        </span>
                    </div>

                    <!-- Disease-Wise Export Dropdown Menu -->
                    <div class="relative z-50" x-data="{ exportOpen: false }">
                        <button type="button" @click="exportOpen = !exportOpen"
                            class="px-4 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-indigo-600/30">
                            <i class="fas fa-file-export text-sm"></i>
                            <span>Export Data</span>
                            <i class="fas fa-chevron-down text-[10px] transition-transform" :class="exportOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="exportOpen"
                            x-cloak
                            @click.away="exportOpen = false"
                            x-transition
                            class="absolute right-0 top-full mt-2 w-72 bg-slate-900 border border-slate-700/80 rounded-2xl shadow-2xl z-50 py-2 divide-y divide-slate-800 text-xs text-left">
                            <div class="px-3 py-1.5 text-[10px] uppercase font-bold text-slate-400">
                                Download Clinical Datasets (CSV)
                            </div>
                            <div class="py-1">
                                <a href="{{ route('analytics.disease.export', array_filter(['type' => 'all', 'start_date' => $startDate, 'end_date' => $endDate])) }}"
                                    class="flex items-center gap-2.5 px-3.5 py-2 hover:bg-white/10 text-white font-semibold transition">
                                    <i class="fas fa-database text-indigo-400 w-4 text-center"></i>
                                    <div>
                                        <div class="text-xs">Master Research Dataset</div>
                                        <div class="text-[10px] text-slate-400">All variables & records</div>
                                    </div>
                                </a>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('analytics.disease.export', array_filter(['type' => 'diabetes', 'start_date' => $startDate, 'end_date' => $endDate])) }}"
                                    class="flex items-center gap-2.5 px-3.5 py-2 hover:bg-white/10 text-rose-300 font-semibold transition">
                                    <i class="fas fa-droplet text-rose-400 w-4 text-center"></i>
                                    <div>
                                        <div class="text-xs">Diabetes & Glycemic Cohort</div>
                                        <div class="text-[10px] text-slate-400">HbA1c, BSF, BSPP, Insulin</div>
                                    </div>
                                </a>
                                <a href="{{ route('analytics.disease.export', array_filter(['type' => 'hypertension', 'start_date' => $startDate, 'end_date' => $endDate])) }}"
                                    class="flex items-center gap-2.5 px-3.5 py-2 hover:bg-white/10 text-amber-300 font-semibold transition">
                                    <i class="fas fa-heart-pulse text-amber-400 w-4 text-center"></i>
                                    <div>
                                        <div class="text-xs">Hypertension & Vascular Cohort</div>
                                        <div class="text-[10px] text-slate-400">SBP, DBP, MAP, Echo, Renal</div>
                                    </div>
                                </a>
                                <a href="{{ route('analytics.disease.export', array_filter(['type' => 'obesity', 'start_date' => $startDate, 'end_date' => $endDate])) }}"
                                    class="flex items-center gap-2.5 px-3.5 py-2 hover:bg-white/10 text-emerald-300 font-semibold transition">
                                    <i class="fas fa-weight-scale text-emerald-400 w-4 text-center"></i>
                                    <div>
                                        <div class="text-xs">Obesity & Adiposity Cohort</div>
                                        <div class="text-[10px] text-slate-400">BMI, WHR, WHtR, Liver, USG</div>
                                    </div>
                                </a>
                                <a href="{{ route('analytics.disease.export', array_filter(['type' => 'infection', 'start_date' => $startDate, 'end_date' => $endDate])) }}"
                                    class="flex items-center gap-2.5 px-3.5 py-2 hover:bg-white/10 text-purple-300 font-semibold transition">
                                    <i class="fas fa-virus text-purple-400 w-4 text-center"></i>
                                    <div>
                                        <div class="text-xs">Infection & Febrile Cohort</div>
                                        <div class="text-[10px] text-slate-400">Temp, Viral Serology, CBC</div>
                                    </div>
                                </a>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('analytics.disease.export', array_filter(['type' => 'triad', 'start_date' => $startDate, 'end_date' => $endDate])) }}"
                                    class="flex items-center gap-2.5 px-3.5 py-2 hover:bg-white/10 text-orange-300 font-semibold transition">
                                    <i class="fas fa-project-diagram text-orange-400 w-4 text-center"></i>
                                    <div>
                                        <div class="text-xs">Metabolic Triad Cohort</div>
                                        <div class="text-[10px] text-slate-400">Diabetes + HTN + Obesity</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Diagnostic Matrix Reference Box (Direct from Clinical Diagnostic Criteria) -->
            <div class="mt-6 pt-2">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-indigo-200 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-table text-indigo-400"></i> Standardized Diagnostic Parameter Matrix Reference
                    </span>
                    <span class="text-[11px] text-slate-400">Clinical Cut-off Guidelines</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                    <div class="bg-white/5 hover:bg-white/10 transition p-3 rounded-xl border border-white/10">
                        <span class="text-[10px] font-bold uppercase text-amber-300 block">Pre-Diabetes</span>
                        <p class="text-xs text-white font-semibold mt-0.5">HbA1c 5.7% - 6.4%</p>
                        <span class="text-[10px] text-slate-400">BSF 100-125 mg/dL</span>
                    </div>
                    <div class="bg-white/5 hover:bg-white/10 transition p-3 rounded-xl border border-white/10">
                        <span class="text-[10px] font-bold uppercase text-red-400 block">Diabetes</span>
                        <p class="text-xs text-white font-semibold mt-0.5">HbA1c &gt; 6.5%</p>
                        <span class="text-[10px] text-slate-400">BSF &ge; 126 mg/dL</span>
                    </div>
                    <div class="bg-white/5 hover:bg-white/10 transition p-3 rounded-xl border border-white/10">
                        <span class="text-[10px] font-bold uppercase text-amber-300 block">Pre-Hypertension</span>
                        <p class="text-xs text-white font-semibold mt-0.5">SBP &gt; 130 mmHg</p>
                        <span class="text-[10px] text-slate-400">DBP 85-89 mmHg</span>
                    </div>
                    <div class="bg-white/5 hover:bg-white/10 transition p-3 rounded-xl border border-white/10">
                        <span class="text-[10px] font-bold uppercase text-red-400 block">Hypertension</span>
                        <p class="text-xs text-white font-semibold mt-0.5">SBP &gt; 140 / DBP &gt; 90</p>
                        <span class="text-[10px] text-slate-400">Stage 1 & 2 HTN</span>
                    </div>
                    <div class="bg-white/5 hover:bg-white/10 transition p-3 rounded-xl border border-white/10">
                        <span class="text-[10px] font-bold uppercase text-emerald-400 block">Obesity</span>
                        <p class="text-xs text-white font-semibold mt-0.5">BMI &gt; 25.0 kg/m²</p>
                        <span class="text-[10px] text-slate-400">Overweight 23-24.9</span>
                    </div>
                    <div class="bg-white/5 hover:bg-white/10 transition p-3 rounded-xl border border-white/10">
                        <span class="text-[10px] font-bold uppercase text-purple-400 block">Infection / Fever</span>
                        <p class="text-xs text-white font-semibold mt-0.5">Temp &gt; 99.4 °F</p>
                        <span class="text-[10px] text-slate-400">Acute Infection</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interactive Date Range Filter Bar (Based on Record Date) -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm">
            <form id="dateFilterForm" method="GET" action="{{ route('analytics.disease') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2 text-slate-700 font-bold text-xs uppercase tracking-wider">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                            <i class="fas fa-calendar-alt text-sm"></i>
                        </div>
                        <span>Filter by Record Date:</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="relative">
                            <input type="date" id="start_date_input" name="start_date" value="{{ $startDate }}"
                                class="bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl px-3 py-2 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition shadow-inner">
                        </div>
                        <span class="text-slate-400 text-xs font-bold">to</span>
                        <div class="relative">
                            <input type="date" id="end_date_input" name="end_date" value="{{ $endDate }}"
                                class="bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl px-3 py-2 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition shadow-inner">
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm hover:shadow transition flex items-center gap-1.5">
                            <i class="fas fa-filter text-[11px]"></i>
                            <span>Apply</span>
                        </button>
                        @if($startDate || $endDate)
                            <a href="{{ route('analytics.disease') }}"
                                class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center gap-1">
                                <i class="fas fa-rotate-left text-[11px]"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Quick Presets -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-bold text-slate-400 mr-1 uppercase">Presets:</span>
                    <button type="button" onclick="applyDatePreset('all')"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold transition {{ !$startDate && !$endDate ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        All Time
                    </button>
                    <button type="button" onclick="applyDatePreset('this_month')"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold transition bg-slate-100 text-slate-600 hover:bg-slate-200">
                        This Month
                    </button>
                    <button type="button" onclick="applyDatePreset('last_30_days')"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold transition bg-slate-100 text-slate-600 hover:bg-slate-200">
                        Last 30 Days
                    </button>
                    <button type="button" onclick="applyDatePreset('last_6_months')"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold transition bg-slate-100 text-slate-600 hover:bg-slate-200">
                        Last 6 Months
                    </button>
                    <button type="button" onclick="applyDatePreset('this_year')"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold transition bg-slate-100 text-slate-600 hover:bg-slate-200">
                        This Year
                    </button>
                </div>
            </form>

            @if($startDate || $endDate)
                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2 text-indigo-700 font-semibold">
                        <i class="fas fa-circle-check text-xs text-indigo-500"></i>
                        <span>Filtered Period: <strong>{{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Start' }}</strong> &mdash; <strong>{{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'End' }}</strong></span>
                    </div>
                    <span class="text-slate-500 text-[11px] font-medium">All statistics and charts reflect consultations within this window</span>
                </div>
            @endif
        </div>

        <!-- 4 Core Disease Spectrum Analysis Cards (Stratified by Pre-Condition vs Disease) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- 1. Glycemic Spectrum (Diabetes & Pre-Diabetes) -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold">
                                <i class="fas fa-droplet text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">Glycemic Spectrum</h3>
                                <span class="text-[11px] text-slate-500">HbA1c & Fasting Glucose</span>
                            </div>
                        </div>
                        <span class="text-xs font-black px-2 py-0.5 rounded-full bg-rose-50 text-rose-700">
                            {{ $diabetes + $preDiabetes }}/{{ $totalConsultations }}
                        </span>
                    </div>

                    <div class="space-y-2.5 my-3">
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-red-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Diabetes (HbA1c &gt; 6.5%)
                                </span>
                                <span class="font-bold text-slate-700">{{ $diabetes }} ({{ $totalConsultations > 0 ? round(($diabetes / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($diabetes / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-amber-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Pre-Diabetes (5.7 - 6.4%)
                                </span>
                                <span class="font-bold text-slate-700">{{ $preDiabetes }} ({{ $totalConsultations > 0 ? round(($preDiabetes / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($preDiabetes / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-emerald-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Normoglycemic (&lt; 5.7%)
                                </span>
                                <span class="font-bold text-slate-700">{{ $normalGlycemic }} ({{ $totalConsultations > 0 ? round(($normalGlycemic / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($normalGlycemic / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                    <span class="font-bold {{ $diabetes > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ $totalConsultations > 0 ? round((($diabetes + $preDiabetes) / $totalConsultations) * 100, 1) : 0 }}% Affected
                    </span>
                    <a href="{{ route('analytics.disease.export', ['type' => 'diabetes']) }}"
                        class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-bold transition flex items-center gap-1">
                        <i class="fas fa-download text-[10px]"></i> Export CSV
                    </a>
                </div>
            </div>

            <!-- 2. Blood Pressure Spectrum (Hypertension & Pre-HTN) -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-bold">
                                <i class="fas fa-heart-pulse text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">Blood Pressure</h3>
                                <span class="text-[11px] text-slate-500">Systolic & Diastolic mmHg</span>
                            </div>
                        </div>
                        <span class="text-xs font-black px-2 py-0.5 rounded-full bg-red-50 text-red-700">
                            {{ $hypertension + $preHypertension }}/{{ $totalConsultations }}
                        </span>
                    </div>

                    <div class="space-y-2.5 my-3">
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-red-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> HTN (SBP &gt; 140 / DBP &gt; 90)
                                </span>
                                <span class="font-bold text-slate-700">{{ $hypertension }} ({{ $totalConsultations > 0 ? round(($hypertension / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($hypertension / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-amber-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Pre-HTN (130-139 mmHg)
                                </span>
                                <span class="font-bold text-slate-700">{{ $preHypertension }} ({{ $totalConsultations > 0 ? round(($preHypertension / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($preHypertension / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-emerald-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Normal BP (&le; 120/80)
                                </span>
                                <span class="font-bold text-slate-700">{{ $normalBp }} ({{ $totalConsultations > 0 ? round(($normalBp / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($normalBp / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                    <span class="font-bold {{ $hypertension > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ $totalConsultations > 0 ? round((($hypertension + $preHypertension) / $totalConsultations) * 100, 1) : 0 }}% Elevated
                    </span>
                    <a href="{{ route('analytics.disease.export', ['type' => 'hypertension']) }}"
                        class="px-2 py-1 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white font-bold transition flex items-center gap-1">
                        <i class="fas fa-download text-[10px]"></i> Export CSV
                    </a>
                </div>
            </div>

            <!-- 3. Anthropometric & Obesity Spectrum -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                                <i class="fas fa-weight-scale text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">Obesity & Adiposity</h3>
                                <span class="text-[11px] text-slate-500">BMI kg/m² (Asian Standards)</span>
                            </div>
                        </div>
                        <span class="text-xs font-black px-2 py-0.5 rounded-full bg-amber-50 text-amber-700">
                            {{ $obese + $overweight }}/{{ $totalConsultations }}
                        </span>
                    </div>

                    <div class="space-y-2.5 my-3">
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-red-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Obese (BMI &gt; 25.0)
                                </span>
                                <span class="font-bold text-slate-700">{{ $obese }} ({{ $totalConsultations > 0 ? round(($obese / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($obese / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-amber-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Overweight (23.0 - 24.9)
                                </span>
                                <span class="font-bold text-slate-700">{{ $overweight }} ({{ $totalConsultations > 0 ? round(($overweight / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($overweight / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-emerald-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Normal BMI (18.5 - 22.9)
                                </span>
                                <span class="font-bold text-slate-700">{{ $normalBmi }} ({{ $totalConsultations > 0 ? round(($normalBmi / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($normalBmi / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                    <span class="font-bold {{ $obese > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ $totalConsultations > 0 ? round((($obese + $overweight) / $totalConsultations) * 100, 1) : 0 }}% Excess Wt
                    </span>
                    <a href="{{ route('analytics.disease.export', ['type' => 'obesity']) }}"
                        class="px-2 py-1 rounded-lg bg-amber-50 hover:bg-amber-600 text-amber-600 hover:text-white font-bold transition flex items-center gap-1">
                        <i class="fas fa-download text-[10px]"></i> Export CSV
                    </a>
                </div>
            </div>

            <!-- 4. Infection & Inflammatory Status -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold">
                                <i class="fas fa-virus text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">Infection & Fever</h3>
                                <span class="text-[11px] text-slate-500">Temperature & Pathogen Log</span>
                            </div>
                        </div>
                        <span class="text-xs font-black px-2 py-0.5 rounded-full bg-purple-50 text-purple-700">
                            {{ $infection }}/{{ $totalConsultations }}
                        </span>
                    </div>

                    <div class="space-y-2.5 my-3">
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-purple-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-purple-500"></span> Febrile / Infection (&gt; 99.4°F)
                                </span>
                                <span class="font-bold text-slate-700">{{ $infection }} ({{ $totalConsultations > 0 ? round(($infection / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-purple-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($infection / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-emerald-600 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Afebrile / Normal (&le; 99.4°F)
                                </span>
                                <span class="font-bold text-slate-700">{{ $normalTemp }} ({{ $totalConsultations > 0 ? round(($normalTemp / $totalConsultations) * 100, 1) : 0 }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $totalConsultations > 0 ? ($normalTemp / $totalConsultations) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-7 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                    <span class="font-bold {{ $infection > 0 ? 'text-purple-600' : 'text-emerald-600' }}">
                        {{ $totalConsultations > 0 ? round(($infection / $totalConsultations) * 100, 1) : 0 }}% Prevalence
                    </span>
                    <a href="{{ route('analytics.disease.export', ['type' => 'infection']) }}"
                        class="px-2 py-1 rounded-lg bg-purple-50 hover:bg-purple-600 text-purple-600 hover:text-white font-bold transition flex items-center gap-1">
                        <i class="fas fa-download text-[10px]"></i> Export CSV
                    </a>
                </div>
            </div>

        </div>

        <!-- Medical Research Comorbidity & Multi-Morbidity Panels -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-project-diagram text-indigo-600"></i>
                        Cardiometabolic Multi-Morbidity & Research Biomarkers
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        High-value clinical research intersections for early intervention and complication prevention
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('analytics.disease.export', ['type' => 'triad']) }}"
                        class="text-xs bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white font-bold px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 border border-rose-200">
                        <i class="fas fa-download"></i> Export Triad Data
                    </a>
                    <span class="text-xs bg-indigo-50 text-indigo-700 font-bold px-3 py-1.5 rounded-xl">
                        Research Indices
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <!-- 1. Metabolic Syndrome Triad -->
                <div class="bg-gradient-to-br from-rose-50 to-orange-50/50 p-4 rounded-2xl border border-rose-200/60 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-rose-800 tracking-wider block">Metabolic Triad</span>
                        <span class="text-[11px] text-rose-600 font-medium">Diab + HTN + Obese</span>
                        <div class="text-2xl font-black text-rose-900 my-2">{{ $metabolicTriad }}</div>
                    </div>
                    <span class="text-[11px] font-bold text-rose-700 bg-rose-100/80 px-2 py-0.5 rounded-md w-fit">
                        {{ $totalConsultations > 0 ? round(($metabolicTriad / $totalConsultations) * 100, 1) : 0 }}% Cohort
                    </span>
                </div>

                <!-- 2. Cardio-Renal Risk -->
                <div class="bg-gradient-to-br from-amber-50 to-yellow-50/50 p-4 rounded-2xl border border-amber-200/60 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-amber-800 tracking-wider block">Cardio-Renal Risk</span>
                        <span class="text-[11px] text-amber-600 font-medium">HTN + High Creat/eGFR</span>
                        <div class="text-2xl font-black text-amber-900 my-2">{{ $cardioRenal }}</div>
                    </div>
                    <span class="text-[11px] font-bold text-amber-700 bg-amber-100/80 px-2 py-0.5 rounded-md w-fit">
                        {{ $totalConsultations > 0 ? round(($cardioRenal / $totalConsultations) * 100, 1) : 0 }}% Cohort
                    </span>
                </div>

                <!-- 3. Diabetic Nephropathy Risk -->
                <div class="bg-gradient-to-br from-teal-50 to-cyan-50/50 p-4 rounded-2xl border border-teal-200/60 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-teal-800 tracking-wider block">Diabetic Nephropathy</span>
                        <span class="text-[11px] text-teal-600 font-medium">Diabetes + Creat &ge; 1.3</span>
                        <div class="text-2xl font-black text-teal-900 my-2">{{ $diabeticNephropathy }}</div>
                    </div>
                    <span class="text-[11px] font-bold text-teal-700 bg-teal-100/80 px-2 py-0.5 rounded-md w-fit">
                        {{ $totalConsultations > 0 ? round(($diabeticNephropathy / $totalConsultations) * 100, 1) : 0 }}% Cohort
                    </span>
                </div>

                <!-- 4. Hepatic Steatosis / NAFLD Risk -->
                <div class="bg-gradient-to-br from-emerald-50 to-teal-50/50 p-4 rounded-2xl border border-emerald-200/60 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-emerald-800 tracking-wider block">Hepatic Stress / NAFLD</span>
                        <span class="text-[11px] text-emerald-600 font-medium">Elevated SGPT &ge; 45 U/L</span>
                        <div class="text-2xl font-black text-emerald-900 my-2">{{ $liverStress }}</div>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded-md w-fit">
                        {{ $totalConsultations > 0 ? round(($liverStress / $totalConsultations) * 100, 1) : 0 }}% Cohort
                    </span>
                </div>

                <!-- 5. Multi-Morbidity Burden -->
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50/50 p-4 rounded-2xl border border-indigo-200/60 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-indigo-800 tracking-wider block">Multi-Morbidity</span>
                        <span class="text-[11px] text-indigo-600 font-medium">&ge; 2 Chronic Conditions</span>
                        <div class="text-2xl font-black text-indigo-900 my-2">{{ $multiMorbidity }}</div>
                    </div>
                    <span class="text-[11px] font-bold text-indigo-700 bg-indigo-100/80 px-2 py-0.5 rounded-md w-fit">
                        {{ $totalConsultations > 0 ? round(($multiMorbidity / $totalConsultations) * 100, 1) : 0 }}% Cohort
                    </span>
                </div>
            </div>
        </div>

        <!-- Visual Clinical Research Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Chart 1: Disease Matrix Distribution (Doughnut Chart) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Disease Prevalence Stratification</h4>
                        <span class="text-xs text-slate-500">Distribution across primary matrix conditions</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">Prevalence</span>
                </div>
                <div class="h-64 relative">
                    <canvas id="diseaseMatrixChart"></canvas>
                </div>
            </div>

            <!-- Chart 2: Longitudinal Consultation Progression -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm relative">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="text-sm font-bold text-slate-800">Longitudinal Consultation Progression</h4>

                            <!-- Interactive Calendar Date Range Popover -->
                            <div class="relative" x-data="{ chartPickerOpen: false }">
                                <button type="button" @click="chartPickerOpen = !chartPickerOpen"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold border transition shadow-sm {{ ($startDate || $endDate) ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                                    <i class="fas fa-calendar-alt text-indigo-500"></i>
                                    <span>
                                        @if($startDate && $endDate)
                                            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                                        @elseif($startDate)
                                            From {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
                                        @elseif($endDate)
                                            Until {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                                        @else
                                            Custom Date Range
                                        @endif
                                    </span>
                                    <i class="fas fa-chevron-down text-[10px] opacity-70"></i>
                                </button>

                                <!-- Popover Modal -->
                                <div x-show="chartPickerOpen" x-cloak @click.away="chartPickerOpen = false" x-transition
                                    class="absolute left-0 top-full mt-2 w-80 bg-white border border-slate-200 rounded-2xl shadow-2xl z-50 p-4 text-xs">
                                    <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-100">
                                        <span class="font-bold text-slate-800 flex items-center gap-1.5">
                                            <i class="fas fa-calendar-days text-indigo-600"></i> Custom Date Range
                                        </span>
                                        <button type="button" @click="chartPickerOpen = false" class="text-slate-400 hover:text-slate-600">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>

                                    <form onsubmit="applyChartDateRange(event)" class="space-y-3">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Start Date</label>
                                            <input type="date" id="chart_start_input" value="{{ $startDate }}"
                                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">End Date</label>
                                            <input type="date" id="chart_end_input" value="{{ $endDate }}"
                                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                        </div>

                                        <!-- Quick Presets -->
                                        <div class="pt-1">
                                            <span class="text-[10px] font-bold uppercase text-slate-400 block mb-1.5">Quick Presets</span>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <button type="button" onclick="setChartPreset('last_7_days')"
                                                    class="px-2 py-1 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg text-[11px] font-medium text-slate-600 border border-slate-200 text-left transition">
                                                    Last 7 Days (Daily)
                                                </button>
                                                <button type="button" onclick="setChartPreset('last_30_days')"
                                                    class="px-2 py-1 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg text-[11px] font-medium text-slate-600 border border-slate-200 text-left transition">
                                                    Last 30 Days (Daily)
                                                </button>
                                                <button type="button" onclick="setChartPreset('last_6_months')"
                                                    class="px-2 py-1 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg text-[11px] font-medium text-slate-600 border border-slate-200 text-left transition">
                                                    Last 6 Mos (Monthly)
                                                </button>
                                                <button type="button" onclick="setChartPreset('this_year')"
                                                    class="px-2 py-1 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg text-[11px] font-medium text-slate-600 border border-slate-200 text-left transition">
                                                    This Year (Monthly)
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                                            <button type="submit"
                                                class="flex-1 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-sm">
                                                Apply Range
                                            </button>
                                            @if($startDate || $endDate)
                                                <button type="button" onclick="applyDatePreset('all')"
                                                    class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-xs transition">
                                                    Reset
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <span class="text-xs text-slate-500">Unique patient count grouped per interval</span>
                    </div>

                    <!-- View Mode Switcher -->
                    <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200 text-xs font-bold self-start md:self-auto">
                        <button type="button" id="trendViewDailyBtn" onclick="switchTrendView('daily')"
                            class="px-2.5 py-1 rounded-lg transition text-slate-600 hover:text-slate-900">
                            Date-Wise View
                        </button>
                        <button type="button" id="trendViewMonthlyBtn" onclick="switchTrendView('monthly')"
                            class="px-2.5 py-1 rounded-lg transition bg-white text-indigo-600 shadow-sm">
                            Monthly View
                        </button>
                        <button type="button" id="trendViewYearlyBtn" onclick="switchTrendView('yearly')"
                            class="px-2.5 py-1 rounded-lg transition text-slate-600 hover:text-slate-900">
                            Yearly View
                        </button>
                    </div>
                </div>
                <div class="h-64 relative">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Duration of Diabetes (one value per patient) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-hourglass-half text-indigo-500"></i> Duration of Diabetes by Patient
                    </h4>
                    <span class="text-xs text-slate-500">Latest recorded duration per patient</span>
                </div>
                <button type="button" onclick="exportDurationChart()"
                    class="self-start px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm transition whitespace-nowrap">
                    <i class="fas fa-file-excel"></i> Export this graph
                </button>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 p-3 mb-4 rounded-2xl bg-slate-50 border border-slate-100">
                <label class="col-span-2 lg:col-span-1 block">
                    <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">View</span>
                    <select id="durView" onchange="renderDurationChart()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400">
                        <option value="band">Patients per duration band</option>
                        <option value="gender">Duration band by gender</option>
                        <option value="age">Avg duration by age group</option>
                        <option value="hba1c">Avg HbA1c by duration band</option>
                        <option value="insulin">Insulin use by duration band</option>
                        <option value="patient">Each patient (ranked)</option>
                        <option value="scatter">Duration vs HbA1c (scatter)</option>
                    </select>
                </label>
                <label class="col-span-2 lg:col-span-1 block">
                    <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">Duration bands</span>
                    <select id="durBands" onchange="renderDurationChart()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400">
                        <option value="clinical">Clinical (&lt;1, 1-5, 5-10, 10-15, 15+ yrs)</option>
                        <option value="fine">Fine (&lt;6 mo to 10+ yrs)</option>
                        <option value="decade">Every 5 years</option>
                    </select>
                </label>
                <label class="block">
                    <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">Unit</span>
                    <select id="durUnit" onchange="renderDurationChart()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400">
                        <option value="years">Years</option>
                        <option value="months">Months</option>
                    </select>
                </label>
                <label class="block">
                    <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">Chart type</span>
                    <select id="durType" onchange="renderDurationChart()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400">
                        <option value="bar">Bar</option>
                        <option value="line">Line</option>
                        <option value="doughnut">Doughnut</option>
                    </select>
                </label>
            </div>

            <div id="durSummary" class="flex flex-wrap gap-2 mb-3 text-[11px] font-bold"></div>
            <form id="durExportForm" method="POST" action="{{ route('analytics.duration.export') }}" class="hidden">
                @csrf
                <input type="hidden" name="payload" id="durExportPayload">
            </form>
            <div class="h-80 relative">
                <canvas id="durationChart"></canvas>
                <p id="durEmpty" class="hidden absolute inset-0 flex items-center justify-center text-sm text-slate-400">No patients with a recorded duration of diabetes in this period.</p>
            </div>
        </div>

        <!-- Insulin Therapy (own date filters, independent of the page record-date filter) -->
        @php
            $insInput = 'w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-200 focus:border-sky-400';
            $insActive = count($insulinFilterQuery) > 0;
        @endphp
        <div id="insulin-section" class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm scroll-mt-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-syringe text-sky-500"></i> Insulin Therapy
                    </h4>
                    <span class="text-xs text-slate-500">One row per patient, combining all their visits; each value is the most recent one recorded</span>
                </div>
                <a href="{{ route('analytics.insulin.export', $insulinFilterQuery) }}"
                    class="self-start px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm transition whitespace-nowrap">
                    <i class="fas fa-file-excel"></i> Export insulin data
                </a>
            </div>

            <form method="GET" action="{{ route('analytics.disease') }}#insulin-section"
                class="grid grid-cols-2 lg:grid-cols-4 gap-3 p-3 mb-4 rounded-2xl bg-slate-50 border border-slate-100">
                {{-- keep the page-wide filter as it is --}}
                @if($startDate)<input type="hidden" name="start_date" value="{{ $startDate }}">@endif
                @if($endDate)<input type="hidden" name="end_date" value="{{ $endDate }}">@endif

                <div class="col-span-2 lg:col-span-1">
                    <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">Record date</span>
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="ins_date_from" value="{{ $insulinFilters['ins_date_from'] }}" class="{{ $insInput }}" title="Record date from">
                        <span class="text-slate-400 text-[10px] font-bold">to</span>
                        <input type="date" name="ins_date_to" value="{{ $insulinFilters['ins_date_to'] }}" class="{{ $insInput }}" title="Record date to">
                    </div>
                </div>
                <div class="col-span-2 lg:col-span-1">
                    <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">Insulin start date</span>
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="ins_start_from" value="{{ $insulinFilters['ins_start_from'] }}" class="{{ $insInput }}" title="Insulin start date from">
                        <span class="text-slate-400 text-[10px] font-bold">to</span>
                        <input type="date" name="ins_start_to" value="{{ $insulinFilters['ins_start_to'] }}" class="{{ $insInput }}" title="Insulin start date to">
                    </div>
                </div>
                <div class="col-span-2 lg:col-span-1">
                    <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">Insulin stop date</span>
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="ins_stop_from" value="{{ $insulinFilters['ins_stop_from'] }}" class="{{ $insInput }}" title="Insulin stop date from">
                        <span class="text-slate-400 text-[10px] font-bold">to</span>
                        <input type="date" name="ins_stop_to" value="{{ $insulinFilters['ins_stop_to'] }}" class="{{ $insInput }}" title="Insulin stop date to">
                    </div>
                </div>
                <div class="col-span-2 lg:col-span-1 flex items-end gap-2">
                    <label class="flex-1 block">
                        <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">Status</span>
                        <select name="ins_status" class="{{ $insInput }}">
                            <option value="">All</option>
                            <option value="on" @selected($insulinFilters['ins_status'] === 'on')>On insulin</option>
                            <option value="stopped" @selected($insulinFilters['ins_status'] === 'stopped')>Stopped</option>
                        </select>
                    </label>
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition">
                        <i class="fas fa-filter text-[11px]"></i> Apply
                    </button>
                    @if($insActive)
                        <a href="{{ route('analytics.disease', array_filter(['start_date' => $startDate, 'end_date' => $endDate])) }}#insulin-section"
                            class="px-3 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-600 text-xs font-bold flex items-center gap-1 transition" title="Clear insulin filters">
                            <i class="fas fa-rotate-left text-[11px]"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-4">
                @foreach ([
                    ['Patients', $insulinStats['patients'], 'fa-user-injured', 'sky'],
                    ['On insulin', $insulinStats['on_insulin'], 'fa-syringe', 'emerald'],
                    ['Stopped', $insulinStats['stopped'], 'fa-circle-stop', 'rose'],
                    ['No start date', $insulinStats['no_start'], 'fa-circle-question', 'indigo'],
                    ['Avg days on insulin', $insulinStats['avg_days'] ?? '-', 'fa-calendar-day', 'amber'],
                ] as [$label, $value, $icon, $color])
                    <div class="rounded-2xl border border-{{ $color }}-100 bg-{{ $color }}-50 p-3 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white text-{{ $color }}-600 flex items-center justify-center shadow-sm">
                            <i class="fas {{ $icon }} text-sm"></i>
                        </div>
                        <div>
                            <div class="text-lg font-black text-slate-800 leading-none">{{ $value }}</div>
                            <div class="text-[10px] font-bold uppercase tracking-wide text-{{ $color }}-700 mt-1">{{ $label }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="overflow-x-auto max-h-[28rem] overflow-y-auto rounded-2xl border border-slate-100">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500 sticky top-0">
                        <tr>
                            <th class="px-3 py-2 text-left font-bold">#</th>
                            <th class="px-3 py-2 text-left font-bold">Patient</th>
                            <th class="px-3 py-2 text-right font-bold">Visits</th>
                            <th class="px-3 py-2 text-left font-bold">Last Visit</th>
                            <th class="px-3 py-2 text-left font-bold">Insulin Start</th>
                            <th class="px-3 py-2 text-left font-bold">Insulin Stop</th>
                            <th class="px-3 py-2 text-right font-bold">Days</th>
                            <th class="px-3 py-2 text-left font-bold">Status</th>
                            <th class="px-3 py-2 text-left font-bold">Brand / Unit</th>
                            <th class="px-3 py-2 text-right font-bold">HbA1c</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($insulinRows as $i => $row)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2 text-slate-400">{{ $i + 1 }}</td>
                                <td class="px-3 py-2">
                                    <a href="{{ route('patient.show', $row['patient_id']) }}" class="font-bold text-slate-800 hover:text-sky-600">{{ $row['name'] }}</a>
                                    <div class="text-[10px] text-slate-400">{{ $row['registration_no'] }}{{ $row['age'] !== '' ? ' · ' . $row['age'] . ' yrs' : '' }}{{ $row['gender'] ? ' · ' . $row['gender'] : '' }}</div>
                                </td>
                                <td class="px-3 py-2 text-right text-slate-700">{{ $row['visits'] }}</td>
                                <td class="px-3 py-2 text-slate-600">{{ $row['record_date'] ? \Carbon\Carbon::parse($row['record_date'])->format('d M Y') : '-' }}</td>
                                <td class="px-3 py-2 text-slate-700 font-semibold">{{ $row['start'] ? \Carbon\Carbon::parse($row['start'])->format('d M Y') : '-' }}</td>
                                <td class="px-3 py-2 text-slate-700 font-semibold">{{ $row['stop'] ? \Carbon\Carbon::parse($row['stop'])->format('d M Y') : '-' }}</td>
                                <td class="px-3 py-2 text-right text-slate-700">{{ $row['days'] ?? '-' }}</td>
                                <td class="px-3 py-2">
                                    @php($badge = ['On insulin' => 'bg-emerald-100 text-emerald-700', 'Stopped' => 'bg-rose-100 text-rose-700'][$row['status']] ?? 'bg-slate-100 text-slate-600')
                                    <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold {{ $badge }}">{{ $row['status'] }}</span>
                                </td>
                                <td class="px-3 py-2 text-slate-600">{{ trim($row['brand'] . ($row['brand'] && $row['unit'] ? ' / ' : '') . $row['unit']) ?: '-' }}</td>
                                <td class="px-3 py-2 text-right text-slate-700">{{ $row['hba1c'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-3 py-8 text-center text-slate-400">No patients match these filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Patient Cohort Explorer & Research DataTable -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-users-viewfinder text-indigo-600"></i>
                        Clinical Patient Cohort Explorer
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Interactive DataTable with instant sorting, pagination, search, and multi-disease cohort filters
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Dynamic Export Button for Active Cohort Tab -->
                    <button type="button" id="exportCohortBtn" onclick="exportCurrentCohort()"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <i class="fas fa-file-csv text-sm"></i>
                        <span>Export View (CSV)</span>
                    </button>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="flex flex-wrap items-center gap-2 mb-5">
                <button type="button" onclick="filterCohort('all')" class="cohort-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-sm transition" data-filter="all">
                    All Records ({{ $allRecords->count() }})
                </button>
                <button type="button" onclick="filterCohort('diabetic')" class="cohort-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition" data-filter="diabetic">
                    🩸 Diabetic ({{ $diabetes }})
                </button>
                <button type="button" onclick="filterCohort('htn')" class="cohort-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition" data-filter="htn">
                    🩺 Hypertensive ({{ $hypertension }})
                </button>
                <button type="button" onclick="filterCohort('obese')" class="cohort-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition" data-filter="obese">
                    ⚖️ Obese ({{ $obese }})
                </button>
                <button type="button" onclick="filterCohort('infection')" class="cohort-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition" data-filter="infection">
                    🌡️ Infection ({{ $infection }})
                </button>
                <button type="button" onclick="filterCohort('triad')" class="cohort-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition" data-filter="triad">
                    🧬 Metabolic Triad ({{ $metabolicTriad }})
                </button>
                <button type="button" onclick="filterCohort('multimorbidity')" class="cohort-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition" data-filter="multimorbidity">
                    📊 Multi-Morbidity ({{ $multiMorbidity }})
                </button>
            </div>

            <!-- DataTable Container -->
            <div class="overflow-x-auto">
                <table id="cohortTable" class="w-full text-xs text-left text-slate-600 display nowrap" style="width:100%">
                    <thead class="bg-slate-50 border-b border-slate-200 uppercase font-bold text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Patient Name</th>
                            <th class="px-4 py-3">HbA1c / Glucose</th>
                            <th class="px-4 py-3">BP (SBP/DBP)</th>
                            <th class="px-4 py-3">BMI / Wt</th>
                            <th class="px-4 py-3">Temp</th>
                            <th class="px-4 py-3">Renal (Creat/eGFR)</th>
                            <th class="px-4 py-3">Diagnostic Classification</th>
                            <th class="px-4 py-3 text-center" data-orderable="false">Action</th>
                        </tr>
                    </thead>
                    <tbody id="cohortTableBody" class="divide-y divide-slate-100">
                        @foreach($allRecords as $r)
                            <tr class="cohort-row hover:bg-slate-50 transition"
                                data-name="{{ strtolower($r->patient->patient_name ?? '') }}"
                                data-diab="{{ $r->diab_class }}"
                                data-htn="{{ $r->htn_class }}"
                                data-bmi="{{ $r->bmi_class }}"
                                data-temp="{{ $r->temp_class }}"
                                data-triad="{{ $r->is_metabolic_triad ? 'yes' : 'no' }}"
                                data-multi="{{ $r->is_multimorbidity ? 'yes' : 'no' }}">

                                <td class="px-4 py-3 font-bold text-slate-800 whitespace-nowrap">
                                    {{ $r->patient->patient_name ?? 'Patient #' . $r->patient_id }}
                                    <div class="text-[10px] text-slate-400 font-normal">
                                        {{ $r->patient->gender ?? 'N/A' }} {{ $r->patient->age ? '• ' . $r->patient->age . ' yrs' : '' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap" data-order="{{ floatval($r->hba1c ?? 0) }}">
                                    <span class="font-bold {{ $r->hba1c >= 6.5 ? 'text-red-600' : ($r->hba1c >= 5.7 ? 'text-amber-600' : 'text-slate-700') }}">
                                        {{ $r->hba1c ? $r->hba1c . '%' : '-' }}
                                    </span>
                                    <div class="text-[10px] text-slate-400">
                                        BSF: {{ $r->bsf ? $r->bsf . ' mg/dL' : '-' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3 font-mono whitespace-nowrap" data-order="{{ intval($r->sbp ?? 0) }}">
                                    <span class="font-bold {{ $r->sbp >= 140 || $r->dbp >= 90 ? 'text-red-600' : ($r->sbp >= 130 ? 'text-amber-600' : 'text-slate-700') }}">
                                        {{ $r->sbp && $r->dbp ? $r->sbp . '/' . $r->dbp : ($r->sbp ?: '-') }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap" data-order="{{ floatval($r->bmi ?? 0) }}">
                                    <span class="font-bold {{ $r->bmi >= 25 ? 'text-red-600' : ($r->bmi >= 23 ? 'text-amber-600' : 'text-slate-700') }}">
                                        {{ $r->bmi ? $r->bmi : '-' }}
                                    </span>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $r->weight_kg ? $r->weight_kg . ' kg' : '' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap" data-order="{{ floatval($r->temprature ?? 0) }}">
                                    <span class="font-bold {{ $r->temprature > 99.4 ? 'text-purple-600' : 'text-slate-700' }}">
                                        {{ $r->temprature ? $r->temprature . '°F' : '-' }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap" data-order="{{ floatval($r->creatinine ?? 0) }}">
                                    <span class="font-bold {{ $r->creatinine >= 1.3 ? 'text-amber-600' : 'text-slate-700' }}">
                                        {{ $r->creatinine ? $r->creatinine . ' mg/dL' : '-' }}
                                    </span>
                                    <div class="text-[10px] text-slate-400">
                                        eGFR: {{ $r->egfr ?: '-' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @if($r->diab_class === 'Diabetes')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-red-100 text-red-700">Diabetes</span>
                                        @elseif($r->diab_class === 'Pre-Diabetes')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-700">Pre-Diabetic</span>
                                        @endif

                                        @if($r->htn_class === 'Hypertension')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-red-100 text-red-700">HTN</span>
                                        @elseif($r->htn_class === 'Pre-Hypertension')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-700">Pre-HTN</span>
                                        @endif

                                        @if($r->bmi_class === 'Obese')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-orange-100 text-orange-700">Obese</span>
                                        @elseif($r->bmi_class === 'Overweight')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-700">Overweight</span>
                                        @endif

                                        @if($r->temp_class === 'Infection')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-100 text-purple-700">Infection</span>
                                        @endif

                                        @if($r->is_metabolic_triad)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-600 text-white">Triad</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <a href="{{ route('patient.show', $r->patient_id) }}?record_id={{ $r->id }}"
                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white transition inline-block">
                                        View Profile
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Scripts for Cohort Filter, DataTable, and Charts -->
    <script>
        let currentFilterType = 'all';
        let cohortDataTable = null;

        $(document).ready(function() {
            // Register Custom Search Filter for DataTables
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'cohortTable') return true;
                if (currentFilterType === 'all') return true;

                const rowNode = cohortDataTable.row(dataIndex).node();
                if (!rowNode) return true;

                if (currentFilterType === 'diabetic') {
                    return rowNode.dataset.diab === 'Diabetes' || rowNode.dataset.diab === 'Pre-Diabetes';
                }
                if (currentFilterType === 'htn') {
                    return rowNode.dataset.htn === 'Hypertension' || rowNode.dataset.htn === 'Pre-Hypertension';
                }
                if (currentFilterType === 'obese') {
                    return rowNode.dataset.bmi === 'Obese' || rowNode.dataset.bmi === 'Overweight';
                }
                if (currentFilterType === 'infection') {
                    return rowNode.dataset.temp === 'Infection';
                }
                if (currentFilterType === 'triad') {
                    return rowNode.dataset.triad === 'yes';
                }
                if (currentFilterType === 'multimorbidity') {
                    return rowNode.dataset.multi === 'yes';
                }
                return true;
            });

            // Initialize DataTable
            cohortDataTable = $('#cohortTable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search cohort...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ patients",
                    infoEmpty: "Showing 0 to 0 of 0 patients",
                    emptyTable: "No clinical records found in the database",
                    paginate: {
                        first: '<i class="fas fa-angle-double-left"></i>',
                        previous: '<i class="fas fa-chevron-left"></i>',
                        next: '<i class="fas fa-chevron-right"></i>',
                        last: '<i class="fas fa-angle-double-right"></i>'
                    }
                },
                order: [[0, 'asc']]
            });
        });

        function filterCohort(type) {
            currentFilterType = type;

            document.querySelectorAll('.cohort-filter-btn').forEach(btn => {
                if (btn.getAttribute('data-filter') === type) {
                    btn.className = "cohort-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-sm transition";
                } else {
                    btn.className = "cohort-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition";
                }
            });

            if (cohortDataTable) {
                cohortDataTable.draw();
            }
        }

        // Date Presets Helper
        function applyDatePreset(preset) {
            const today = new Date();
            const formatDate = (d) => {
                const year = d.getFullYear();
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };

            const startInput = document.getElementById('start_date_input');
            const endInput = document.getElementById('end_date_input');
            const form = document.getElementById('dateFilterForm');

            if (preset === 'all') {
                startInput.value = '';
                endInput.value = '';
            } else if (preset === 'this_month') {
                const start = new Date(today.getFullYear(), today.getMonth(), 1);
                const end = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                startInput.value = formatDate(start);
                endInput.value = formatDate(end);
            } else if (preset === 'last_30_days') {
                const start = new Date();
                start.setDate(today.getDate() - 30);
                startInput.value = formatDate(start);
                endInput.value = formatDate(today);
            } else if (preset === 'last_6_months') {
                const start = new Date();
                start.setMonth(today.getMonth() - 6);
                startInput.value = formatDate(start);
                endInput.value = formatDate(today);
            } else if (preset === 'this_year') {
                const start = new Date(today.getFullYear(), 0, 1);
                const end = new Date(today.getFullYear(), 11, 31);
                startInput.value = formatDate(start);
                endInput.value = formatDate(end);
            }

            form.submit();
        }

        function exportCurrentCohort() {
            let exportType = 'all';
            if (currentFilterType === 'diabetic') exportType = 'diabetes';
            else if (currentFilterType === 'htn') exportType = 'hypertension';
            else if (currentFilterType === 'obese') exportType = 'obesity';
            else if (currentFilterType === 'infection') exportType = 'infection';
            else if (currentFilterType === 'triad') exportType = 'triad';

            let url = "{{ route('analytics.disease.export') }}?type=" + exportType;
            const startDate = "{{ $startDate }}";
            const endDate = "{{ $endDate }}";
            if (startDate) url += "&start_date=" + encodeURIComponent(startDate);
            if (endDate) url += "&end_date=" + encodeURIComponent(endDate);

            window.location.href = url;
        }

        // Global Chart Reference for Dynamic Switching
        let trendChartInstance = null;
        let currentTrendMode = 'monthly';
        const monthlyData = @json($monthlyTrend);
        const dailyData = @json($dailyTrend);
        const yearlyData = @json($yearlyTrend);

        function determineViewFromDates(startDateStr, endDateStr) {
            if (!startDateStr || !endDateStr) {
                return 'monthly';
            }
            const s = new Date(startDateStr);
            const e = new Date(endDateStr);
            const diffDays = Math.round((e - s) / (1000 * 60 * 60 * 24));

            if (diffDays <= 30) {
                return 'daily';
            } else if (diffDays <= 365) {
                return 'monthly';
            } else {
                return 'yearly';
            }
        }

        function setChartPreset(preset) {
            const today = new Date();
            const formatDate = (d) => {
                const year = d.getFullYear();
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };

            const startInput = document.getElementById('chart_start_input');
            const endInput = document.getElementById('chart_end_input');

            if (preset === 'last_7_days') {
                const start = new Date();
                start.setDate(today.getDate() - 7);
                startInput.value = formatDate(start);
                endInput.value = formatDate(today);
            } else if (preset === 'last_30_days') {
                const start = new Date();
                start.setDate(today.getDate() - 30);
                startInput.value = formatDate(start);
                endInput.value = formatDate(today);
            } else if (preset === 'last_6_months') {
                const start = new Date();
                start.setMonth(today.getMonth() - 6);
                startInput.value = formatDate(start);
                endInput.value = formatDate(today);
            } else if (preset === 'this_year') {
                const start = new Date(today.getFullYear(), 0, 1);
                const end = new Date(today.getFullYear(), 11, 31);
                startInput.value = formatDate(start);
                endInput.value = formatDate(end);
            }
        }

        function applyChartDateRange(e) {
            e.preventDefault();
            const startVal = document.getElementById('chart_start_input').value;
            const endVal = document.getElementById('chart_end_input').value;

            const topStart = document.getElementById('start_date_input');
            const topEnd = document.getElementById('end_date_input');
            if (topStart) topStart.value = startVal;
            if (topEnd) topEnd.value = endVal;

            const form = document.getElementById('dateFilterForm');
            if (form) {
                form.submit();
            } else {
                let url = "{{ route('analytics.disease') }}";
                const params = [];
                if (startVal) params.push('start_date=' + encodeURIComponent(startVal));
                if (endVal) params.push('end_date=' + encodeURIComponent(endVal));
                if (params.length > 0) url += '?' + params.join('&');
                window.location.href = url;
            }
        }

        function renderTrendChart(mode) {
            currentTrendMode = mode;
            const ctxTrend = document.getElementById('monthlyTrendChart');
            if (!ctxTrend) return;

            let dataList = monthlyData;
            if (mode === 'daily') dataList = dailyData;
            else if (mode === 'yearly') dataList = yearlyData;

            let labels = dataList.map(d => d.label);

            if (labels.length === 0) {
                labels = ['No Records in Range'];
            }

            const chartData = {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Unique Patients',
                        data: dataList.length > 0 ? dataList.map(m => m.total_patients) : [0],
                        backgroundColor: '#6366f1',
                        borderRadius: 6
                    },
                    {
                        label: 'Diabetes',
                        data: dataList.length > 0 ? dataList.map(m => m.diabetes_count) : [0],
                        backgroundColor: '#ef4444',
                        borderRadius: 6
                    },
                    {
                        label: 'Hypertension',
                        data: dataList.length > 0 ? dataList.map(m => m.hypertension_count) : [0],
                        backgroundColor: '#f59e0b',
                        borderRadius: 6
                    },
                    {
                        label: 'Obesity',
                        data: dataList.length > 0 ? dataList.map(m => m.obesity_count) : [0],
                        backgroundColor: '#10b981',
                        borderRadius: 6
                    },
                    {
                        label: 'Infection',
                        data: dataList.length > 0 ? dataList.map(m => m.infection_count) : [0],
                        backgroundColor: '#8b5cf6',
                        borderRadius: 6
                    }
                ]
            };

            if (trendChartInstance) {
                trendChartInstance.data = chartData;
                trendChartInstance.update();
            } else {
                trendChartInstance = new Chart(ctxTrend, {
                    type: 'bar',
                    data: chartData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } }
                            },
                            tooltip: {
                                callbacks: {
                                    afterBody: function() {
                                        return 'Grouped by unique patients';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, suggestedMax: 5, ticks: { precision: 0 } }
                        }
                    }
                });
            }
        }

        function switchTrendView(mode) {
            const dailyBtn = document.getElementById('trendViewDailyBtn');
            const monthlyBtn = document.getElementById('trendViewMonthlyBtn');
            const yearlyBtn = document.getElementById('trendViewYearlyBtn');

            [dailyBtn, monthlyBtn, yearlyBtn].forEach(btn => {
                if (btn) btn.className = "px-2.5 py-1 rounded-lg transition text-slate-600 hover:text-slate-900";
            });

            if (mode === 'daily' && dailyBtn) {
                dailyBtn.className = "px-2.5 py-1 rounded-lg transition bg-white text-indigo-600 shadow-sm";
            } else if (mode === 'yearly' && yearlyBtn) {
                yearlyBtn.className = "px-2.5 py-1 rounded-lg transition bg-white text-indigo-600 shadow-sm";
            } else if (monthlyBtn) {
                monthlyBtn.className = "px-2.5 py-1 rounded-lg transition bg-white text-indigo-600 shadow-sm";
            }

            renderTrendChart(mode);
        }

        // Charts Initialization
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Disease Matrix Distribution Doughnut
            const ctxMatrix = document.getElementById('diseaseMatrixChart');
            if (ctxMatrix) {
                new Chart(ctxMatrix, {
                    type: 'doughnut',
                    data: {
                        labels: ['Diabetes', 'Pre-Diabetes', 'Hypertension', 'Pre-HTN', 'Obesity', 'Infection', 'Normals'],
                        datasets: [{
                            data: [
                                {{ $diabetes }},
                                {{ $preDiabetes }},
                                {{ $hypertension }},
                                {{ $preHypertension }},
                                {{ $obese }},
                                {{ $infection }},
                                {{ $normalGlycemic }}
                            ],
                            backgroundColor: [
                                '#ef4444',
                                '#f59e0b',
                                '#dc2626',
                                '#fbbf24',
                                '#ea580c',
                                '#8b5cf6',
                                '#10b981'
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } }
                            }
                        },
                        cutout: '65%'
                    }
                });
            }

            // Chart 2: Auto-detect view mode based on date range difference
            const startDateVal = "{{ $startDate }}";
            const endDateVal = "{{ $endDate }}";
            const initialMode = determineViewFromDates(startDateVal, endDateVal);
            switchTrendView(initialMode);
        });

        // Duration of Diabetes chart (one entry per patient)
        const durData = @json($durationPatients);
        let durChart = null;
        let durCurrent = null;
        const durPalette = ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#0ea5e9', '#ec4899', '#64748b'];

        function durBandDefs(mode) {
            const Y = 12;
            if (mode === 'fine') return [['< 6 mo', 0, 6], ['6-12 mo', 6, 12], ['1-2 yrs', Y, 2 * Y], ['2-5 yrs', 2 * Y, 5 * Y], ['5-10 yrs', 5 * Y, 10 * Y], ['10+ yrs', 10 * Y, Infinity]];
            if (mode === 'decade') return [['0-5 yrs', 0, 5 * Y], ['5-10 yrs', 5 * Y, 10 * Y], ['10-15 yrs', 10 * Y, 15 * Y], ['15-20 yrs', 15 * Y, 20 * Y], ['20+ yrs', 20 * Y, Infinity]];
            return [['< 1 yr', 0, Y], ['1-5 yrs', Y, 5 * Y], ['5-10 yrs', 5 * Y, 10 * Y], ['10-15 yrs', 10 * Y, 15 * Y], ['15+ yrs', 15 * Y, Infinity]];
        }
        const durAvg = a => a.length ? a.reduce((x, y) => x + y, 0) / a.length : 0;
        const durRound = n => Math.round(n * 10) / 10;

        function renderDurationChart() {
            const canvas = document.getElementById('durationChart');
            if (!canvas) return;
            const view = document.getElementById('durView').value;
            const unit = document.getElementById('durUnit').value;
            const type = document.getElementById('durType').value;
            const div = unit === 'years' ? 12 : 1;
            const unitLabel = unit === 'years' ? 'years' : 'months';
            const bands = durBandDefs(document.getElementById('durBands').value);
            const inBand = (p, b) => p.months >= b[1] && p.months < b[2];

            document.getElementById('durEmpty').classList.toggle('hidden', durData.length > 0);
            const avg = durAvg(durData.map(p => p.months)) / div;
            const chip = (k, v) => '<span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">' + k + ': ' + v + '</span>';
            document.getElementById('durSummary').innerHTML = durData.length
                ? chip('Patients', durData.length) + chip('Mean', durRound(avg) + ' ' + unitLabel)
                    + chip('Min', durRound(Math.min(...durData.map(p => p.months)) / div) + ' ' + unitLabel)
                    + chip('Max', durRound(Math.max(...durData.map(p => p.months)) / div) + ' ' + unitLabel)
                : '';

            let labels = [], datasets = [], chartType = type, yTitle = 'Patients', extra = {};
            if (view === 'band') {
                labels = bands.map(b => b[0]);
                datasets = [{ label: 'Patients', data: bands.map(b => durData.filter(p => inBand(p, b)).length), backgroundColor: durPalette[0], borderColor: durPalette[0] }];
            } else if (view === 'gender') {
                labels = bands.map(b => b[0]);
                const genders = [...new Set(durData.map(p => p.gender))];
                datasets = genders.map((g, i) => ({ label: g, data: bands.map(b => durData.filter(p => p.gender === g && inBand(p, b)).length), backgroundColor: durPalette[i % 8], borderColor: durPalette[i % 8] }));
                if (type === 'doughnut') chartType = 'bar';
            } else if (view === 'age') {
                const ageBands = [['< 30', 0, 30], ['30-45', 30, 46], ['46-60', 46, 61], ['60+', 61, 200]];
                labels = ageBands.map(b => b[0]);
                datasets = [{ label: 'Mean duration (' + unitLabel + ')', data: ageBands.map(b => durRound(durAvg(durData.filter(p => p.age !== null && p.age >= b[1] && p.age < b[2]).map(p => p.months)) / div)), backgroundColor: durPalette[1], borderColor: durPalette[1] }];
                yTitle = 'Mean duration (' + unitLabel + ')';
            } else if (view === 'hba1c') {
                labels = bands.map(b => b[0]);
                datasets = [{ label: 'Mean HbA1c (%)', data: bands.map(b => durRound(durAvg(durData.filter(p => inBand(p, b) && p.hba1c !== null).map(p => p.hba1c)))), backgroundColor: durPalette[3], borderColor: durPalette[3] }];
                yTitle = 'Mean HbA1c (%)';
            } else if (view === 'insulin') {
                labels = bands.map(b => b[0]);
                datasets = [
                    { label: 'On insulin', data: bands.map(b => durData.filter(p => inBand(p, b) && p.insulin).length), backgroundColor: durPalette[3], borderColor: durPalette[3] },
                    { label: 'Not on insulin', data: bands.map(b => durData.filter(p => inBand(p, b) && !p.insulin).length), backgroundColor: durPalette[1], borderColor: durPalette[1] }
                ];
                if (type === 'doughnut') chartType = 'bar';
            } else if (view === 'patient') {
                const sorted = [...durData].sort((a, b) => b.months - a.months).slice(0, 40);
                labels = sorted.map(p => p.name);
                datasets = [{ label: 'Duration (' + unitLabel + ')', data: sorted.map(p => durRound(p.months / div)), backgroundColor: durPalette[0], borderColor: durPalette[0] }];
                yTitle = 'Duration (' + unitLabel + ')';
                if (type === 'doughnut') chartType = 'bar';
            } else if (view === 'scatter') {
                chartType = 'scatter';
                datasets = [{ label: 'Patients', data: durData.filter(p => p.hba1c !== null).map(p => ({ x: durRound(p.months / div), y: p.hba1c, name: p.name })), backgroundColor: durPalette[4] }];
                extra = {
                    scales: { x: { title: { display: true, text: 'Duration (' + unitLabel + ')' } }, y: { title: { display: true, text: 'HbA1c (%)' } } },
                    plugins: { tooltip: { callbacks: { label: c => c.raw.name + ': ' + c.raw.x + ' ' + unitLabel + ', HbA1c ' + c.raw.y } } }
                };
            }

            // Patients actually plotted, each with the group they fall into on this graph
            const bandOf = p => (bands.find(b => inBand(p, b)) || [''])[0];
            const ageBandOf = p => p.age === null ? null : (p.age < 30 ? '< 30' : p.age < 46 ? '30-45' : p.age < 61 ? '46-60' : '60+');
            let rows = [];
            if (view === 'band' || view === 'scatter') rows = durData.filter(p => view === 'band' || p.hba1c !== null).map(p => ({ p, group: bandOf(p) }));
            else if (view === 'gender') rows = durData.map(p => ({ p, group: bandOf(p) + ' | ' + p.gender }));
            else if (view === 'age') rows = durData.filter(p => p.age !== null).map(p => ({ p, group: ageBandOf(p) }));
            else if (view === 'hba1c') rows = durData.filter(p => p.hba1c !== null).map(p => ({ p, group: bandOf(p) }));
            else if (view === 'insulin') rows = durData.map(p => ({ p, group: bandOf(p) + ' | ' + (p.insulin ? 'On insulin' : 'Not on insulin') }));
            else if (view === 'patient') rows = [...durData].sort((a, b) => b.months - a.months).slice(0, 40).map((p, i) => ({ p, group: '#' + (i + 1) }));
            const viewSel = document.getElementById('durView'), bandSel = document.getElementById('durBands');
            durCurrent = {
                rows: rows.map(r => ({ record_id: r.p.record_id, group: r.group })),
                labels: view === 'scatter' ? [] : labels,
                datasets: view === 'scatter' ? [] : datasets.map(d => ({ label: d.label, data: d.data })),
                viewLabel: viewSel.options[viewSel.selectedIndex].text,
                bandsLabel: bandSel.options[bandSel.selectedIndex].text,
                unit: unitLabel,
                chartType: chartType
            };

            if (chartType === 'doughnut') {
                datasets = datasets.map(d => ({ ...d, backgroundColor: labels.map((_, i) => durPalette[i % 8]), borderColor: '#fff', borderWidth: 2 }));
            }
            const options = chartType === 'doughnut'
                ? { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
                : Object.assign({
                    responsive: true, maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, title: { display: true, text: yTitle } } },
                    plugins: { legend: { display: datasets.length > 1 } }
                }, extra);

            if (durChart) durChart.destroy();
            durChart = new Chart(canvas, { type: chartType, data: { labels, datasets }, options });
        }
        function exportDurationChart() {
            if (!durCurrent || !durCurrent.rows.length) {
                alert('There are no patients in the current graph to export.');
                return;
            }
            document.getElementById('durExportPayload').value = JSON.stringify(Object.assign({}, durCurrent, {
                startDate: "{{ $startDate }}",
                endDate: "{{ $endDate }}"
            }));
            document.getElementById('durExportForm').submit();
        }
        document.addEventListener('DOMContentLoaded', renderDurationChart);
    </script>
@endsection
