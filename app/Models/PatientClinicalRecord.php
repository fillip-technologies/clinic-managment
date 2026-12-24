<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatientClinicalRecord extends Model
{
    use SoftDeletes;
    
      protected $table = 'patient_clinical_records';
      protected $fillable = [
        'patient_id',
        'record_date',
        'newly_detected',
        'duration_of_diabetes',
        'insuline_brand',
        'insuline_unit',
        'start_insulin_date',
        'stop_insulin_date',
        'c_peptide',
        'insulin_antibodies',
        'mody_biomarkers',
        'attachment',
        'height_cm',
        'weight_kg',
        'bmi',
        'waist_height_ratio',
        'bmi_group',
        'waist_cm',
        'hip_cm',
        'waist_hip_ratio',
        'social_class',
        'income_class',
        'education',
        'physical_activity',
        'veg_nonveg',
        'htn',
        'sbp',
        'dbp',
        'hb_percent',
        'plt',
        'mcv',
        'creatinine',
        'egfr',
        'acr',
        'uric_acid',
        'urine_cast_cell',
        'na_plus',
        'k_plus',
        'i_calcium',
        'phosphorus',
        'sgpt',
        'sgot',
        'alkp',
        'hiv',
        'hbsag',
        'hcv',
        'fib_score',
        'fib_scan',
        'median_stiffness',
        'temprature',
        'usg',
        'chol',
        'tg',
        'hdl',
        'ldl',
        'bsf',
        'bspp',
        'hba1c',
        'tsh',
        't3',
        't4',
        'vitamin_d25',
        'vitamin_b12',
        's_cortisol',
        'dex_skip_test',
        'ophthalmic_ex',
        'foot_ev',
        'car_echo_ev',
        'diabetes',
        'hypertension',
        'obesity',
        'infection'
    ];

    protected $casts = [
        'record_date' => 'date',
        'temprature' => 'decimal:2',
    ];

    public function patient(){
        return $this->belongsTo(Patient::class);
    }

    /**
     * A patient's current insulin dates and status, worked out from all of their visits.
     * Each date is the most recent one filled in, since follow-up visits often leave them blank.
     *
     * @return array{start: ?\Carbon\Carbon, stop: ?\Carbon\Carbon, status: string}
     */
    public static function insulinCourse(\Illuminate\Support\Collection $visits): array
    {
        $visits = $visits->sortBy([['record_date', 'desc'], ['id', 'desc']]);
        $latest = function (string $field) use ($visits) {
            $value = $visits->pluck($field)->first(fn ($v) => !empty($v));

            return $value ? \Carbon\Carbon::parse($value) : null;
        };
        $start = $latest('start_insulin_date');
        $stop = $latest('stop_insulin_date');

        // A stop date before the current start belongs to an earlier course: insulin was restarted
        if ($start && $stop && $stop->lt($start)) {
            $stop = null;
        }

        if ($start && (!$stop || $stop->gt(now()->startOfDay()))) {
            $status = 'On insulin';
        } elseif ($stop) {
            $status = 'Stopped';
        } else {
            $status = 'No start date';
        }

        return compact('start', 'stop', 'status');
    }

}
