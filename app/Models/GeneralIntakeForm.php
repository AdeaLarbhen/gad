<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GeneralIntakeForm extends Model
{
    protected $fillable = [
        'uuid',
        'date_of_interview',
        'intake_interview_no',
        'category',
        'other_referral',
        'client_surname',
        'client_given_name',
        'client_middle_name',
        'client_extension',
        'client_age',
        'client_sex',
        'client_nickname',
        'client_civil_status',
        'client_birthdate',
        'client_place_of_birth',
        'client_religion',
        'client_skills_hobby',
        'client_present_address',
        'client_landline',
        'client_mobile',
        'client_email',
        'client_educational_attainment',
        'client_trabaho',
        'client_buwanang_kita',
        'beneficiary_same_as_above',
        'beneficiary_surname',
        'beneficiary_given_name',
        'beneficiary_middle_name',
        'beneficiary_extension',
        'beneficiary_age',
        'beneficiary_sex',
        'beneficiary_relasyon',
        'beneficiary_civil_status',
        'beneficiary_birthdate',
        'beneficiary_place_of_birth',
        'beneficiary_religion',
        'beneficiary_trabaho',
        'beneficiary_skills_hobby',
        'beneficiary_buwanang_kita',
        'beneficiary_address',
        'family_composition',
        'supporting_info',
    ];

    protected $casts = [
        'date_of_interview' => 'date',
        'client_birthdate' => 'date',
        'beneficiary_birthdate' => 'date',
        'beneficiary_same_as_above' => 'boolean',
        'family_composition' => 'array',
        'category' => 'array',
        'supporting_info' => 'array',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (GeneralIntakeForm $form) {
            if (empty($form->uuid)) {
                $form->uuid = (string) Str::uuid();
            }
        });
    }
}
