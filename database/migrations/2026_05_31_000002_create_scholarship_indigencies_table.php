<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarship_indigencies', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('resident_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('application_status')->default('Pending');
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('revision_notes')->nullable();
            $table->text('approval_remarks')->nullable();
            $table->timestamp('resubmitted_at')->nullable();

            $table->date('application_date')->nullable();
            $table->string('applicant_surname')->nullable();
            $table->string('applicant_given_name')->nullable();
            $table->string('applicant_middle_name')->nullable();
            $table->string('applicant_extension')->nullable();
            $table->string('applicant_mobile')->nullable();
            $table->string('applicant_email')->nullable();
            $table->string('applicant_barangay')->nullable();

            $table->date('assessment_date')->nullable();
            $table->string('assessor_name')->nullable();

            $table->unsignedTinyInteger('household_score')->nullable();
            $table->unsignedTinyInteger('employment_score')->nullable();
            $table->unsignedTinyInteger('income_score')->nullable();
            $table->unsignedTinyInteger('family_size_score')->nullable();
            $table->unsignedTinyInteger('water_sanitation_score')->nullable();
            $table->unsignedTinyInteger('electricity_score')->nullable();
            $table->unsignedTinyInteger('assets_score')->nullable();
            $table->unsignedTinyInteger('vulnerability_score')->nullable();

            $table->unsignedTinyInteger('total_score')->nullable();
            $table->string('priority_category')->nullable();

            $table->string('client_attestation_name')->nullable();
            $table->string('client_relationship_to_applicant')->nullable();
            $table->date('client_attestation_date')->nullable();
            $table->date('assessment_conducted_date')->nullable();
            $table->string('reviewed_by_name')->nullable();
            $table->string('noted_by_name')->nullable();
            $table->string('verification_result')->nullable();
            $table->string('verification_reason')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index(['application_status', 'created_at'], 'si_status_created_idx');
            $table->index(['applicant_surname', 'applicant_given_name'], 'si_name_idx');
            $table->index(['total_score', 'priority_category'], 'si_score_category_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_indigencies');
    }
};
