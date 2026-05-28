<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ScholarshipIndigencyForm extends Model
{
    protected $fillable = [
        'uuid',
        'assessment_date',
        'reference_no',
        'applicant_surname',
        'applicant_given_name',
        'applicant_middle_name',
        'applicant_extension',
        'applicant_age',
        'applicant_sex',
        'applicant_civil_status',
        'applicant_birthdate',
        'applicant_address',
        'applicant_mobile',
        'applicant_school',
        'applicant_course',
        'applicant_year_level',
        'applicant_gwa',
        'parent_name',
        'parent_relationship',
        'parent_occupation',
        'parent_monthly_income',
        'score_housing',
        'score_employment',
        'score_income',
        'score_family_size',
        'score_water_sanitation',
        'score_electricity',
        'score_assets',
        'score_vulnerability',
        'total_score',
        'indigency_category',
        'client_name_signatory',
        'client_relationship',
        'client_signature_date',
        'assessment_conducted_date',
        'caseworker_name',
        'verifier_result',
        'disqualification_reason',
        'remarks',
    ];

    protected $casts = [
        'assessment_date'          => 'date',
        'applicant_birthdate'      => 'date',
        'client_signature_date'    => 'date',
        'assessment_conducted_date'=> 'date',
        'score_housing'            => 'integer',
        'score_employment'         => 'integer',
        'score_income'             => 'integer',
        'score_family_size'        => 'integer',
        'score_water_sanitation'   => 'integer',
        'score_electricity'        => 'integer',
        'score_assets'             => 'integer',
        'score_vulnerability'      => 'integer',
        'total_score'              => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (ScholarshipIndigencyForm $form) {
            if (empty($form->uuid)) {
                $form->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Compute total score from individual scores.
     */
    public function computedTotal(): int
    {
        return (int) (
            ($this->score_housing ?? 0) +
            ($this->score_employment ?? 0) +
            ($this->score_income ?? 0) +
            ($this->score_family_size ?? 0) +
            ($this->score_water_sanitation ?? 0) +
            ($this->score_electricity ?? 0) +
            ($this->score_assets ?? 0) +
            ($this->score_vulnerability ?? 0)
        );
    }

    /**
     * Derive indigency category label from total score.
     */
    public function categoryLabel(): string
    {
        $score = $this->total_score ?? $this->computedTotal();

        if ($score <= 12) return 'Category A (High Priority)';
        if ($score <= 17) return 'Category B (Medium Priority)';
        return 'Category C (Low Priority)';
    }

    /**
     * Category letter only.
     */
    public function categoryLetter(): string
    {
        $score = $this->total_score ?? $this->computedTotal();

        if ($score <= 12) return 'A';
        if ($score <= 17) return 'B';
        return 'C';
    }

    /**
     * Full applicant display name.
     */
    public function fullName(): string
    {
        return trim(
            ($this->applicant_surname ?? '') . ', ' .
            ($this->applicant_given_name ?? '') . ' ' .
            ($this->applicant_middle_name ?? '')
        );
    }
}
