<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientClinicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;


class PatientController extends Controller
{
    public function patientList()
    {
        $records = Patient::with(['latestRecord', 'firstRecord', 'clinicalRecords'])->latest()->get();

        return view('admin.patients.listing', compact('records'));
    }

    public function createPatient()
    {
        return view('admin.patients.patient');
    }

    public function store(Request $request)
    {
        $dateFields = ['record_date', 'insulin_start_date', 'start_insulin_date', 'insulin_stop_date', 'stop_insulin_date'];
        $dateMerges = [];
        foreach ($dateFields as $field) {
            if ($request->has($field) && $request->filled($field)) {
                $dateMerges[$field] = $this->normalizeDateValue($request->input($field));
            }
        }
        if ($request->has('bspp') && $request->filled('bspp')) {
            $dateMerges['bspp'] = $this->normalizeBsppValue($request->input('bspp'));
        }
        if (!empty($dateMerges)) {
            $request->merge($dateMerges);
        }

        $validator = Validator::make($request->all(), [
            'record_date' => 'required|date',
            'patient_name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'gender' => 'nullable|string|max:50',
            'guardian_name' => 'nullable|string|max:255',
            'father_husband_name' => 'nullable|string|max:255',
            'rcdho_grade' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'mobile' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:20',
            'mail' => 'nullable|email|max:255',
            'registration_no' => 'nullable|string|max:50|unique:patients,registration_no',
            'follow_up_reg_no' => 'nullable|string|max:50',

            'has_diabetes' => 'nullable',
            'newly_detected' => 'nullable|string|max:50',
            'diabetes_duration' => 'nullable|string|max:50',
            'duration_of_diabetes' => 'nullable|string|max:50',
            'insuline_brand' => 'nullable|string|max:100',
            'insuline_unit' => 'nullable|string|max:100',
            'insulin_start_date' => 'nullable|date',
            'start_insulin_date' => 'nullable|date',
            'insulin_stop_date' => 'nullable|date',
            'stop_insulin_date' => 'nullable|date',
            'c_peptide' => 'nullable|string|max:100',
            'insulin_antibodies' => 'nullable|string|max:100',
            'mody_biomarkers' => 'nullable|string|max:150',
            'attachment' => 'nullable|file|max:10240',

            'height' => 'nullable|numeric|min:0|max:300',
            'height_cm' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'weight_kg' => 'nullable|numeric|min:0|max:500',
            'bmi' => 'nullable|numeric|min:0|max:100',
            'waist_height_ratio' => 'nullable|numeric|min:0|max:5',
            'bmi_group' => 'nullable|string|max:50',
            'waist' => 'nullable|numeric|min:0|max:300',
            'waist_cm' => 'nullable|numeric|min:0|max:300',
            'hip' => 'nullable|numeric|min:0|max:300',
            'hip_cm' => 'nullable|numeric|min:0|max:300',
            'waist_hip_ratio' => 'nullable|numeric|min:0|max:5',

            'social_class' => 'nullable|string|max:50',
            'income_class' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:100',
            'physical_activity' => 'nullable|string|max:50',
            'diet_type' => 'nullable|string|max:50',
            'veg_nonveg' => 'nullable|string|max:50',

            'htn' => 'nullable|string|max:50',
            'sbp' => 'nullable|numeric|min:0|max:300',
            'dbp' => 'nullable|numeric|min:0|max:200',
            'hb' => 'nullable|string|max:20',
            'hb_percent' => 'nullable|string|max:20',
            'plt' => 'nullable|string|max:20',
            'mcv' => 'nullable|string|max:20',
            'creatinine' => 'nullable|string|max:20',
            'egfr' => 'nullable|string|max:20',
            'acr' => 'nullable|string|max:20',
            'uric_acid' => 'nullable|string|max:20',
            'urine_cast_cell' => 'nullable|string|max:50',
            'sodium' => 'nullable|string|max:20',
            'na_plus' => 'nullable|string|max:20',
            'potassium' => 'nullable|string|max:20',
            'k_plus' => 'nullable|string|max:20',
            'ionized_calcium' => 'nullable|string|max:20',
            'i_calcium' => 'nullable|string|max:20',
            'phosphorus' => 'nullable|string|max:20',
            'sgpt' => 'nullable|string|max:20',
            'sgot' => 'nullable|string|max:20',
            'alkp' => 'nullable|string|max:20',
            'hiv' => 'nullable|string|max:50',
            'hbsag' => 'nullable|string|max:50',
            'hcv' => 'nullable|string|max:50',
            'fib_score' => 'nullable|string|max:20',
            'fib_scan' => 'nullable|string|max:50',
            'median_stiffness' => 'nullable|string|max:50',
            'usg' => 'nullable|string|max:500',
            'chol' => 'nullable|string|max:20',
            'cholesterol' => 'nullable|string|max:20',
            'tg' => 'nullable|string|max:20',
            'triglycerides' => 'nullable|string|max:20',
            'hdl' => 'nullable|string|max:20',
            'ldl' => 'nullable|string|max:20',
            'bsf' => 'nullable|string|max:20',
            'bspp' => ['nullable', 'string', 'max:50', 'regex:/^\d+(\.\d+)?(\s*\([rR]\))?$/'],
            'hba1c' => 'nullable|string|max:20',
            'tsh' => 'nullable|string|max:20',
            't3' => 'nullable|string|max:20',
            't4' => 'nullable|string|max:20',
            'vitamin_d25' => 'nullable|string|max:20',
            'vitamin_b12' => 'nullable|string|max:20',
            's_cortisol' => 'nullable|string|max:20',
            'cortisol' => 'nullable|string|max:20',
            'dex_skip_test' => 'nullable|string|max:100',
            'dex_suppression_test' => 'nullable|string|max:100',
            'temprature' => 'nullable|numeric|between:0,150',
            'temperature' => 'nullable|numeric|between:0,150',
            'ophthalmic_ex' => 'nullable|string|max:500',
            'ophthalmic_exam' => 'nullable|string|max:500',
            'foot_ev' => 'nullable|string|max:500',
            'foot_exam' => 'nullable|string|max:500',
            'car_echo_ev' => 'nullable|string|max:500',
            'echo_exam' => 'nullable|string|max:500',
        ], [
            'bspp.regex' => 'The BSPP value must be a valid number (e.g. 140, 45.56) or number with (R) (e.g. 45.56 (R)).',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $diabetes = "Normal";
        $hypertension = "Normal";
        $infection = "Normal";
        $obesity = "Normal";

        $hba1c = $request->hba1c;
        $bsf = $request->bsf ?? $request->fbs;
        $bspp = $request->bspp ?? $request->rbs;

        $bsppNum = null;
        if (!empty($bspp)) {
            if (preg_match('/^(\d+(?:\.\d+)?)/', trim((string)$bspp), $m)) {
                $bsppNum = (float)$m[1];
            }
        }

        if (
            $request->has_diabetes ||
            $request->newly_detected === 'Yes' ||
            ($request->filled('hba1c') && (float)$hba1c >= 6.5) ||
            ($request->filled('bsf') && (float)$bsf >= 126) ||
            ($request->filled('fbs') && (float)$bsf >= 126) ||
            ($bsppNum !== null && $bsppNum >= 200) ||
            ($request->filled('rbs') && $bsppNum !== null && $bsppNum >= 200)
        ) {
            $diabetes = "Diabetes";
        }

        if (
            $request->htn === 'Yes' ||
            ($request->filled('sbp') && (float)$request->sbp >= 130) ||
            ($request->filled('dbp') && (float)$request->dbp >= 90)
        ) {
            $hypertension = "Hypertension";
        }

        $temperatureVal = $request->temprature ?? $request->temperature;
        if (
            ($request->filled('temprature') && (float)$temperatureVal >= 99.4) ||
            ($request->filled('temperature') && (float)$temperatureVal >= 99.4) ||
            ($request->filled('wbc') && (float)$request->wbc > 11000) ||
            ($request->filled('crp') && (float)$request->crp > 10)
        ) {
            $infection = "Infection";
        }

        $waistVal = $request->waist ?? $request->waist_cm;
        if (
            ($request->filled('bmi') && (float)$request->bmi >= 25) ||
            ($request->gender === 'Male' && !empty($waistVal) && (float)$waistVal > 90) ||
            ($request->gender === 'Female' && !empty($waistVal) && (float)$waistVal > 80)
        ) {
            $obesity = "Obesity";
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $attachmentPath = $file->storeAs('patient-attachments', $filename, 'public');
        }

        $registrationNo = $request->registration_no;
        if (empty($registrationNo)) {
            $nextId = (Patient::max('id') ?? 0) + 1;
            $registrationNo = 'REG-' . date('Y') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        }

        $patient = Patient::create([
            'record_date' => $request->record_date,
            'patient_name' => $request->patient_name,
            'age' => $request->age,
            'gender' => $request->gender,
            'father_husband_name' => $request->guardian_name ?? $request->father_husband_name,
            'rcdho_grade' => $request->rcdho_grade,
            'address' => $request->address,
            'mobile_no' => $request->mobile ?? $request->mobile_no,
            'mail' => $request->mail,
            'registration_no' => $registrationNo,
            'follow_up_reg_no' => $request->filled('follow_up_reg_no') ? trim($request->follow_up_reg_no) : null,
        ]);

        PatientClinicalRecord::create([
            "patient_id" => $patient->id,
            "record_date" => $request->record_date ?? date('Y-m-d'),
            'newly_detected' => $request->newly_detected,
            'duration_of_diabetes' => $request->diabetes_duration ?? $request->duration_of_diabetes,
            'insuline_brand' => $request->insuline_brand,
            'insuline_unit' => $request->insuline_unit,
            'start_insulin_date' => $request->insulin_start_date ?? $request->start_insulin_date,
            'stop_insulin_date' => $request->insulin_stop_date ?? $request->stop_insulin_date,
            'c_peptide' => $request->c_peptide,
            'insulin_antibodies' => $request->insulin_antibodies,
            'mody_biomarkers' => $request->mody_biomarkers,
            'attachment' => $attachmentPath,
            'height_cm' => $request->height ?? $request->height_cm,
            'weight_kg' => $request->weight ?? $request->weight_kg,
            'bmi' => $request->bmi,
            'temprature' => $request->temprature ?? $request->temperature,
            'waist_height_ratio' => $request->waist_height_ratio,
            'bmi_group' => $request->bmi_group,
            'waist_cm' => $request->waist ?? $request->waist_cm,
            'hip_cm' => $request->hip ?? $request->hip_cm,
            'waist_hip_ratio' => $request->waist_hip_ratio,
            'social_class' => $request->social_class,
            'income_class' => $request->income_class,
            'education' => $request->education,
            'physical_activity' => $request->physical_activity,
            'veg_nonveg' => $request->veg_nonveg ?? $request->diet_type,
            'htn' => $request->htn,
            'sbp' => $request->sbp,
            'dbp' => $request->dbp,
            'hb_percent' => $request->hb ?? $request->hb_percent,
            'plt' => $request->plt,
            'mcv' => $request->mcv,
            'creatinine' => $request->creatinine,
            'egfr' => $request->egfr,
            'acr' => $request->acr,
            'uric_acid' => $request->uric_acid,
            'urine_cast_cell' => $request->urine_cast_cell,
            'na_plus' => $request->sodium ?? $request->na_plus,
            'k_plus' => $request->potassium ?? $request->k_plus,
            'i_calcium' => $request->ionized_calcium ?? $request->i_calcium,
            'phosphorus' => $request->phosphorus,
            'sgpt' => $request->sgpt,
            'sgot' => $request->sgot,
            'alkp' => $request->alkp,
            'hiv' => $request->hiv,
            'hbsag' => $request->hbsag,
            'hcv' => $request->hcv,
            'fib_score' => $request->fib_score,
            'fib_scan' => $request->fib_scan,
            'median_stiffness' => $request->median_stiffness,
            'usg' => $request->usg,
            'chol' => $request->cholesterol ?? $request->chol,
            'tg' => $request->triglycerides ?? $request->tg,
            'hdl' => $request->hdl,
            'ldl' => $request->ldl,
            'bsf' => $request->bsf,
            'bspp' => $request->bspp,
            'hba1c' => $request->hba1c,
            'tsh' => $request->tsh,
            't3' => $request->t3,
            't4' => $request->t4,
            'vitamin_d25' => $request->vitamin_d25,
            'vitamin_b12' => $request->vitamin_b12,
            's_cortisol' => $request->cortisol ?? $request->s_cortisol,
            'dex_skip_test' => $request->dex_suppression_test ?? $request->dex_skip_test,
            'ophthalmic_ex' => $request->ophthalmic_exam ?? $request->ophthalmic_ex,
            'foot_ev' => $request->foot_exam ?? $request->foot_ev,
            'car_echo_ev' => $request->echo_exam ?? $request->car_echo_ev,
            'diabetes' => $diabetes,
            'hypertension' => $hypertension,
            'obesity' => $obesity,
            'infection' => $infection,
        ]);

        return redirect()->route("list.patient")
            ->with('success', 'Patient clinical record created successfully!');
    }


    public function show(Request $request, $id)
    {
        $patient = Patient::with(['latestRecord', 'clinicalRecords'])->find($id);
        if ($patient) {
            $allRecords = $patient->clinicalRecords()->orderByRaw('COALESCE(record_date, created_at) DESC')->orderBy('id', 'desc')->get();
            if ($request->filled('record_id')) {
                $record = $allRecords->firstWhere('id', $request->record_id);
            }
            if (!isset($record) || !$record) {
                $record = $allRecords->first();
            }
            if (!$record) {
                $record = new PatientClinicalRecord(['patient_id' => $patient->id]);
                $record->setRelation('patient', $patient);
            }
        } else {
            $record = PatientClinicalRecord::with(['patient'])->findOrFail($id);
            $patient = $record->patient ?? Patient::findOrFail($record->patient_id);
            $allRecords = PatientClinicalRecord::where('patient_id', $record->patient_id)
                ->orderByRaw('COALESCE(record_date, created_at) DESC')
                ->orderBy('id', 'desc')
                ->get();
        }

        return view('admin.patients.show', compact('record', 'patient', 'allRecords'));
    }


    public function edit(Request $request, $id)
    {
        $patient = Patient::with(['clinicalRecords'])->find($id);
        if ($patient) {
            $allRecords = $patient->clinicalRecords()->orderByRaw('COALESCE(record_date, created_at) DESC')->orderBy('id', 'desc')->get();
            if ($request->filled('record_id')) {
                $record = $allRecords->firstWhere('id', $request->record_id);
            }
            if (!isset($record) || !$record) {
                $record = $allRecords->first();
            }
            if (!$record) {
                $record = new PatientClinicalRecord(['patient_id' => $patient->id]);
                $record->setRelation('patient', $patient);
            }
        } else {
            $record = PatientClinicalRecord::with(['patient'])->findOrFail($id);
            $patient = $record->patient ?? Patient::findOrFail($record->patient_id);
            $allRecords = $patient->clinicalRecords()->orderByRaw('COALESCE(record_date, created_at) DESC')->orderBy('id', 'desc')->get();
        }

        return view('admin.patients.edit', compact('record', 'patient', 'allRecords'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            $record = PatientClinicalRecord::with(['patient'])->findOrFail($id);
            $patient = $record->patient ?? Patient::findOrFail($record->patient_id);
        } else {
            if ($request->filled('record_id') && $request->record_id > 0) {
                $record = PatientClinicalRecord::where('patient_id', $patient->id)->where('id', $request->record_id)->first();
            } else {
                $record = PatientClinicalRecord::where('patient_id', $patient->id)->latest('id')->first();
            }
        }

        if (!$record) {
            $record = new PatientClinicalRecord(['patient_id' => $patient->id]);
        }

        $regNoRules = ['nullable', 'string', 'max:50'];
        if ($request->filled('registration_no') && trim((string)$request->registration_no) !== trim((string)$patient->registration_no)) {
            $regNoRules[] = Rule::unique('patients', 'registration_no')->ignore($patient->id);
        }

        $dateFields = ['record_date', 'insulin_start_date', 'start_insulin_date', 'insulin_stop_date', 'stop_insulin_date'];
        $dateMerges = [];
        foreach ($dateFields as $field) {
            if ($request->has($field) && $request->filled($field)) {
                $dateMerges[$field] = $this->normalizeDateValue($request->input($field));
            }
        }
        if ($request->has('bspp') && $request->filled('bspp')) {
            $dateMerges['bspp'] = $this->normalizeBsppValue($request->input('bspp'));
        }
        if (!empty($dateMerges)) {
            $request->merge($dateMerges);
        }

        $validator = Validator::make($request->all(), [
            'record_date' => 'required|date',
            'patient_name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'gender' => 'nullable|string|max:50',
            'guardian_name' => 'nullable|string|max:255',
            'father_husband_name' => 'nullable|string|max:255',
            'rcdho_grade' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'mobile' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:20',
            'mail' => 'nullable|email|max:255',

            'registration_no' => $regNoRules,
            'follow_up_reg_no' => 'nullable|string|max:50',

            'has_diabetes' => 'nullable',
            'newly_detected' => 'nullable|string|max:50',
            'diabetes_duration' => 'nullable|string|max:50',
            'duration_of_diabetes' => 'nullable|string|max:50',
            'insuline_brand' => 'nullable|string|max:100',
            'insuline_unit' => 'nullable|string|max:100',
            'insulin_start_date' => 'nullable|date',
            'start_insulin_date' => 'nullable|date',
            'insulin_stop_date' => 'nullable|date',
            'stop_insulin_date' => 'nullable|date',
            'c_peptide' => 'nullable|string|max:100',
            'insulin_antibodies' => 'nullable|string|max:100',
            'mody_biomarkers' => 'nullable|string|max:150',
            'attachment' => 'nullable|file|max:10240',

            'height' => 'nullable|numeric|min:0|max:300',
            'height_cm' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'weight_kg' => 'nullable|numeric|min:0|max:500',
            'bmi' => 'nullable|numeric|min:0|max:100',
            'waist_height_ratio' => 'nullable|numeric|min:0|max:5',
            'bmi_group' => 'nullable|string|max:50',
            'waist' => 'nullable|numeric|min:0|max:300',
            'waist_cm' => 'nullable|numeric|min:0|max:300',
            'hip' => 'nullable|numeric|min:0|max:300',
            'hip_cm' => 'nullable|numeric|min:0|max:300',
            'waist_hip_ratio' => 'nullable|numeric|min:0|max:5',

            'social_class' => 'nullable|string|max:50',
            'income_class' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:100',
            'physical_activity' => 'nullable|string|max:50',
            'diet_type' => 'nullable|string|max:50',
            'veg_nonveg' => 'nullable|string|max:50',

            'htn' => 'nullable|string|max:50',
            'sbp' => 'nullable|numeric|min:0|max:300',
            'dbp' => 'nullable|numeric|min:0|max:200',
            'hb' => 'nullable|string|max:20',
            'hb_percent' => 'nullable|string|max:20',
            'plt' => 'nullable|string|max:20',
            'mcv' => 'nullable|string|max:20',
            'creatinine' => 'nullable|string|max:20',
            'egfr' => 'nullable|string|max:20',
            'acr' => 'nullable|string|max:20',
            'uric_acid' => 'nullable|string|max:20',
            'urine_cast_cell' => 'nullable|string|max:50',
            'sodium' => 'nullable|string|max:20',
            'na_plus' => 'nullable|string|max:20',
            'potassium' => 'nullable|string|max:20',
            'k_plus' => 'nullable|string|max:20',
            'ionized_calcium' => 'nullable|string|max:20',
            'i_calcium' => 'nullable|string|max:20',
            'phosphorus' => 'nullable|string|max:20',
            'sgpt' => 'nullable|string|max:20',
            'sgot' => 'nullable|string|max:20',
            'alkp' => 'nullable|string|max:20',
            'hiv' => 'nullable|string|max:50',
            'hbsag' => 'nullable|string|max:50',
            'hcv' => 'nullable|string|max:50',
            'fib_score' => 'nullable|string|max:20',
            'fib_scan' => 'nullable|string|max:50',
            'median_stiffness' => 'nullable|string|max:50',
            'usg' => 'nullable|string|max:500',
            'chol' => 'nullable|string|max:20',
            'cholesterol' => 'nullable|string|max:20',
            'tg' => 'nullable|string|max:20',
            'triglycerides' => 'nullable|string|max:20',
            'hdl' => 'nullable|string|max:20',
            'ldl' => 'nullable|string|max:20',
            'bsf' => 'nullable|string|max:20',
            'bspp' => ['nullable', 'string', 'max:50', 'regex:/^\d+(\.\d+)?(\s*\([rR]\))?$/'],
            'hba1c' => 'nullable|string|max:20',
            'tsh' => 'nullable|string|max:20',
            't3' => 'nullable|string|max:20',
            't4' => 'nullable|string|max:20',
            'vitamin_d25' => 'nullable|string|max:20',
            'vitamin_b12' => 'nullable|string|max:20',
            's_cortisol' => 'nullable|string|max:20',
            'cortisol' => 'nullable|string|max:20',
            'dex_skip_test' => 'nullable|string|max:100',
            'dex_suppression_test' => 'nullable|string|max:100',
            'temprature' => 'nullable|numeric|between:0,150',
            'temperature' => 'nullable|numeric|between:0,150',
            'ophthalmic_ex' => 'nullable|string|max:500',
            'ophthalmic_exam' => 'nullable|string|max:500',
            'foot_ev' => 'nullable|string|max:500',
            'foot_exam' => 'nullable|string|max:500',
            'car_echo_ev' => 'nullable|string|max:500',
            'echo_exam' => 'nullable|string|max:500',
        ], [
            'bspp.regex' => 'The BSPP value must be a valid number (e.g. 140, 45.56) or number with (R) (e.g. 45.56 (R)).',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $diabetes = "Normal";
        $hypertension = "Normal";
        $infection = "Normal";
        $obesity = "Normal";

        $hba1c = $request->hba1c;
        $bsf = $request->bsf ?? $request->fbs;
        $bspp = $request->bspp ?? $request->rbs;

        $bsppNum = null;
        if (!empty($bspp)) {
            if (preg_match('/^(\d+(?:\.\d+)?)/', trim((string)$bspp), $m)) {
                $bsppNum = (float)$m[1];
            }
        }

        if (
            $request->has_diabetes ||
            $request->newly_detected === 'Yes' ||
            ($request->filled('hba1c') && (float)$hba1c >= 6.5) ||
            ($request->filled('bsf') && (float)$bsf >= 126) ||
            ($request->filled('fbs') && (float)$bsf >= 126) ||
            ($bsppNum !== null && $bsppNum >= 200) ||
            ($request->filled('rbs') && $bsppNum !== null && $bsppNum >= 200)
        ) {
            $diabetes = "Diabetes";
        }

        if (
            $request->htn === 'Yes' ||
            ($request->filled('sbp') && (float)$request->sbp >= 130) ||
            ($request->filled('dbp') && (float)$request->dbp >= 90)
        ) {
            $hypertension = "Hypertension";
        }

        $temperatureVal = $request->temprature ?? $request->temperature;
        if (
            ($request->filled('temprature') && (float)$temperatureVal >= 99.4) ||
            ($request->filled('temperature') && (float)$temperatureVal >= 99.4) ||
            ($request->filled('wbc') && (float)$request->wbc > 11000) ||
            ($request->filled('crp') && (float)$request->crp > 10)
        ) {
            $infection = "Infection";
        }

        $waistVal = $request->waist ?? $request->waist_cm;
        $genderVal = $request->gender ?? $patient->gender ?? null;
        if (
            ($request->filled('bmi') && (float)$request->bmi >= 25) ||
            ($genderVal === 'Male' && !empty($waistVal) && (float)$waistVal > 90) ||
            ($genderVal === 'Female' && !empty($waistVal) && (float)$waistVal > 80)
        ) {
            $obesity = "Obesity";
        }

        $attachmentPath = $record?->attachment;

        if ($request->hasFile('attachment')) {
            if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }

            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $attachmentPath = $file->storeAs('patient-attachments', $filename, 'public');
        }

        $registrationNo = $request->filled('registration_no') ? trim($request->registration_no) : $patient->registration_no;
        if (empty($registrationNo)) {
            $currentYear = date('Y');
            $latestPatient = Patient::whereYear('created_at', $currentYear)
                ->where('registration_no', 'like', "REG-{$currentYear}-%")
                ->orderBy('id', 'desc')
                ->first();

            $nextSequence = 1;
            if ($latestPatient && preg_match('/REG-\d{4}-(\d+)/', $latestPatient->registration_no, $matches)) {
                $nextSequence = (int)$matches[1] + 1;
            }

            $registrationNo = sprintf("REG-%s-%03d", $currentYear, $nextSequence);
        }

        $patient->update([
            'record_date' => $request->record_date,
            'patient_name' => $request->patient_name,
            'age' => $request->age,
            'gender' => $request->gender,
            'father_husband_name' => $request->guardian_name ?? $request->father_husband_name,
            'rcdho_grade' => $request->rcdho_grade,
            'address' => $request->address,
            'mobile_no' => $request->mobile ?? $request->mobile_no,
            'mail' => $request->mail,
            'registration_no' => $registrationNo,
            'follow_up_reg_no' => $request->filled('follow_up_reg_no') ? trim($request->follow_up_reg_no) : null,
        ]);

        $matchAttributes = ['patient_id' => $patient->id];
        if (!empty($record?->id)) {
            $matchAttributes['id'] = $record->id;
        }

        $clinicalRecord = PatientClinicalRecord::updateOrCreate(
            $matchAttributes,
            [
                'record_date' => $request->record_date ?? date('Y-m-d'),
                'newly_detected' => $request->newly_detected,
                'duration_of_diabetes' => $request->diabetes_duration ?? $request->duration_of_diabetes,
                'insuline_brand' => $request->insuline_brand,
                'insuline_unit' => $request->insuline_unit,
                'start_insulin_date' => $request->insulin_start_date ?? $request->start_insulin_date,
                'stop_insulin_date' => $request->insulin_stop_date ?? $request->stop_insulin_date,
                'c_peptide' => $request->c_peptide,
                'insulin_antibodies' => $request->insulin_antibodies,
                'mody_biomarkers' => $request->mody_biomarkers,
                'attachment' => $attachmentPath,
                'height_cm' => $request->height ?? $request->height_cm,
                'weight_kg' => $request->weight ?? $request->weight_kg,
                'bmi' => $request->bmi,
                'temprature' => $request->temprature ?? $request->temperature,
                'waist_height_ratio' => $request->waist_height_ratio,
                'bmi_group' => $request->bmi_group,
                'waist_cm' => $request->waist ?? $request->waist_cm,
                'hip_cm' => $request->hip ?? $request->hip_cm,
                'waist_hip_ratio' => $request->waist_hip_ratio,
                'social_class' => $request->social_class,
                'income_class' => $request->income_class,
                'education' => $request->education,
                'physical_activity' => $request->physical_activity,
                'veg_nonveg' => $request->veg_nonveg ?? $request->diet_type,
                'htn' => $request->htn,
                'sbp' => $request->sbp,
                'dbp' => $request->dbp,
                'hb_percent' => $request->hb ?? $request->hb_percent,
                'plt' => $request->plt,
                'mcv' => $request->mcv,
                'creatinine' => $request->creatinine,
                'egfr' => $request->egfr,
                'acr' => $request->acr,
                'uric_acid' => $request->uric_acid,
                'urine_cast_cell' => $request->urine_cast_cell,
                'na_plus' => $request->sodium ?? $request->na_plus,
                'k_plus' => $request->potassium ?? $request->k_plus,
                'i_calcium' => $request->ionized_calcium ?? $request->i_calcium,
                'phosphorus' => $request->phosphorus,
                'sgpt' => $request->sgpt,
                'sgot' => $request->sgot,
                'alkp' => $request->alkp,
                'hiv' => $request->hiv,
                'hbsag' => $request->hbsag,
                'hcv' => $request->hcv,
                'fib_score' => $request->fib_score,
                'fib_scan' => $request->fib_scan,
                'median_stiffness' => $request->median_stiffness,
                'usg' => $request->usg,
                'chol' => $request->cholesterol ?? $request->chol,
                'tg' => $request->triglycerides ?? $request->tg,
                'hdl' => $request->hdl,
                'ldl' => $request->ldl,
                'bsf' => $request->bsf,
                'bspp' => $request->bspp,
                'hba1c' => $request->hba1c,
                'tsh' => $request->tsh,
                't3' => $request->t3,
                't4' => $request->t4,
                'vitamin_d25' => $request->vitamin_d25,
                'vitamin_b12' => $request->vitamin_b12,
                's_cortisol' => $request->cortisol ?? $request->s_cortisol,
                'dex_skip_test' => $request->dex_suppression_test ?? $request->dex_skip_test,
                'ophthalmic_ex' => $request->ophthalmic_exam ?? $request->ophthalmic_ex,
                'foot_ev' => $request->foot_exam ?? $request->foot_ev,
                'car_echo_ev' => $request->echo_exam ?? $request->car_echo_ev,
                'diabetes' => $diabetes,
                'hypertension' => $hypertension,
                'obesity' => $obesity,
                'infection' => $infection,
            ]
        );

        if ($request->filled('record_date') && $clinicalRecord) {
            $timeStr = $clinicalRecord->created_at ? $clinicalRecord->created_at->format('H:i:s') : now()->format('H:i:s');
            $clinicalRecord->created_at = \Carbon\Carbon::parse($request->record_date . ' ' . $timeStr);
            $clinicalRecord->save();
        }

        return redirect()->route('list.patient')
            ->with('success', 'Patient clinical record updated successfully.');
    }
    public function destroy($id)
    {
        $patient = Patient::find($id);
        if ($patient) {
            foreach ($patient->clinicalRecords as $rec) {
                if ($rec->attachment) {
                    Storage::disk('public')->delete($rec->attachment);
                }
                $rec->delete();
            }
            $patient->delete();
            return redirect()->route('list.patient')
                ->with('success', 'Patient and all clinical records deleted successfully!');
        }

        $record = PatientClinicalRecord::findOrFail($id);
        if ($record->attachment) {
            Storage::disk('public')->delete($record->attachment);
        }

        $record->delete();
        return redirect()->route('list.patient')
            ->with('success', 'Patient clinical record deleted successfully!');
    }


    public function search(Request $request)
    {
        $query = PatientClinicalRecord::query();

        if ($request->filled('patient_name')) {
            $query->where('patient_name', 'like', '%' . $request->patient_name . '%');
        }

        if ($request->filled('registration_no')) {
            $query->where('registration_no', 'like', '%' . $request->registration_no . '%');
        }

        if ($request->filled('mobile_no')) {
            $query->where('mobile_no', 'like', '%' . $request->mobile_no . '%');
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('record_date', [$request->from_date, $request->to_date]);
        }

        $records = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.patients.listing', compact('records'));
    }



    public function addnewReport(Request $request, $id)
    {
        if ($request->filled('patient_id')) {
            $patient = Patient::find($request->patient_id);
            if ($patient) {
                $data = $patient->latestRecord ?? $patient->clinicalRecords()->latest('id')->first();
                if (!$data) {
                    $data = new PatientClinicalRecord(['patient_id' => $patient->id]);
                    $data->setRelation('patient', $patient);
                }
                return view('admin.patients.secreport', compact('data'));
            }
        }

        $patient = Patient::find($id);
        if ($patient) {
            $data = $patient->latestRecord ?? $patient->clinicalRecords()->latest('id')->first();
            if (!$data) {
                $data = new PatientClinicalRecord(['patient_id' => $patient->id]);
                $data->setRelation('patient', $patient);
            }
        } else {
            $data = PatientClinicalRecord::with(['patient'])->findOrFail($id);
        }

        return view('admin.patients.secreport', compact('data'));
    }

    public function createNewRecord(Request $request, $id)
    {
        $dateFields = ['record_date', 'insulin_start_date', 'start_insulin_date', 'insulin_stop_date', 'stop_insulin_date'];
        $dateMerges = [];
        foreach ($dateFields as $field) {
            if ($request->has($field) && $request->filled($field)) {
                $dateMerges[$field] = $this->normalizeDateValue($request->input($field));
            }
        }
        if ($request->has('bspp') && $request->filled('bspp')) {
            $dateMerges['bspp'] = $this->normalizeBsppValue($request->input('bspp'));
        }
        if (!empty($dateMerges)) {
            $request->merge($dateMerges);
        }

        $request->validate([
            'record_date' => 'nullable|date',
            'patient_name' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'gender' => 'nullable|string|max:50',
            'guardian_name' => 'nullable|string|max:255',
            'father_husband_name' => 'nullable|string|max:255',
            'rcdho_grade' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'mobile' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:20',
            'mail' => 'nullable|email|max:255',
            'registration_no' => 'nullable|string|max:50',
            'follow_up_reg_no' => 'nullable|string|max:50',
            'has_diabetes' => 'nullable',
            'newly_detected' => 'nullable|string|max:50',
            'diabetes_duration' => 'nullable|string|max:50',
            'duration_of_diabetes' => 'nullable|string|max:50',
            'insuline_brand' => 'nullable|string|max:100',
            'insuline_unit' => 'nullable|string|max:100',
            'insulin_start_date' => 'nullable|date',
            'start_insulin_date' => 'nullable|date',
            'insulin_stop_date' => 'nullable|date',
            'stop_insulin_date' => 'nullable|date',
            'c_peptide' => 'nullable|string|max:100',
            'insulin_antibodies' => 'nullable|string|max:100',
            'mody_biomarkers' => 'nullable|string|max:150',
            'attachment' => 'nullable|file|max:10240',

            'height' => 'nullable|numeric|min:0|max:300',
            'height_cm' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'weight_kg' => 'nullable|numeric|min:0|max:500',
            'bmi' => 'nullable|numeric|min:0|max:100',
            'waist_height_ratio' => 'nullable|numeric|min:0|max:5',
            'bmi_group' => 'nullable|string|max:50',
            'waist' => 'nullable|numeric|min:0|max:300',
            'waist_cm' => 'nullable|numeric|min:0|max:300',
            'hip' => 'nullable|numeric|min:0|max:300',
            'hip_cm' => 'nullable|numeric|min:0|max:300',
            'waist_hip_ratio' => 'nullable|numeric|min:0|max:5',

            'social_class' => 'nullable|string|max:50',
            'income_class' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:100',
            'physical_activity' => 'nullable|string|max:50',
            'diet_type' => 'nullable|string|max:50',
            'veg_nonveg' => 'nullable|string|max:50',

            'htn' => 'nullable|string|max:50',
            'sbp' => 'nullable|numeric|min:0|max:300',
            'dbp' => 'nullable|numeric|min:0|max:200',
            'hb' => 'nullable|string|max:20',
            'hb_percent' => 'nullable|string|max:20',
            'plt' => 'nullable|string|max:20',
            'mcv' => 'nullable|string|max:20',
            'creatinine' => 'nullable|string|max:20',
            'egfr' => 'nullable|string|max:20',
            'acr' => 'nullable|string|max:20',
            'uric_acid' => 'nullable|string|max:20',
            'urine_cast_cell' => 'nullable|string|max:50',
            'sodium' => 'nullable|string|max:20',
            'na_plus' => 'nullable|string|max:20',
            'potassium' => 'nullable|string|max:20',
            'k_plus' => 'nullable|string|max:20',
            'ionized_calcium' => 'nullable|string|max:20',
            'i_calcium' => 'nullable|string|max:20',
            'phosphorus' => 'nullable|string|max:20',
            'sgpt' => 'nullable|string|max:20',
            'sgot' => 'nullable|string|max:20',
            'alkp' => 'nullable|string|max:20',
            'hiv' => 'nullable|string|max:50',
            'hbsag' => 'nullable|string|max:50',
            'hcv' => 'nullable|string|max:50',
            'fib_score' => 'nullable|string|max:20',
            'fib_scan' => 'nullable|string|max:50',
            'median_stiffness' => 'nullable|string|max:50',
            'usg' => 'nullable|string|max:500',
            'chol' => 'nullable|string|max:20',
            'cholesterol' => 'nullable|string|max:20',
            'tg' => 'nullable|string|max:20',
            'triglycerides' => 'nullable|string|max:20',
            'hdl' => 'nullable|string|max:20',
            'ldl' => 'nullable|string|max:20',
            'bsf' => 'nullable|string|max:20',
            'bspp' => ['nullable', 'string', 'max:50', 'regex:/^\d+(\.\d+)?(\s*\([rR]\))?$/'],
            'hba1c' => 'nullable|string|max:20',
            'tsh' => 'nullable|string|max:20',
            't3' => 'nullable|string|max:20',
            't4' => 'nullable|string|max:20',
            'vitamin_d25' => 'nullable|string|max:20',
            'vitamin_b12' => 'nullable|string|max:20',
            's_cortisol' => 'nullable|string|max:20',
            'cortisol' => 'nullable|string|max:20',
            'dex_skip_test' => 'nullable|string|max:100',
            'dex_suppression_test' => 'nullable|string|max:100',
            'temprature' => 'nullable|numeric|between:0,150',
            'temperature' => 'nullable|numeric|between:0,150',
            'ophthalmic_ex' => 'nullable|string|max:500',
            'ophthalmic_exam' => 'nullable|string|max:500',
            'foot_ev' => 'nullable|string|max:500',
            'foot_exam' => 'nullable|string|max:500',
            'car_echo_ev' => 'nullable|string|max:500',
            'echo_exam' => 'nullable|string|max:500',
            'follow_up_reg_no' => 'nullable|string|max:50',
        ], [
            'bspp.regex' => 'The BSPP value must be a valid number (e.g. 140, 45.56) or number with (R) (e.g. 45.56 (R)).',
        ]);

        $patientId = $request->patient_id;
        $patient = null;
        if (!$patientId) {
            $patient = Patient::find($id);
            if ($patient) {
                $patientId = $patient->id;
            } else {
                $rec = PatientClinicalRecord::find($id);
                $patientId = $rec?->patient_id;
                $patient = $rec?->patient;
            }
        } else {
            $patient = Patient::find($patientId);
        }

        if ($patient) {
            $patientUpdates = [];
            if ($request->filled('patient_name')) {
                $patientUpdates['patient_name'] = $request->patient_name;
            }
            if ($request->filled('age')) {
                $patientUpdates['age'] = $request->age;
            }
            if ($request->filled('gender')) {
                $patientUpdates['gender'] = $request->gender;
            }
            if ($request->has('guardian_name') || $request->has('father_husband_name')) {
                $patientUpdates['father_husband_name'] = $request->guardian_name ?? $request->father_husband_name;
            }
            if ($request->filled('rcdho_grade')) {
                $patientUpdates['rcdho_grade'] = $request->rcdho_grade;
            }
            if ($request->has('address')) {
                $patientUpdates['address'] = $request->address;
            }
            if ($request->has('mobile') || $request->has('mobile_no')) {
                $patientUpdates['mobile_no'] = $request->mobile ?? $request->mobile_no;
            }
            if ($request->has('mail')) {
                $patientUpdates['mail'] = $request->mail;
            }
            if ($request->filled('registration_no')) {
                $patientUpdates['registration_no'] = trim($request->registration_no);
            }
            if ($request->has('follow_up_reg_no')) {
                $patientUpdates['follow_up_reg_no'] = trim($request->follow_up_reg_no);
            }
            if (!empty($patientUpdates)) {
                $patient->update($patientUpdates);
            }
        }

        $diabetes = "Normal";
        $hypertension = "Normal";
        $infection = "Normal";
        $obesity = "Normal";

        $hba1c = $request->hba1c;
        $bsf = $request->bsf ?? $request->fbs;
        $bspp = $request->bspp ?? $request->rbs;

        $bsppNum = null;
        if (!empty($bspp)) {
            if (preg_match('/^(\d+(?:\.\d+)?)/', trim((string)$bspp), $m)) {
                $bsppNum = (float)$m[1];
            }
        }

        if (
            $request->has_diabetes ||
            $request->newly_detected === 'Yes' ||
            ($request->filled('hba1c') && (float)$hba1c >= 6.5) ||
            ($request->filled('bsf') && (float)$bsf >= 126) ||
            ($request->filled('fbs') && (float)$bsf >= 126) ||
            ($bsppNum !== null && $bsppNum >= 200) ||
            ($request->filled('rbs') && $bsppNum !== null && $bsppNum >= 200)
        ) {
            $diabetes = "Diabetes";
        }

        if (
            $request->htn === 'Yes' ||
            ($request->filled('sbp') && (float)$request->sbp >= 130) ||
            ($request->filled('dbp') && (float)$request->dbp >= 90)
        ) {
            $hypertension = "Hypertension";
        }

        $temperatureVal = $request->temprature ?? $request->temperature;
        if (
            ($request->filled('temprature') && (float)$temperatureVal >= 99.4) ||
            ($request->filled('temperature') && (float)$temperatureVal >= 99.4) ||
            ($request->filled('wbc') && (float)$request->wbc > 11000) ||
            ($request->filled('crp') && (float)$request->crp > 10)
        ) {
            $infection = "Infection";
        }

        $waistVal = $request->waist ?? $request->waist_cm;
        $genderVal = $request->gender ?? $patient?->gender ?? null;
        if (
            ($request->filled('bmi') && (float)$request->bmi >= 25) ||
            ($genderVal === 'Male' && !empty($waistVal) && (float)$waistVal > 90) ||
            ($genderVal === 'Female' && !empty($waistVal) && (float)$waistVal > 80)
        ) {
            $obesity = "Obesity";
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $attachmentPath = $file->storeAs('patient-attachments', $filename, 'public');
        }

        $clinicalRecord = PatientClinicalRecord::create([
            "patient_id" => $patientId,
            'record_date' => $request->record_date ?? date('Y-m-d'),
            'newly_detected' => $request->newly_detected,
            'duration_of_diabetes' => $request->diabetes_duration ?? $request->duration_of_diabetes,
            'insuline_brand' => $request->insuline_brand,
            'insuline_unit' => $request->insuline_unit,
            'start_insulin_date' => $request->insulin_start_date ?? $request->start_insulin_date,
            'stop_insulin_date' => $request->insulin_stop_date ?? $request->stop_insulin_date,
            'c_peptide' => $request->c_peptide,
            'insulin_antibodies' => $request->insulin_antibodies,
            'mody_biomarkers' => $request->mody_biomarkers,
            'attachment' => $attachmentPath,
            'height_cm' => $request->height ?? $request->height_cm,
            'weight_kg' => $request->weight ?? $request->weight_kg,
            'bmi' => $request->bmi,
            'temprature' => $request->temprature ?? $request->temperature,
            'waist_height_ratio' => $request->waist_height_ratio,
            'bmi_group' => $request->bmi_group,
            'waist_cm' => $request->waist ?? $request->waist_cm,
            'hip_cm' => $request->hip ?? $request->hip_cm,
            'waist_hip_ratio' => $request->waist_hip_ratio,
            'social_class' => $request->social_class,
            'income_class' => $request->income_class,
            'education' => $request->education,
            'physical_activity' => $request->physical_activity,
            'veg_nonveg' => $request->veg_nonveg ?? $request->diet_type,
            'htn' => $request->htn,
            'sbp' => $request->sbp,
            'dbp' => $request->dbp,
            'hb_percent' => $request->hb ?? $request->hb_percent,
            'plt' => $request->plt,
            'mcv' => $request->mcv,
            'creatinine' => $request->creatinine,
            'egfr' => $request->egfr,
            'acr' => $request->acr,
            'uric_acid' => $request->uric_acid,
            'urine_cast_cell' => $request->urine_cast_cell,
            'na_plus' => $request->sodium ?? $request->na_plus,
            'k_plus' => $request->potassium ?? $request->k_plus,
            'i_calcium' => $request->ionized_calcium ?? $request->i_calcium,
            'phosphorus' => $request->phosphorus,
            'sgpt' => $request->sgpt,
            'sgot' => $request->sgot,
            'alkp' => $request->alkp,
            'hiv' => $request->hiv,
            'hbsag' => $request->hbsag,
            'hcv' => $request->hcv,
            'fib_score' => $request->fib_score,
            'fib_scan' => $request->fib_scan,
            'median_stiffness' => $request->median_stiffness,
            'usg' => $request->usg,
            'chol' => $request->cholesterol ?? $request->chol,
            'tg' => $request->triglycerides ?? $request->tg,
            'hdl' => $request->hdl,
            'ldl' => $request->ldl,
            'bsf' => $request->bsf,
            'bspp' => $request->bspp,
            'hba1c' => $request->hba1c,
            'tsh' => $request->tsh,
            't3' => $request->t3,
            't4' => $request->t4,
            'vitamin_d25' => $request->vitamin_d25,
            'vitamin_b12' => $request->vitamin_b12,
            's_cortisol' => $request->cortisol ?? $request->s_cortisol,
            'dex_skip_test' => $request->dex_suppression_test ?? $request->dex_skip_test,
            'ophthalmic_ex' => $request->ophthalmic_exam ?? $request->ophthalmic_ex,
            'foot_ev' => $request->foot_exam ?? $request->foot_ev,
            'car_echo_ev' => $request->echo_exam ?? $request->car_echo_ev,
            'diabetes' => $diabetes,
            'hypertension' => $hypertension,
            'obesity' => $obesity,
            'infection' => $infection,
        ]);

        if ($request->filled('record_date')) {
            $timeStr = now()->format('H:i:s');
            $clinicalRecord->created_at = \Carbon\Carbon::parse($request->record_date . ' ' . $timeStr);
            $clinicalRecord->save();
        }

        $targetId = $patient->id ?? $patientId;
        return redirect()->route('patient.show', $targetId)
            ->with('success', 'New follow-up clinical report added successfully');
    }


    /**
     * Convert free-text durations ("1 year", "5 months", "2 yrs 3 mo", "7") to months.
     * A bare number is treated as years. Returns null when nothing can be parsed.
     */
    private function parseDurationToMonths($text): ?float
    {
        $text = strtolower(trim((string) $text));
        if ($text === '') {
            return null;
        }
        if (preg_match('/^(new|newly)/', $text)) {
            return 0.0;
        }
        if (is_numeric($text)) {
            return round((float) $text * 12, 1);
        }

        $units = [
            '/(\d+(?:\.\d+)?)\s*(?:years?|yrs?|y)\b/' => 12,
            '/(\d+(?:\.\d+)?)\s*(?:months?|mos?|m)\b/' => 1,
            '/(\d+(?:\.\d+)?)\s*(?:weeks?|wks?|w)\b/' => 7 / 30.4375,
            '/(\d+(?:\.\d+)?)\s*(?:days?|d)\b/' => 1 / 30.4375,
        ];
        $total = 0.0;
        $found = false;
        foreach ($units as $pattern => $factor) {
            if (preg_match_all($pattern, $text, $m)) {
                foreach ($m[1] as $n) {
                    $total += (float) $n * $factor;
                    $found = true;
                }
            }
        }

        return $found ? round($total, 1) : null;
    }

    public function diseaseAnalytics(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = PatientClinicalRecord::with('patient')
            ->whereNotNull('record_date')
            ->orderBy('record_date', 'desc')
            ->latest('id');

        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween('record_date', [$startDate, $endDate]);
        } elseif (!empty($startDate)) {
            $query->where('record_date', '>=', $startDate);
        } elseif (!empty($endDate)) {
            $query->where('record_date', '<=', $endDate);
        }

        $allRecords = $query->get();
        $totalPatients = $allRecords->pluck('patient_id')->unique()->count();
        $totalConsultations = $allRecords->count();

        // 1. Diagnostic Matrix Aggregation (Pre-conditions vs Frank Disease)
        $diabetes = 0; $preDiabetes = 0; $normalGlycemic = 0;
        $hypertension = 0; $preHypertension = 0; $normalBp = 0;
        $obesity = 0; $overweight = 0; $normalBmi = 0; $underweight = 0;
        $infection = 0; $normalTemp = 0;

        // 2. Comorbidity & Medical Research Indices
        $metabolicTriad = 0;
        $cardioRenal = 0;
        $diabeticNephropathy = 0;
        $dyslipidemia = 0;
        $liverStress = 0;
        $multiMorbidity = 0;

        // 3. Demographic Cohort Stats
        $maleCount = 0; $femaleCount = 0;
        $ageUnder30 = 0; $age30to45 = 0; $age46to60 = 0; $ageOver60 = 0;

        // Process and classify each clinical record
        foreach ($allRecords as $r) {
            // Glycemic Matrix: HbA1c 5.7%-6.4% (Pre-Diabetes), >=6.5% (Diabetes)
            $hba1c = floatval($r->hba1c ?? 0);
            $bsf = floatval($r->bsf ?? 0);
            $diabStatus = strtolower($r->diabetes ?? '');
            $isDiab = $hba1c >= 6.5 || $bsf >= 126 || (str_contains($diabStatus, 'diabet') && !str_contains($diabStatus, 'pre'));
            $isPreDiab = (($hba1c >= 5.7 && $hba1c < 6.5) || ($bsf >= 100 && $bsf < 126) || str_contains($diabStatus, 'pre')) && !$isDiab;

            if ($isDiab) {
                $diabetes++;
                $r->diab_class = 'Diabetes';
            } elseif ($isPreDiab) {
                $preDiabetes++;
                $r->diab_class = 'Pre-Diabetes';
            } else {
                $normalGlycemic++;
                $r->diab_class = 'Normal';
            }

            // Blood Pressure Matrix: SBP > 130 or DBP > 85 (Pre-HTN), SBP >= 140 or DBP >= 90 (HTN)
            $sbp = intval($r->sbp ?? 0);
            $dbp = intval($r->dbp ?? 0);
            $htnStatus = strtolower($r->hypertension ?? '');
            $isHtn = $sbp >= 140 || $dbp >= 90 || str_contains($htnStatus, 'stage') || (str_contains($htnStatus, 'hyper') && !str_contains($htnStatus, 'pre'));
            $isPreHtn = (($sbp >= 130 && $sbp < 140) || ($dbp >= 85 && $dbp < 90) || str_contains($htnStatus, 'pre')) && !$isHtn;

            if ($isHtn) {
                $hypertension++;
                $r->htn_class = 'Hypertension';
            } elseif ($isPreHtn) {
                $preHypertension++;
                $r->htn_class = 'Pre-Hypertension';
            } else {
                $normalBp++;
                $r->htn_class = 'Normal';
            }

            // Obesity & BMI Matrix: BMI >= 25 (Obese), 23-24.9 (Overweight), <18.5 (Underweight)
            $bmi = floatval($r->bmi ?? 0);
            $obStatus = strtolower($r->obesity ?? '');
            $isObese = $bmi >= 25 || str_contains($obStatus, 'obese');
            $isOverweight = (($bmi >= 23 && $bmi < 25) || str_contains($obStatus, 'overweight')) && !$isObese;

            if ($isObese) {
                $obesity++;
                $r->bmi_class = 'Obese';
            } elseif ($isOverweight) {
                $overweight++;
                $r->bmi_class = 'Overweight';
            } elseif ($bmi > 0 && $bmi < 18.5) {
                $underweight++;
                $r->bmi_class = 'Underweight';
            } else {
                $normalBmi++;
                $r->bmi_class = 'Normal';
            }

            // Infection / Temperature Matrix: Temp > 99.4°F
            $temp = floatval($r->temprature ?? 0);
            $infStatus = strtolower($r->infection ?? '');
            $isInfection = $temp > 99.4 || (!empty($r->infection) && $infStatus !== 'normal');

            if ($isInfection) {
                $infection++;
                $r->temp_class = 'Infection';
            } else {
                $normalTemp++;
                $r->temp_class = 'Normal';
            }

            // Renal Complication Marker
            $creat = floatval($r->creatinine ?? 0);
            $egfr = floatval($r->egfr ?? 0);
            $isRenalHigh = $creat >= 1.3 || ($egfr > 0 && $egfr < 60);

            // Dyslipidemia Marker
            $chol = floatval($r->chol ?? 0);
            $tg = floatval($r->tg ?? 0);
            $isDyslip = $chol >= 200 || $tg >= 150;
            if ($isDyslip) $dyslipidemia++;

            // Liver Stress Marker
            $sgpt = floatval($r->sgpt ?? 0);
            $isLiverElevated = $sgpt >= 45;
            if ($isLiverElevated) $liverStress++;

            // Cross-Condition Research Comorbidities
            if ($isDiab && $isHtn && $isObese) $metabolicTriad++;
            if ($isHtn && $isRenalHigh) $cardioRenal++;
            if ($isDiab && $isRenalHigh) $diabeticNephropathy++;

            $chronicCount = ($isDiab ? 1 : 0) + ($isHtn ? 1 : 0) + ($isObese ? 1 : 0) + ($isDyslip ? 1 : 0) + ($isRenalHigh ? 1 : 0);
            if ($chronicCount >= 2) $multiMorbidity++;

            $r->is_metabolic_triad = ($isDiab && $isHtn && $isObese);
            $r->is_multimorbidity = ($chronicCount >= 2);

            // Demographics
            if ($r->patient) {
                $gender = strtolower($r->patient->gender ?? '');
                if ($gender === 'male') $maleCount++;
                elseif ($gender === 'female') $femaleCount++;

                $age = intval($r->patient->age ?? 0);
                if ($age > 0) {
                    if ($age < 30) $ageUnder30++;
                    elseif ($age <= 45) $age30to45++;
                    elseif ($age <= 60) $age46to60++;
                    else $ageOver60++;
                }
            }
        }

        // 4. Longitudinal Progression (Grouped strictly by patient_clinical_records.record_date & patient_id)
        $chronoRecords = $allRecords->sortBy(function ($r) {
            return $r->record_date ? $r->record_date->format('Y-m-d H:i:s') : $r->created_at->format('Y-m-d H:i:s');
        });

        // A. Monthly Progression (Grouped by Y-m and distinct patient_id)
        $monthlyBuckets = $chronoRecords->groupBy(function ($r) {
            return $r->record_date ? $r->record_date->format('Y-m') : $r->created_at->format('Y-m');
        });

        $monthlyTrend = [];
        foreach ($monthlyBuckets as $monthKey => $recs) {
            $patientGroups = $recs->groupBy('patient_id');
            $diabCount = 0; $htnCount = 0; $obeseCount = 0; $infCount = 0;

            foreach ($patientGroups as $pId => $pRecs) {
                $latestInPeriod = $pRecs->sortByDesc('record_date')->first();
                $hba1c = floatval($latestInPeriod->hba1c ?? 0);
                $bsf = floatval($latestInPeriod->bsf ?? 0);
                $diabStatus = strtolower($latestInPeriod->diabetes ?? '');
                if ($hba1c >= 6.5 || $bsf >= 126 || (str_contains($diabStatus, 'diabet') && !str_contains($diabStatus, 'pre'))) $diabCount++;

                $sbp = intval($latestInPeriod->sbp ?? 0);
                $dbp = intval($latestInPeriod->dbp ?? 0);
                $htnStatus = strtolower($latestInPeriod->hypertension ?? '');
                if ($sbp >= 140 || $dbp >= 90 || str_contains($htnStatus, 'stage') || (str_contains($htnStatus, 'hyper') && !str_contains($htnStatus, 'pre'))) $htnCount++;

                $bmi = floatval($latestInPeriod->bmi ?? 0);
                $obStatus = strtolower($latestInPeriod->obesity ?? '');
                if ($bmi >= 25 || str_contains($obStatus, 'obese')) $obeseCount++;

                $temp = floatval($latestInPeriod->temprature ?? 0);
                $infStatus = strtolower($latestInPeriod->infection ?? '');
                if ($temp > 99.4 || (!empty($latestInPeriod->infection) && $infStatus !== 'normal')) $infCount++;
            }

            $dateObj = \Carbon\Carbon::createFromFormat('Y-m', $monthKey);
            $monthlyTrend[] = [
                'period_key' => $monthKey,
                'label' => $dateObj->format('M Y'),
                'total_patients' => $patientGroups->count(),
                'total_consultations' => $recs->count(),
                'diabetes_count' => $diabCount,
                'hypertension_count' => $htnCount,
                'obesity_count' => $obeseCount,
                'infection_count' => $infCount,
            ];
        }

        // B. Daily / Exact Date Progression (Grouped strictly by Y-m-d and distinct patient_id)
        $dailyBuckets = $chronoRecords->groupBy(function ($r) {
            return $r->record_date ? $r->record_date->format('Y-m-d') : $r->created_at->format('Y-m-d');
        });

        $dailyTrend = [];
        foreach ($dailyBuckets as $dateKey => $recs) {
            $patientGroups = $recs->groupBy('patient_id');
            $diabCount = 0; $htnCount = 0; $obeseCount = 0; $infCount = 0;

            foreach ($patientGroups as $pId => $pRecs) {
                $latestInPeriod = $pRecs->sortByDesc('id')->first();
                $hba1c = floatval($latestInPeriod->hba1c ?? 0);
                $bsf = floatval($latestInPeriod->bsf ?? 0);
                $diabStatus = strtolower($latestInPeriod->diabetes ?? '');
                if ($hba1c >= 6.5 || $bsf >= 126 || (str_contains($diabStatus, 'diabet') && !str_contains($diabStatus, 'pre'))) $diabCount++;

                $sbp = intval($latestInPeriod->sbp ?? 0);
                $dbp = intval($latestInPeriod->dbp ?? 0);
                $htnStatus = strtolower($latestInPeriod->hypertension ?? '');
                if ($sbp >= 140 || $dbp >= 90 || str_contains($htnStatus, 'stage') || (str_contains($htnStatus, 'hyper') && !str_contains($htnStatus, 'pre'))) $htnCount++;

                $bmi = floatval($latestInPeriod->bmi ?? 0);
                $obStatus = strtolower($latestInPeriod->obesity ?? '');
                if ($bmi >= 25 || str_contains($obStatus, 'obese')) $obeseCount++;

                $temp = floatval($latestInPeriod->temprature ?? 0);
                $infStatus = strtolower($latestInPeriod->infection ?? '');
                if ($temp > 99.4 || (!empty($latestInPeriod->infection) && $infStatus !== 'normal')) $infCount++;
            }

            $dateObj = \Carbon\Carbon::parse($dateKey);
            $dailyTrend[] = [
                'period_key' => $dateKey,
                'label' => $dateObj->format('d M Y'),
                'total_patients' => $patientGroups->count(),
                'total_consultations' => $recs->count(),
                'diabetes_count' => $diabCount,
                'hypertension_count' => $htnCount,
                'obesity_count' => $obeseCount,
                'infection_count' => $infCount,
            ];
        }

        // C. Yearly Progression (Grouped strictly by Y and distinct patient_id)
        $yearlyBuckets = $chronoRecords->groupBy(function ($r) {
            return $r->record_date ? $r->record_date->format('Y') : $r->created_at->format('Y');
        });

        $yearlyTrend = [];
        foreach ($yearlyBuckets as $yearKey => $recs) {
            $patientGroups = $recs->groupBy('patient_id');
            $diabCount = 0; $htnCount = 0; $obeseCount = 0; $infCount = 0;

            foreach ($patientGroups as $pId => $pRecs) {
                $latestInPeriod = $pRecs->sortByDesc('id')->first();
                $hba1c = floatval($latestInPeriod->hba1c ?? 0);
                $bsf = floatval($latestInPeriod->bsf ?? 0);
                $diabStatus = strtolower($latestInPeriod->diabetes ?? '');
                if ($hba1c >= 6.5 || $bsf >= 126 || (str_contains($diabStatus, 'diabet') && !str_contains($diabStatus, 'pre'))) $diabCount++;

                $sbp = intval($latestInPeriod->sbp ?? 0);
                $dbp = intval($latestInPeriod->dbp ?? 0);
                $htnStatus = strtolower($latestInPeriod->hypertension ?? '');
                if ($sbp >= 140 || $dbp >= 90 || str_contains($htnStatus, 'stage') || (str_contains($htnStatus, 'hyper') && !str_contains($htnStatus, 'pre'))) $htnCount++;

                $bmi = floatval($latestInPeriod->bmi ?? 0);
                $obStatus = strtolower($latestInPeriod->obesity ?? '');
                if ($bmi >= 25 || str_contains($obStatus, 'obese')) $obeseCount++;

                $temp = floatval($latestInPeriod->temprature ?? 0);
                $infStatus = strtolower($latestInPeriod->infection ?? '');
                if ($temp > 99.4 || (!empty($latestInPeriod->infection) && $infStatus !== 'normal')) $infCount++;
            }

            $yearlyTrend[] = [
                'period_key' => $yearKey,
                'label' => $yearKey,
                'total_patients' => $patientGroups->count(),
                'total_consultations' => $recs->count(),
                'diabetes_count' => $diabCount,
                'hypertension_count' => $htnCount,
                'obesity_count' => $obeseCount,
                'infection_count' => $infCount,
            ];
        }

        $obese = $obesity;

        // Duration of diabetes, one entry per patient (latest record that has a parseable duration)
        $durationPatients = [];
        foreach ($allRecords->groupBy('patient_id') as $patientId => $recs) {
            foreach ($recs as $rec) {
                $months = $this->parseDurationToMonths($rec->duration_of_diabetes);
                if ($months === null) {
                    continue;
                }
                $durationPatients[] = [
                    'patient_id' => (int) $patientId,
                    'record_id' => $rec->id,
                    'name' => $rec->patient->patient_name ?? ('Patient #' . $patientId),
                    'months' => $months,
                    'gender' => $rec->patient->gender ?: 'Unknown',
                    'age' => is_numeric($rec->patient->age ?? null) ? (int) $rec->patient->age : null,
                    'hba1c' => is_numeric($rec->hba1c) ? (float) $rec->hba1c : null,
                    'bmi' => is_numeric($rec->bmi) ? (float) $rec->bmi : null,
                    'sbp' => is_numeric($rec->sbp) ? (float) $rec->sbp : null,
                    'insulin' => !empty($rec->insuline_brand) || !empty($rec->insuline_unit),
                ];
                break;
            }
        }

        // Insulin therapy section: its own filters, independent of the page-wide record date filter
        $insulinFilters = $this->insulinFilterValues($request);
        $insulinRows = $this->insulinPatientRows($insulinFilters);
        $insulinStats = [
            'patients' => $insulinRows->count(),
            'on_insulin' => $insulinRows->where('status', 'On insulin')->count(),
            'stopped' => $insulinRows->where('status', 'Stopped')->count(),
            'no_start' => $insulinRows->where('status', 'No start date')->count(),
            'avg_days' => $insulinRows->whereNotNull('days')->count()
                ? (int) round($insulinRows->whereNotNull('days')->avg('days'))
                : null,
        ];
        $insulinFilterQuery = array_filter($insulinFilters);

        return view('admin.analytics.analytics', compact(
            'insulinFilters',
            'insulinRows',
            'insulinStats',
            'insulinFilterQuery',
            'durationPatients',
            'startDate',
            'endDate',
            'totalPatients',
            'totalConsultations',
            'allRecords',
            'diabetes',
            'preDiabetes',
            'normalGlycemic',
            'hypertension',
            'preHypertension',
            'normalBp',
            'obese',
            'obesity',
            'overweight',
            'normalBmi',
            'underweight',
            'infection',
            'normalTemp',
            'metabolicTriad',
            'cardioRenal',
            'diabeticNephropathy',
            'dyslipidemia',
            'liverStress',
            'multiMorbidity',
            'maleCount',
            'femaleCount',
            'ageUnder30',
            'age30to45',
            'age46to60',
            'ageOver60',
            'monthlyTrend',
            'dailyTrend',
            'yearlyTrend'
        ));
    }

    /**
     * Filters for the insulin therapy section. Each pair is an optional Y-m-d range;
     * anything that is not a valid date is ignored.
     */
    private function insulinFilterValues(Request $request): array
    {
        $keys = ['ins_date_from', 'ins_date_to', 'ins_start_from', 'ins_start_to', 'ins_stop_from', 'ins_stop_to'];
        $values = [];
        foreach ($keys as $key) {
            $v = trim((string) $request->get($key, ''));
            $values[$key] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
        }
        $status = $request->get('ins_status');
        $values['ins_status'] = in_array($status, ['on', 'stopped'], true) ? $status : null;

        return $values;
    }

    /**
     * One row per patient with any insulin information, built from all of that patient's visits.
     * The record date filter keeps patients with a visit in the range; the start, stop and status
     * filters apply to the aggregated values, so they always agree with what the row shows.
     */
    private function insulinPatientRows(array $f): \Illuminate\Support\Collection
    {
        $insulinPatientIds = PatientClinicalRecord::query()
            ->select('patient_id')
            ->where(function ($q) {
                $q->whereNotNull('start_insulin_date')
                  ->orWhereNotNull('stop_insulin_date')
                  ->orWhere(fn ($q2) => $q2->whereNotNull('insuline_brand')->where('insuline_brand', '!=', ''))
                  ->orWhere(fn ($q2) => $q2->whereNotNull('insuline_unit')->where('insuline_unit', '!=', ''));
            });

        $query = PatientClinicalRecord::with('patient')
            ->select([
                'id', 'patient_id', 'record_date', 'start_insulin_date', 'stop_insulin_date',
                'insuline_brand', 'insuline_unit', 'duration_of_diabetes', 'hba1c', 'bsf', 'bspp', 'c_peptide',
            ])
            ->whereIn('patient_id', $insulinPatientIds)
            ->orderByDesc('record_date')
            ->orderByDesc('id');

        if ($f['ins_date_from'] || $f['ins_date_to']) {
            $visitedInRange = PatientClinicalRecord::query()->select('patient_id');
            if ($f['ins_date_from']) {
                $visitedInRange->whereDate('record_date', '>=', $f['ins_date_from']);
            }
            if ($f['ins_date_to']) {
                $visitedInRange->whereDate('record_date', '<=', $f['ins_date_to']);
            }
            $query->whereIn('patient_id', $visitedInRange);
        }

        $inRange = fn (?string $date, ?string $from, ?string $to) => (!$from && !$to)
            || ($date && (!$from || $date >= $from) && (!$to || $date <= $to));
        $status = ['on' => 'On insulin', 'stopped' => 'Stopped'][$f['ins_status']] ?? null;

        return $query->get()
            ->groupBy('patient_id')
            ->map(fn ($visits) => $this->insulinRow($visits))
            ->filter(fn ($row) => $inRange($row['start'], $f['ins_start_from'], $f['ins_start_to'])
                && $inRange($row['stop'], $f['ins_stop_from'], $f['ins_stop_to'])
                && (!$status || $row['status'] === $status))
            ->sortBy([['start', 'desc'], ['record_date', 'desc'], ['patient_id', 'desc']])
            ->values();
    }

    /**
     * One display/export row for a patient. $visits is all of the patient's clinical records,
     * newest first; each field takes the most recent visit where it was filled in.
     */
    private function insulinRow(\Illuminate\Support\Collection $visits): array
    {
        $latest = fn (string $field) => $visits->pluck($field)->first(fn ($v) => $v !== null && $v !== '');
        $patient = $visits->first()->patient;
        $lastVisit = $latest('record_date');
        $start = $latest('start_insulin_date');
        $stop = $latest('stop_insulin_date');
        $start = $start ? \Carbon\Carbon::parse($start) : null;
        $stop = $stop ? \Carbon\Carbon::parse($stop) : null;
        $today = now()->startOfDay();

        // A stop date before the current start belongs to an earlier course: insulin was restarted
        if ($start && $stop && $stop->lt($start)) {
            $stop = null;
        }

        if ($start && (!$stop || $stop->gt($today))) {
            $status = 'On insulin';
        } elseif ($stop) {
            $status = 'Stopped';
        } else {
            $status = 'No start date';
        }
        $days = $start ? (int) $start->diffInDays($stop && $stop->lte($today) ? $stop : $today) : null;

        // Brand and unit come from the same visit, so a dose is never paired with another brand
        $dose = $visits->first(fn ($v) => $v->insuline_brand || $v->insuline_unit);

        return [
            'patient_id' => $visits->first()->patient_id,
            'name' => $patient->patient_name ?? ('Patient #' . $visits->first()->patient_id),
            'registration_no' => $patient->registration_no ?? '',
            'age' => $patient->age ?? '',
            'gender' => $patient->gender ?? '',
            'mobile' => $patient->mobile_no ?? '',
            'visits' => $visits->count(),
            'record_date' => $lastVisit ? \Carbon\Carbon::parse($lastVisit)->format('Y-m-d') : '',
            'start' => $start?->format('Y-m-d'),
            'stop' => $stop?->format('Y-m-d'),
            'days' => $days,
            'status' => $status,
            'brand' => $dose->insuline_brand ?? '',
            'unit' => $dose->insuline_unit ?? '',
            'duration_of_diabetes' => $latest('duration_of_diabetes') ?? '',
            'hba1c' => $latest('hba1c'),
            'bsf' => $latest('bsf'),
            'bspp' => $latest('bspp'),
            'c_peptide' => $latest('c_peptide') ?? '',
        ];
    }

    /** Excel export of the insulin therapy section, with the same filters as on screen. */
    public function exportInsulinAnalytics(Request $request)
    {
        $filters = $this->insulinFilterValues($request);
        $rows = $this->insulinPatientRows($filters);

        $bold = ['font' => ['bold' => true]];
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Insulin Therapy');

        $sheet->setCellValue('A1', 'Insulin Therapy Report');
        $sheet->getStyle('A1')->applyFromArray($bold);
        $range = fn ($from, $to) => ($filters[$from] || $filters[$to])
            ? ($filters[$from] ?: 'any') . ' to ' . ($filters[$to] ?: 'any')
            : 'All dates';
        $settings = [
            'Record date' => $range('ins_date_from', 'ins_date_to'),
            'Insulin start date' => $range('ins_start_from', 'ins_start_to'),
            'Insulin stop date' => $range('ins_stop_from', 'ins_stop_to'),
            'Status' => ['on' => 'On insulin', 'stopped' => 'Stopped'][$filters['ins_status']] ?? 'All',
            'Patients' => $rows->count(),
            'Generated' => now()->format('Y-m-d H:i'),
        ];
        $r = 2;
        foreach ($settings as $k => $v) {
            $sheet->setCellValue([1, $r], $k);
            $sheet->setCellValue([2, $r], $v);
            $sheet->getStyle([1, $r])->applyFromArray($bold);
            $r++;
        }

        $columns = [
            'Sr No' => null, 'Patient Name' => 'name', 'Registration No' => 'registration_no', 'Age' => 'age',
            'Gender' => 'gender', 'Mobile' => 'mobile', 'Visits' => 'visits', 'Last Visit' => 'record_date',
            'Insulin Start Date' => 'start', 'Insulin Stop Date' => 'stop', 'Days on Insulin' => 'days',
            'Status' => 'status', 'Insulin Brand' => 'brand', 'Insulin Unit' => 'unit',
            'Duration of Diabetes' => 'duration_of_diabetes', 'HbA1c (%)' => 'hba1c',
            'BSF (mg/dL)' => 'bsf', 'BSPP (mg/dL)' => 'bspp', 'C-Peptide' => 'c_peptide',
        ];
        $headerRow = $r + 1;
        $c = 1;
        foreach (array_keys($columns) as $h) {
            $sheet->setCellValue([$c++, $headerRow], $h);
        }
        $sheet->getStyle([1, $headerRow, count($columns), $headerRow])->applyFromArray($bold);

        $row = $headerRow;
        foreach ($rows->values() as $i => $data) {
            $row++;
            $c = 1;
            foreach ($columns as $key) {
                $sheet->setCellValue([$c++, $row], $key === null ? $i + 1 : ($data[$key] ?? ''));
            }
        }
        $sheet->freezePane([1, $headerRow + 1]);
        foreach (range(1, count($columns)) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        $filename = 'insulin_therapy_' . date('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    /**
     * Export the duration-of-diabetes chart currently on screen: the chart's own data
     * plus full patient and clinical-record details for every patient plotted.
     */
    public function exportDurationChart(Request $request)
    {
        $payload = json_decode((string) $request->input('payload'), true);
        if (!is_array($payload) || empty($payload['rows'])) {
            return back()->with('error', 'Nothing to export for this chart.');
        }

        $groupByRecord = [];
        foreach ($payload['rows'] as $row) {
            $groupByRecord[(int) ($row['record_id'] ?? 0)] = (string) ($row['group'] ?? '');
        }
        $records = PatientClinicalRecord::with('patient')
            ->whereIn('id', array_keys($groupByRecord))
            ->get()
            ->sortBy(fn ($r) => array_search($r->id, array_keys($groupByRecord)))
            ->values();

        $heading = fn ($key) => ucwords(str_replace('_', ' ', $key));
        $cell = function ($value) {
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d H:i:s');
            }
            return is_scalar($value) || $value === null ? (string) $value : json_encode($value);
        };
        $bold = ['font' => ['bold' => true]];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        // Sheet 1: the chart's own numbers
        $chart = $spreadsheet->getActiveSheet();
        $chart->setTitle('Chart Data');
        $chart->setCellValue('A1', 'Duration of Diabetes by Patient');
        $chart->getStyle('A1')->applyFromArray($bold);
        $settings = [
            'View' => $payload['viewLabel'] ?? '',
            'Unit' => $payload['unit'] ?? '',
            'Bands' => $payload['bandsLabel'] ?? '',
            'Chart type' => $payload['chartType'] ?? '',
            'Date range' => trim(($payload['startDate'] ?? '') . ' to ' . ($payload['endDate'] ?? ''), ' to') ?: 'All dates',
            'Patients plotted' => count($payload['rows']),
        ];
        $r = 2;
        foreach ($settings as $k => $v) {
            $chart->setCellValue([1, $r], $k);
            $chart->setCellValue([2, $r], $v);
            $chart->getStyle([1, $r])->applyFromArray($bold);
            $r++;
        }
        $r++;
        $datasets = $payload['datasets'] ?? [];
        $labels = $payload['labels'] ?? [];
        if ($datasets && $labels) {
            $chart->setCellValue([1, $r], 'Group');
            foreach ($datasets as $i => $ds) {
                $chart->setCellValue([$i + 2, $r], $ds['label'] ?? '');
            }
            $chart->getStyle([1, $r, count($datasets) + 1, $r])->applyFromArray($bold);
            foreach ($labels as $li => $label) {
                $r++;
                $chart->setCellValue([1, $r], $label);
                foreach ($datasets as $i => $ds) {
                    $chart->setCellValue([$i + 2, $r], $ds['data'][$li] ?? null);
                }
            }
        }
        foreach (range(1, 6) as $c) {
            $chart->getColumnDimensionByColumn($c)->setAutoSize(true);
        }

        // Sheet 2: one row per plotted patient, with all patient + clinical record columns
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Patients');
        $clash = ['id', 'record_date', 'created_at', 'updated_at', 'deleted_at'];
        $headers = ['Graph Group', 'Duration (months)'];
        $patientKeys = $records->first()?->patient ? array_keys($records->first()->patient->attributesToArray()) : [];
        $recordKeys = array_values(array_diff(array_keys($records->first()->attributesToArray()), ['patient_id']));
        foreach ($patientKeys as $k) {
            $headers[] = $heading($k);
        }
        foreach ($recordKeys as $k) {
            $headers[] = (in_array($k, $clash) ? 'Record ' : '') . $heading($k);
        }
        foreach ($headers as $i => $h) {
            $sheet->setCellValue([$i + 1, 1], $h);
        }
        $sheet->getStyle([1, 1, count($headers), 1])->applyFromArray($bold);

        $row = 1;
        foreach ($records as $rec) {
            $row++;
            $values = [$groupByRecord[$rec->id] ?? '', $this->parseDurationToMonths($rec->duration_of_diabetes)];
            $pData = $rec->patient ? $rec->patient->attributesToArray() : [];
            foreach ($patientKeys as $k) {
                $values[] = $cell($pData[$k] ?? null);
            }
            $rData = $rec->attributesToArray();
            foreach ($recordKeys as $k) {
                $values[] = $cell($rData[$k] ?? null);
            }
            foreach ($values as $i => $v) {
                $sheet->setCellValueExplicit([$i + 1, $row], (string) $v, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }
        }
        $sheet->freezePane('A2');
        foreach (range(1, count($headers)) as $c) {
            $sheet->getColumnDimensionByColumn($c)->setAutoSize(true);
        }
        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'duration_of_diabetes_' . \Illuminate\Support\Str::slug($payload['viewLabel'] ?? 'chart', '_') . '_' . date('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public function exportDiseaseAnalytics(Request $request)
    {
        $type = strtolower($request->get('type', 'all'));
        $scope = strtolower($request->get('scope', $request->get('visit_scope', 'all')));
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $dateSuffix = '';
        if (!empty($startDate) && !empty($endDate)) {
            $dateSuffix = '_' . $startDate . '_to_' . $endDate;
        } elseif (!empty($startDate)) {
            $dateSuffix = '_from_' . $startDate;
        } elseif (!empty($endDate)) {
            $dateSuffix = '_until_' . $endDate;
        }

        $scopeSuffix = ($scope === 'first_visit') ? '_first_visit' : '';
        $filename = 'disease_analytics_' . $type . $scopeSuffix . $dateSuffix . '_' . date('Y-m-d_His') . '.csv';

        $query = PatientClinicalRecord::with(['patient.latestRecord', 'patient.firstRecord', 'patient.clinicalRecords'])
            ->whereNotNull('record_date')
            ->orderBy('record_date', 'desc')
            ->latest('id');

        if ($scope === 'first_visit') {
            $query->whereIn('id', function ($sub) {
                $sub->select('id')
                    ->from('patient_clinical_records as pcr1')
                    ->whereRaw('pcr1.id = (
                        SELECT pcr2.id 
                        FROM patient_clinical_records as pcr2 
                        WHERE pcr2.patient_id = pcr1.patient_id 
                          AND pcr2.deleted_at IS NULL 
                          AND pcr2.record_date IS NOT NULL 
                        ORDER BY pcr2.record_date ASC, pcr2.id ASC 
                        LIMIT 1
                    )');
            });
        }

        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween('record_date', [$startDate, $endDate]);
        } elseif (!empty($startDate)) {
            $query->where('record_date', '>=', $startDate);
        } elseif (!empty($endDate)) {
            $query->where('record_date', '<=', $endDate);
        }

        // Specific disease filters
        if ($type === 'diabetes') {
            $query->where(function ($q) {
                $q->where('hba1c', '>=', 6.5)
                  ->orWhere('bsf', '>=', 126)
                  ->orWhere('diabetes', '!=', 'Normal');
            });
        } elseif ($type === 'pre_diabetes') {
            $query->where(function ($q) {
                $q->whereBetween('hba1c', [5.7, 6.4])
                  ->orWhereBetween('bsf', [100, 125])
                  ->orWhere('diabetes', 'like', '%pre%');
            });
        } elseif ($type === 'hypertension') {
            $query->where(function ($q) {
                $q->where('sbp', '>=', 140)
                  ->orWhere('dbp', '>=', 90)
                  ->orWhere('hypertension', '!=', 'Normal')
                  ->orWhere('htn', 'Yes');
            });
        } elseif ($type === 'pre_hypertension') {
            $query->where(function ($q) {
                $q->whereBetween('sbp', [130, 139])
                  ->orWhereBetween('dbp', [85, 89])
                  ->orWhere('hypertension', 'like', '%pre%');
            });
        } elseif ($type === 'obesity') {
            $query->where(function ($q) {
                $q->where('bmi', '>=', 25)
                  ->orWhere('obesity', '!=', 'Normal');
            });
        } elseif ($type === 'infection') {
            $query->where(function ($q) {
                $q->where('temprature', '>', 99.4)
                  ->orWhere('infection', '!=', 'Normal');
            });
        }

        $records = $query->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($records, $type) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($type === 'diabetes' || $type === 'pre_diabetes') {
                fputcsv($handle, [
                    'Sr No', 'First Visit Date', 'Patient Name', 'Age', 'Gender', 'Mobile', 'Address', 'Last Visit Date',
                    'Diagnostic Status', 'HbA1c (%)', 'Fasting Blood Sugar (BSF mg/dL)', 'Postprandial Sugar (BSPP mg/dL)',
                    'Newly Detected', 'Duration of Diabetes (Yrs)', 'Insulin Start Date', 'Insulin Stop Date',
                    'Insulin Brand', 'Insulin Unit', 'C-Peptide', 'Insulin Antibodies', 'MODY Biomarkers',
                    'BMI (kg/m²)', 'Weight (kg)', 'SBP (mmHg)', 'DBP (mmHg)',
                    'Serum Creatinine (mg/dL)', 'eGFR (mL/min)', 'Microalbuminuria ACR',
                    'Total Cholesterol', 'Triglycerides', 'HDL', 'LDL',
                    'Ophthalmic Exam', 'Foot Exam', 'Echo / Cardiac Exam'
                ]);

                foreach ($records as $index => $r) {
                    $hba1c = floatval($r->hba1c ?? 0);
                    $bsf = floatval($r->bsf ?? 0);
                    $status = ($hba1c >= 6.5 || $bsf >= 126 || str_contains(strtolower($r->diabetes ?? ''), 'diabet')) ? 'Diabetes' : (($hba1c >= 5.7 || $bsf >= 100) ? 'Pre-Diabetes' : ($r->diabetes ?? 'Normal'));

                    $latestRec = $r->patient?->latestRecord ?? $r->patient?->clinicalRecords?->sortByDesc('record_date')->first() ?? $r;
                    $lastVisitDate = $latestRec?->record_date 
                        ? \Carbon\Carbon::parse($latestRec->record_date)->format('d/m/Y') 
                        : ($latestRec?->created_at ? $latestRec->created_at->format('d/m/Y') : ($r->record_date ? \Carbon\Carbon::parse($r->record_date)->format('d/m/Y') : 'N/A'));

                    $firstRec = $r->patient?->firstRecord ?? $r->patient?->clinicalRecords?->sortBy('record_date')->first() ?? $r;
                    $firstVisitDate = $firstRec?->record_date 
                        ? \Carbon\Carbon::parse($firstRec->record_date)->format('d/m/Y') 
                        : ($firstRec?->created_at ? $firstRec->created_at->format('d/m/Y') : ($r->patient?->record_date ? \Carbon\Carbon::parse($r->patient->record_date)->format('d/m/Y') : 'N/A'));

                    fputcsv($handle, [
                        $index + 1,
                        $firstVisitDate,
                        $r->patient->patient_name ?? 'N/A',
                        $r->patient->age ?? 'N/A',
                        $r->patient->gender ?? 'N/A',
                        $r->patient->mobile_no ?? $r->patient->mobile ?? 'N/A',
                        $r->patient->address ?? 'N/A',
                        $lastVisitDate,
                        $status,
                        $r->hba1c ?: '-',
                        $r->bsf ?: '-',
                        $r->bspp ?: '-',
                        $r->newly_detected ?: '-',
                        $r->duration_of_diabetes ?: '-',
                        $r->start_insulin_date ? \Carbon\Carbon::parse($r->start_insulin_date)->format('d/m/Y') : '-',
                        $r->stop_insulin_date ? \Carbon\Carbon::parse($r->stop_insulin_date)->format('d/m/Y') : '-',
                        $r->insuline_brand ?: '-',
                        $r->insuline_unit ?: '-',
                        $r->c_peptide ?: '-',
                        $r->insulin_antibodies ?: '-',
                        $r->mody_biomarkers ?: '-',
                        $r->bmi ?: '-',
                        $r->weight_kg ?: '-',
                        $r->sbp ?: '-',
                        $r->dbp ?: '-',
                        $r->creatinine ?: '-',
                        $r->egfr ?: '-',
                        $r->acr ?: '-',
                        $r->chol ?: '-',
                        $r->tg ?: '-',
                        $r->hdl ?: '-',
                        $r->ldl ?: '-',
                        $r->ophthalmic_ex ?: '-',
                        $r->foot_ev ?: '-',
                        $r->car_echo_ev ?: '-'
                    ]);
                }
            } elseif ($type === 'hypertension' || $type === 'pre_hypertension') {
                fputcsv($handle, [
                    'Sr No', 'First Visit Date', 'Patient Name', 'Age', 'Gender', 'Mobile', 'Address', 'Last Visit Date',
                    'Vascular Status', 'Known HTN History', 'Systolic BP (SBP mmHg)', 'Diastolic BP (DBP mmHg)',
                    'Pulse Pressure (mmHg)', 'Mean Arterial Pressure (MAP mmHg)',
                    'BMI (kg/m²)', 'HbA1c (%)', 'Creatinine (mg/dL)', 'eGFR (mL/min)',
                    'Serum Sodium (Na+)', 'Serum Potassium (K+)',
                    'Total Cholesterol', 'Triglycerides', 'HDL', 'LDL',
                    'Cardiac Echo Exam', 'Ophthalmic Exam'
                ]);

                foreach ($records as $index => $r) {
                    $sbp = intval($r->sbp ?? 0);
                    $dbp = intval($r->dbp ?? 0);
                    $pp = ($sbp > 0 && $dbp > 0) ? ($sbp - $dbp) : '-';
                    $map = ($sbp > 0 && $dbp > 0) ? round($dbp + (($sbp - $dbp) / 3), 1) : '-';
                    $status = ($sbp >= 140 || $dbp >= 90 || str_contains(strtolower($r->hypertension ?? ''), 'stage')) ? 'Hypertension' : (($sbp >= 130 || $dbp >= 85) ? 'Pre-Hypertension' : ($r->hypertension ?? 'Normal'));

                    $latestRec = $r->patient?->latestRecord ?? $r->patient?->clinicalRecords?->sortByDesc('record_date')->first() ?? $r;
                    $lastVisitDate = $latestRec?->record_date 
                        ? \Carbon\Carbon::parse($latestRec->record_date)->format('d/m/Y') 
                        : ($latestRec?->created_at ? $latestRec->created_at->format('d/m/Y') : ($r->record_date ? \Carbon\Carbon::parse($r->record_date)->format('d/m/Y') : 'N/A'));

                    $firstRec = $r->patient?->firstRecord ?? $r->patient?->clinicalRecords?->sortBy('record_date')->first() ?? $r;
                    $firstVisitDate = $firstRec?->record_date 
                        ? \Carbon\Carbon::parse($firstRec->record_date)->format('d/m/Y') 
                        : ($firstRec?->created_at ? $firstRec->created_at->format('d/m/Y') : ($r->patient?->record_date ? \Carbon\Carbon::parse($r->patient->record_date)->format('d/m/Y') : 'N/A'));

                    fputcsv($handle, [
                        $index + 1,
                        $firstVisitDate,
                        $r->patient->patient_name ?? 'N/A',
                        $r->patient->age ?? 'N/A',
                        $r->patient->gender ?? 'N/A',
                        $r->patient->mobile_no ?? $r->patient->mobile ?? 'N/A',
                        $r->patient->address ?? 'N/A',
                        $lastVisitDate,
                        $status,
                        $r->htn ?: ($r->hypertension ?? '-'),
                        $r->sbp ?: '-',
                        $r->dbp ?: '-',
                        $pp,
                        $map,
                        $r->bmi ?: '-',
                        $r->hba1c ?: '-',
                        $r->creatinine ?: '-',
                        $r->egfr ?: '-',
                        $r->na_plus ?: '-',
                        $r->k_plus ?: '-',
                        $r->chol ?: '-',
                        $r->tg ?: '-',
                        $r->hdl ?: '-',
                        $r->ldl ?: '-',
                        $r->car_echo_ev ?: '-',
                        $r->ophthalmic_ex ?: '-'
                    ]);
                }
            } elseif ($type === 'obesity') {
                fputcsv($handle, [
                    'Sr No', 'First Visit Date', 'Patient Name', 'Age', 'Gender', 'Mobile', 'Address', 'Last Visit Date',
                    'Adiposity Status', 'Height (cm)', 'Weight (kg)', 'BMI (kg/m²)', 'BMI Category',
                    'Waist Circumference (cm)', 'Hip Circumference (cm)', 'Waist-Hip Ratio (WHR)', 'Waist-Height Ratio (WHtR)',
                    'Physical Activity', 'Diet (Veg/Non-Veg)', 'Social Class', 'Income Class',
                    'SBP (mmHg)', 'DBP (mmHg)', 'HbA1c (%)', 'Fasting Blood Sugar (BSF)',
                    'Total Cholesterol', 'Triglycerides', 'SGPT (ALT U/L)', 'SGOT (AST U/L)', 'ALKP',
                    'FibroScan Score', 'Median Stiffness', 'USG Findings'
                ]);

                foreach ($records as $index => $r) {
                    $bmi = floatval($r->bmi ?? 0);
                    $status = ($bmi >= 25 || str_contains(strtolower($r->obesity ?? ''), 'obese')) ? 'Obese' : (($bmi >= 23) ? 'Overweight' : (($bmi > 0 && $bmi < 18.5) ? 'Underweight' : ($r->obesity ?? 'Normal')));

                    $latestRec = $r->patient?->latestRecord ?? $r->patient?->clinicalRecords?->sortByDesc('record_date')->first() ?? $r;
                    $lastVisitDate = $latestRec?->record_date 
                        ? \Carbon\Carbon::parse($latestRec->record_date)->format('d/m/Y') 
                        : ($latestRec?->created_at ? $latestRec->created_at->format('d/m/Y') : ($r->record_date ? \Carbon\Carbon::parse($r->record_date)->format('d/m/Y') : 'N/A'));

                    $firstRec = $r->patient?->firstRecord ?? $r->patient?->clinicalRecords?->sortBy('record_date')->first() ?? $r;
                    $firstVisitDate = $firstRec?->record_date 
                        ? \Carbon\Carbon::parse($firstRec->record_date)->format('d/m/Y') 
                        : ($firstRec?->created_at ? $firstRec->created_at->format('d/m/Y') : ($r->patient?->record_date ? \Carbon\Carbon::parse($r->patient->record_date)->format('d/m/Y') : 'N/A'));

                    fputcsv($handle, [
                        $index + 1,
                        $firstVisitDate,
                        $r->patient->patient_name ?? 'N/A',
                        $r->patient->age ?? 'N/A',
                        $r->patient->gender ?? 'N/A',
                        $r->patient->mobile_no ?? $r->patient->mobile ?? 'N/A',
                        $r->patient->address ?? 'N/A',
                        $lastVisitDate,
                        $status,
                        $r->height_cm ?: '-',
                        $r->weight_kg ?: '-',
                        $r->bmi ?: '-',
                        $r->bmi_group ?: $status,
                        $r->waist_cm ?: '-',
                        $r->hip_cm ?: '-',
                        $r->waist_hip_ratio ?: '-',
                        $r->waist_height_ratio ?: '-',
                        $r->physical_activity ?: '-',
                        $r->veg_nonveg ?: '-',
                        $r->social_class ?: '-',
                        $r->income_class ?: '-',
                        $r->sbp ?: '-',
                        $r->dbp ?: '-',
                        $r->hba1c ?: '-',
                        $r->bsf ?: '-',
                        $r->chol ?: '-',
                        $r->tg ?: '-',
                        $r->sgpt ?: '-',
                        $r->sgot ?: '-',
                        $r->alkp ?: '-',
                        $r->fib_score ?: '-',
                        $r->median_stiffness ?: '-',
                        $r->usg ?: '-'
                    ]);
                }
            } elseif ($type === 'infection') {
                fputcsv($handle, [
                    'Sr No', 'First Visit Date', 'Patient Name', 'Age', 'Gender', 'Mobile', 'Address', 'Last Visit Date',
                    'Infection Status', 'Body Temperature (°F)', 'Infection Diagnosis Details',
                    'Hemoglobin (Hb %)', 'Platelets (PLT)', 'MCV', 'Urine Routine / Cast Cells',
                    'HIV Serology', 'HBsAg Serology', 'HCV Serology',
                    'Serum Sodium (Na+)', 'Serum Potassium (K+)', 'Ionized Calcium', 'Phosphorus',
                    'Serum Creatinine', 'SGPT', 'Total Cholesterol'
                ]);

                foreach ($records as $index => $r) {
                    $temp = floatval($r->temprature ?? 0);
                    $status = ($temp > 99.4 || (!empty($r->infection) && strtolower($r->infection) !== 'normal')) ? 'Infection / Febrile' : ($r->infection ?? 'Normal');

                    $latestRec = $r->patient?->latestRecord ?? $r->patient?->clinicalRecords?->sortByDesc('record_date')->first() ?? $r;
                    $lastVisitDate = $latestRec?->record_date 
                        ? \Carbon\Carbon::parse($latestRec->record_date)->format('d/m/Y') 
                        : ($latestRec?->created_at ? $latestRec->created_at->format('d/m/Y') : ($r->record_date ? \Carbon\Carbon::parse($r->record_date)->format('d/m/Y') : 'N/A'));

                    $firstRec = $r->patient?->firstRecord ?? $r->patient?->clinicalRecords?->sortBy('record_date')->first() ?? $r;
                    $firstVisitDate = $firstRec?->record_date 
                        ? \Carbon\Carbon::parse($firstRec->record_date)->format('d/m/Y') 
                        : ($firstRec?->created_at ? $firstRec->created_at->format('d/m/Y') : ($r->patient?->record_date ? \Carbon\Carbon::parse($r->patient->record_date)->format('d/m/Y') : 'N/A'));

                    fputcsv($handle, [
                        $index + 1,
                        $firstVisitDate,
                        $r->patient->patient_name ?? 'N/A',
                        $r->patient->age ?? 'N/A',
                        $r->patient->gender ?? 'N/A',
                        $r->patient->mobile_no ?? $r->patient->mobile ?? 'N/A',
                        $r->patient->address ?? 'N/A',
                        $lastVisitDate,
                        $status,
                        $r->temprature ? $r->temprature . ' °F' : '-',
                        $r->infection ?: '-',
                        $r->hb_percent ?: '-',
                        $r->plt ?: '-',
                        $r->mcv ?: '-',
                        $r->urine_cast_cell ?: '-',
                        $r->hiv ?: '-',
                        $r->hbsag ?: '-',
                        $r->hcv ?: '-',
                        $r->na_plus ?: '-',
                        $r->k_plus ?: '-',
                        $r->i_calcium ?: '-',
                        $r->phosphorus ?: '-',
                        $r->creatinine ?: '-',
                        $r->sgpt ?: '-',
                        $r->chol ?: '-'
                    ]);
                }
            } elseif ($type === 'triad') {
                fputcsv($handle, [
                    'Sr No', 'First Visit Date', 'Patient Name', 'Age', 'Gender', 'Mobile', 'Address', 'Last Visit Date',
                    'Diabetes Status', 'HbA1c (%)', 'BSF (mg/dL)',
                    'Hypertension Status', 'SBP (mmHg)', 'DBP (mmHg)',
                    'Obesity Status', 'BMI (kg/m²)', 'Weight (kg)',
                    'Serum Creatinine', 'eGFR', 'SGPT', 'Cholesterol', 'Triglycerides',
                    'Metabolic Triad Status'
                ]);

                $counter = 1;
                foreach ($records as $r) {
                    $hba1c = floatval($r->hba1c ?? 0);
                    $bsf = floatval($r->bsf ?? 0);
                    $isDiab = $hba1c >= 6.5 || $bsf >= 126 || str_contains(strtolower($r->diabetes ?? ''), 'diabet');

                    $sbp = intval($r->sbp ?? 0);
                    $dbp = intval($r->dbp ?? 0);
                    $isHtn = $sbp >= 140 || $dbp >= 90 || str_contains(strtolower($r->hypertension ?? ''), 'stage') || str_contains(strtolower($r->hypertension ?? ''), 'hyper');

                    $bmi = floatval($r->bmi ?? 0);
                    $isObese = $bmi >= 25 || str_contains(strtolower($r->obesity ?? ''), 'obese');

                    if ($isDiab && $isHtn && $isObese) {
                        $latestRec = $r->patient?->latestRecord ?? $r->patient?->clinicalRecords?->sortByDesc('record_date')->first() ?? $r;
                        $lastVisitDate = $latestRec?->record_date 
                            ? \Carbon\Carbon::parse($latestRec->record_date)->format('d/m/Y') 
                            : ($latestRec?->created_at ? $latestRec->created_at->format('d/m/Y') : ($r->record_date ? \Carbon\Carbon::parse($r->record_date)->format('d/m/Y') : 'N/A'));

                        $firstRec = $r->patient?->firstRecord ?? $r->patient?->clinicalRecords?->sortBy('record_date')->first() ?? $r;
                        $firstVisitDate = $firstRec?->record_date 
                            ? \Carbon\Carbon::parse($firstRec->record_date)->format('d/m/Y') 
                            : ($firstRec?->created_at ? $firstRec->created_at->format('d/m/Y') : ($r->patient?->record_date ? \Carbon\Carbon::parse($r->patient->record_date)->format('d/m/Y') : 'N/A'));

                        fputcsv($handle, [
                            $counter++,
                            $firstVisitDate,
                            $r->patient->patient_name ?? 'N/A',
                            $r->patient->age ?? 'N/A',
                            $r->patient->gender ?? 'N/A',
                            $r->patient->mobile_no ?? $r->patient->mobile ?? 'N/A',
                            $r->patient->address ?? 'N/A',
                            $lastVisitDate,
                            $r->diabetes ?? 'Diabetes',
                            $r->hba1c ?: '-',
                            $r->bsf ?: '-',
                            $r->hypertension ?? 'Hypertension',
                            $r->sbp ?: '-',
                            $r->dbp ?: '-',
                            $r->obesity ?? 'Obese',
                            $r->bmi ?: '-',
                            $r->weight_kg ?: '-',
                            $r->creatinine ?: '-',
                            $r->egfr ?: '-',
                            $r->sgpt ?: '-',
                            $r->chol ?: '-',
                            $r->tg ?: '-',
                            'Metabolic Syndrome Triad (Active)'
                        ]);
                    }
                }
            } else {
                // Master All-Variables Comprehensive Clinical Research Export
                fputcsv($handle, [
                    'Sr No', 'First Visit Date', 'Patient Name', 'Age', 'Gender', 'Mobile', 'Address', 'Last Visit Date',
                    'Diabetes Classification', 'HbA1c (%)', 'Fasting Blood Sugar (BSF)', 'Postprandial Sugar (BSPP)', 'Newly Detected Diab', 'Duration Diab (Yrs)', 'Insulin Start', 'Insulin Stop', 'Insulin Brand', 'Insulin Unit', 'C-Peptide', 'Insulin Antibodies', 'MODY Biomarkers',
                    'Hypertension Classification', 'Known HTN', 'SBP (mmHg)', 'DBP (mmHg)',
                    'Obesity Classification', 'Height (cm)', 'Weight (kg)', 'BMI (kg/m²)', 'BMI Group', 'Waist (cm)', 'Hip (cm)', 'WHR', 'WHtR', 'Diet', 'Activity', 'Social Class', 'Income Class',
                    'Infection Classification', 'Body Temp (°F)', 'Infection Notes', 'HIV', 'HBsAg', 'HCV', 'Urine Cast Cells',
                    'Hb (%)', 'Platelet Count', 'MCV',
                    'Creatinine (mg/dL)', 'eGFR (mL/min)', 'ACR', 'Uric Acid', 'Na+', 'K+', 'Ionized Calcium', 'Phosphorus',
                    'SGPT (ALT)', 'SGOT (AST)', 'ALKP', 'FibroScan Score', 'Median Stiffness', 'USG Notes',
                    'Total Cholesterol', 'Triglycerides', 'HDL', 'LDL',
                    'TSH', 'T3', 'T4', 'Vitamin D25', 'Vitamin B12', 'Serum Cortisol', 'Dexamethasone Test',
                    'Ophthalmic Exam', 'Foot Exam', 'Echo Exam'
                ]);

                foreach ($records as $index => $r) {
                    $latestRec = $r->patient?->latestRecord ?? $r->patient?->clinicalRecords?->sortByDesc('record_date')->first() ?? $r;
                    $lastVisitDate = $latestRec?->record_date 
                        ? \Carbon\Carbon::parse($latestRec->record_date)->format('d/m/Y') 
                        : ($latestRec?->created_at ? $latestRec->created_at->format('d/m/Y') : ($r->record_date ? \Carbon\Carbon::parse($r->record_date)->format('d/m/Y') : 'N/A'));

                    $firstRec = $r->patient?->firstRecord ?? $r->patient?->clinicalRecords?->sortBy('record_date')->first() ?? $r;
                    $firstVisitDate = $firstRec?->record_date 
                        ? \Carbon\Carbon::parse($firstRec->record_date)->format('d/m/Y') 
                        : ($firstRec?->created_at ? $firstRec->created_at->format('d/m/Y') : ($r->patient?->record_date ? \Carbon\Carbon::parse($r->patient->record_date)->format('d/m/Y') : 'N/A'));

                    fputcsv($handle, [
                        $index + 1,
                        $firstVisitDate,
                        $r->patient->patient_name ?? 'N/A',
                        $r->patient->age ?? 'N/A',
                        $r->patient->gender ?? 'N/A',
                        $r->patient->mobile_no ?? $r->patient->mobile ?? 'N/A',
                        $r->patient->address ?? 'N/A',
                        $lastVisitDate,
                        $r->diabetes ?? 'Normal',
                        $r->hba1c ?: '-',
                        $r->bsf ?: '-',
                        $r->bspp ?: '-',
                        $r->newly_detected ?: '-',
                        $r->duration_of_diabetes ?: '-',
                        $r->start_insulin_date ? \Carbon\Carbon::parse($r->start_insulin_date)->format('d/m/Y') : '-',
                        $r->stop_insulin_date ? \Carbon\Carbon::parse($r->stop_insulin_date)->format('d/m/Y') : '-',
                        $r->insuline_brand ?: '-',
                        $r->insuline_unit ?: '-',
                        $r->c_peptide ?: '-',
                        $r->insulin_antibodies ?: '-',
                        $r->mody_biomarkers ?: '-',
                        $r->hypertension ?? 'Normal',
                        $r->htn ?: '-',
                        $r->sbp ?: '-',
                        $r->dbp ?: '-',
                        $r->obesity ?? 'Normal',
                        $r->height_cm ?: '-',
                        $r->weight_kg ?: '-',
                        $r->bmi ?: '-',
                        $r->bmi_group ?: '-',
                        $r->waist_cm ?: '-',
                        $r->hip_cm ?: '-',
                        $r->waist_hip_ratio ?: '-',
                        $r->waist_height_ratio ?: '-',
                        $r->veg_nonveg ?: '-',
                        $r->physical_activity ?: '-',
                        $r->social_class ?: '-',
                        $r->income_class ?: '-',
                        $r->infection ?? 'Normal',
                        $r->temprature ? $r->temprature . ' °F' : '-',
                        $r->infection ?: '-',
                        $r->hiv ?: '-',
                        $r->hbsag ?: '-',
                        $r->hcv ?: '-',
                        $r->urine_cast_cell ?: '-',
                        $r->hb_percent ?: '-',
                        $r->plt ?: '-',
                        $r->mcv ?: '-',
                        $r->creatinine ?: '-',
                        $r->egfr ?: '-',
                        $r->acr ?: '-',
                        $r->uric_acid ?: '-',
                        $r->na_plus ?: '-',
                        $r->k_plus ?: '-',
                        $r->i_calcium ?: '-',
                        $r->phosphorus ?: '-',
                        $r->sgpt ?: '-',
                        $r->sgot ?: '-',
                        $r->alkp ?: '-',
                        $r->fib_score ?: '-',
                        $r->median_stiffness ?: '-',
                        $r->usg ?: '-',
                        $r->chol ?: '-',
                        $r->tg ?: '-',
                        $r->hdl ?: '-',
                        $r->ldl ?: '-',
                        $r->tsh ?: '-',
                        $r->t3 ?: '-',
                        $r->t4 ?: '-',
                        $r->vitamin_d25 ?: '-',
                        $r->vitamin_b12 ?: '-',
                        $r->s_cortisol ?: '-',
                        $r->dex_skip_test ?: '-',
                        $r->ophthalmic_ex ?: '-',
                        $r->foot_ev ?: '-',
                        $r->car_echo_ev ?: '-'
                    ]);
                }
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function exportPatientExcel($id)
    {
        $patient = Patient::findOrFail($id);
        $records = $patient->clinicalRecords()->orderBy('record_date', 'asc')->orderBy('id', 'asc')->get();

        $heading = fn ($key) => ucwords(str_replace('_', ' ', $key));
        $cell = function ($value) {
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d H:i:s');
            }
            return is_scalar($value) || $value === null ? $value : json_encode($value);
        };

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Patient Details');

        // Patient table: one header row, one data row
        $patientData = $patient->attributesToArray();
        $col = 1;
        foreach ($patientData as $key => $value) {
            $sheet->setCellValue([$col, 1], $heading($key));
            $sheet->setCellValueExplicit([$col, 2], (string) $cell($value), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $col++;
        }
        $sheet->getStyle([1, 1, max($col - 1, 1), 1])->getFont()->setBold(true);

        // Clinical records table: one row per entry, below the patient table
        $row = 4;
        if ($records->isEmpty()) {
            $sheet->setCellValue([1, $row], 'No clinical records found');
        } else {
            $keys = array_keys($records->first()->attributesToArray());
            foreach ($keys as $i => $key) {
                $sheet->setCellValue([$i + 1, $row], $heading($key));
            }
            $sheet->getStyle([1, $row, count($keys), $row])->getFont()->setBold(true);
            foreach ($records as $record) {
                $row++;
                $data = $record->attributesToArray();
                foreach ($keys as $i => $key) {
                    $sheet->setCellValueExplicit([$i + 1, $row], (string) $cell($data[$key] ?? null), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                }
            }
        }

        foreach (range(1, $sheet->getHighestColumn() ? \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($sheet->getHighestColumn()) : 1) as $c) {
            $sheet->getColumnDimensionByColumn($c)->setAutoSize(true);
        }

        $filename = 'patient_' . $patient->id . '_' . \Illuminate\Support\Str::slug($patient->patient_name ?? 'patient', '_') . '_' . date('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public function exportPatientRecords($id)
    {
        $patient = Patient::with(['clinicalRecords' => function ($q) {
            $q->orderBy('record_date', 'asc')->orderBy('id', 'asc');
        }, 'latestRecord', 'firstRecord'])->findOrFail($id);

        $patientNameClean = \Illuminate\Support\Str::slug($patient->patient_name ?? 'patient', '_');
        $filename = 'patient_' . $patient->id . '_' . $patientNameClean . '_clinical_history_' . date('Y-m-d') . '.csv';

        $records = $patient->clinicalRecords;

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($patient, $records) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Sr No',
                'First Visit Date',
                'Patient Name',
                'Age',
                'Gender',
                'Mobile',
                'Email',
                'Address',
                'Marital Status',
                'Occupation',
                'Education',
                'Registration Date',
                'Last Visit Date',
                'Diabetes Classification',
                'HbA1c (%)',
                'Fasting Blood Sugar BSF (mg/dL)',
                'Postprandial Sugar BSPP (mg/dL)',
                'Newly Detected Diabetes',
                'Duration of Diabetes (Yrs)',
                'Insulin Start Date',
                'Insulin Stop Date',
                'Insulin Brand',
                'Insulin Unit',
                'C-Peptide',
                'Insulin Antibodies',
                'MODY Biomarkers',
                'Hypertension Classification',
                'Known HTN History',
                'Systolic BP SBP (mmHg)',
                'Diastolic BP DBP (mmHg)',
                'Pulse Pressure (mmHg)',
                'Mean Arterial Pressure (MAP mmHg)',
                'Obesity Classification',
                'Height (cm)',
                'Weight (kg)',
                'BMI (kg/m²)',
                'BMI Category Group',
                'Waist (cm)',
                'Hip (cm)',
                'Waist-Hip Ratio (WHR)',
                'Waist-Height Ratio (WHtR)',
                'Diet (Veg/Non-Veg)',
                'Physical Activity Level',
                'Social Class',
                'Income Class',
                'Infection Status',
                'Body Temperature (°F)',
                'Infection Details',
                'HIV Serology',
                'HBsAg Serology',
                'HCV Serology',
                'Urine Cast Cells',
                'Hemoglobin Hb (%)',
                'Platelets PLT (10^3/uL)',
                'MCV (fL)',
                'Serum Creatinine (mg/dL)',
                'eGFR (mL/min/1.73m²)',
                'Microalbuminuria ACR (mg/g)',
                'Uric Acid (mg/dL)',
                'Serum Sodium Na+ (mEq/L)',
                'Serum Potassium K+ (mEq/L)',
                'Ionized Calcium (mg/dL)',
                'Serum Phosphorus (mg/dL)',
                'SGPT ALT (U/L)',
                'SGOT AST (U/L)',
                'Alkaline Phosphatase ALKP (U/L)',
                'FibroScan Score',
                'Median Stiffness',
                'USG Findings',
                'Total Cholesterol (mg/dL)',
                'Triglycerides TG (mg/dL)',
                'HDL Cholesterol (mg/dL)',
                'LDL Cholesterol (mg/dL)',
                'TSH (uIU/mL)',
                'T3 (ng/dL)',
                'T4 (ug/dL)',
                'Vitamin D25 (ng/mL)',
                'Vitamin B12 (pg/mL)',
                'Serum Cortisol (ug/dL)',
                'Dexamethasone Suppression Test',
                'Ophthalmic Eye Exam',
                'Diabetic Foot Exam',
                'Cardiac Echo / Carotid Exam'
            ]);

            $latestRec = $patient->latestRecord ?? $patient->clinicalRecords->sortByDesc('record_date')->first() ?? $records->last();
            $lastVisitDate = $latestRec?->record_date 
                ? \Carbon\Carbon::parse($latestRec->record_date)->format('d/m/Y') 
                : ($latestRec?->created_at ? $latestRec->created_at->format('d/m/Y') : ($patient->record_date ? \Carbon\Carbon::parse($patient->record_date)->format('d/m/Y') : 'N/A'));

            $firstRec = $patient->firstRecord ?? $patient->clinicalRecords->sortBy('record_date')->first() ?? $records->first();
            $firstVisitDate = $firstRec?->record_date 
                ? \Carbon\Carbon::parse($firstRec->record_date)->format('d/m/Y') 
                : ($firstRec?->created_at ? $firstRec->created_at->format('d/m/Y') : ($patient->record_date ? \Carbon\Carbon::parse($patient->record_date)->format('d/m/Y') : 'N/A'));

            foreach ($records as $index => $r) {
                $sbp = intval($r->sbp ?? 0);
                $dbp = intval($r->dbp ?? 0);
                $pp = ($sbp > 0 && $dbp > 0) ? ($sbp - $dbp) : '-';
                $map = ($sbp > 0 && $dbp > 0) ? round($dbp + (($sbp - $dbp) / 3), 1) : '-';

                fputcsv($handle, [
                    $index + 1,
                    $firstVisitDate,
                    $patient->patient_name ?? 'N/A',
                    $patient->age ?? 'N/A',
                    $patient->gender ?? 'N/A',
                    $patient->mobile_no ?? $patient->mobile ?? 'N/A',
                    $patient->mail ?? 'N/A',
                    $patient->address ?? 'N/A',
                    $patient->marital_status ?? 'N/A',
                    $patient->occupation ?? 'N/A',
                    $patient->education ?? 'N/A',
                    $patient->created_at ? $patient->created_at->format('d/m/Y') : 'N/A',
                    $lastVisitDate,
                    $r->diabetes ?? 'Normal',
                    $r->hba1c ?: '-',
                    $r->bsf ?: '-',
                    $r->bspp ?: '-',
                    $r->newly_detected ?: '-',
                    $r->duration_of_diabetes ?: '-',
                    $r->start_insulin_date ? \Carbon\Carbon::parse($r->start_insulin_date)->format('d/m/Y') : '-',
                    $r->stop_insulin_date ? \Carbon\Carbon::parse($r->stop_insulin_date)->format('d/m/Y') : '-',
                    $r->insuline_brand ?: '-',
                    $r->insuline_unit ?: '-',
                    $r->c_peptide ?: '-',
                    $r->insulin_antibodies ?: '-',
                    $r->mody_biomarkers ?: '-',
                    $r->hypertension ?? 'Normal',
                    $r->htn ?: '-',
                    $r->sbp ?: '-',
                    $r->dbp ?: '-',
                    $pp,
                    $map,
                    $r->obesity ?? 'Normal',
                    $r->height_cm ?: '-',
                    $r->weight_kg ?: '-',
                    $r->bmi ?: '-',
                    $r->bmi_group ?: '-',
                    $r->waist_cm ?: '-',
                    $r->hip_cm ?: '-',
                    $r->waist_hip_ratio ?: '-',
                    $r->waist_height_ratio ?: '-',
                    $r->veg_nonveg ?: '-',
                    $r->physical_activity ?: '-',
                    $r->social_class ?: '-',
                    $r->income_class ?: '-',
                    $r->infection ?? 'Normal',
                    $r->temprature ? $r->temprature . ' °F' : '-',
                    $r->infection ?: '-',
                    $r->hiv ?: '-',
                    $r->hbsag ?: '-',
                    $r->hcv ?: '-',
                    $r->urine_cast_cell ?: '-',
                    $r->hb_percent ?: '-',
                    $r->plt ?: '-',
                    $r->mcv ?: '-',
                    $r->creatinine ?: '-',
                    $r->egfr ?: '-',
                    $r->acr ?: '-',
                    $r->uric_acid ?: '-',
                    $r->na_plus ?: '-',
                    $r->k_plus ?: '-',
                    $r->i_calcium ?: '-',
                    $r->phosphorus ?: '-',
                    $r->sgpt ?: '-',
                    $r->sgot ?: '-',
                    $r->alkp ?: '-',
                    $r->fib_score ?: '-',
                    $r->median_stiffness ?: '-',
                    $r->usg ?: '-',
                    $r->chol ?: '-',
                    $r->tg ?: '-',
                    $r->hdl ?: '-',
                    $r->ldl ?: '-',
                    $r->tsh ?: '-',
                    $r->t3 ?: '-',
                    $r->t4 ?: '-',
                    $r->vitamin_d25 ?: '-',
                    $r->vitamin_b12 ?: '-',
                    $r->s_cortisol ?: '-',
                    $r->dex_skip_test ?: '-',
                    $r->ophthalmic_ex ?: '-',
                    $r->foot_ev ?: '-',
                    $r->car_echo_ev ?: '-'
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function viewAttachment($id)
    {
        $record = PatientClinicalRecord::find($id);

        if (!$record) {
            $record = PatientClinicalRecord::where('patient_id', $id)
                ->whereNotNull('attachment')
                ->latest('id')
                ->first();
        }

        if (!$record || empty($record->attachment) || !Storage::disk('public')->exists($record->attachment)) {
            return back()->with('error', 'The requested attachment file was not found on the server.');
        }

        return Storage::disk('public')->response($record->attachment);
    }

    private function normalizeDateValue($value)
    {
        if (empty($value)) {
            return null;
        }
        $val = trim($value);
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }
        if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $val, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $val)) {
            return $val;
        }
        try {
            return \Carbon\Carbon::parse($val)->format('Y-m-d');
        } catch (\Exception $e) {
            return $val;
        }
    }

    private function normalizeBsppValue($value)
    {
        if ($value === null || trim((string)$value) === '') {
            return null;
        }
        $val = trim((string)$value);
        $val = preg_replace('/\.(?=\s|\(|$)/', '', $val);
        if (preg_match('/^(\d+(?:\.\d+)?)\s*(?:\(?\s*[rR]\s*\)?)?$/', $val, $m)) {
            $num = $m[1];
            return preg_match('/[rR]/i', $val) ? "{$num} (R)" : $num;
        }
        return $val;
    }
}

