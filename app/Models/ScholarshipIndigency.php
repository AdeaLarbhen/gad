<?php

namespace App\Models;

use App\Models\Concerns\HasApprovalWorkflow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ScholarshipIndigency extends Model
{
    use HasApprovalWorkflow;

    protected $fillable = [
        'uuid',
        'resident_id',
        'submitted_by',
        'application_status',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'revision_notes',
        'approval_remarks',
        'resubmitted_at',
        'application_date',
        'applicant_surname',
        'applicant_given_name',
        'applicant_middle_name',
        'applicant_extension',
        'applicant_mobile',
        'applicant_email',
        'applicant_barangay',
        'assessment_date',
        'assessor_name',
        'household_score',
        'employment_score',
        'income_score',
        'family_size_score',
        'water_sanitation_score',
        'electricity_score',
        'assets_score',
        'vulnerability_score',
        'total_score',
        'priority_category',
        'client_attestation_name',
        'client_relationship_to_applicant',
        'client_attestation_date',
        'assessment_conducted_date',
        'reviewed_by_name',
        'noted_by_name',
        'verification_result',
        'verification_reason',
        'remarks',
    ];

    protected $casts = [
        'application_date' => 'date',
        'assessment_date' => 'date',
        'client_attestation_date' => 'date',
        'assessment_conducted_date' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'resubmitted_at' => 'datetime',
    ];

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (ScholarshipIndigency $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
