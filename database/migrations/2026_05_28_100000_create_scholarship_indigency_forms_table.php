<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('scholarship_indigency_forms')) {
            return;
        }

        Schema::create('scholarship_indigency_forms', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->nullable();

            // Assessment date & reference
            $table->date('assessment_date')->nullable();
            $table->string('reference_no')->nullable();

            // Applicant info
            $table->string('applicant_surname')->nullable();
            $table->string('applicant_given_name')->nullable();
            $table->string('applicant_middle_name')->nullable();
            $table->string('applicant_extension')->nullable();
            $table->string('applicant_age')->nullable();
            $table->string('applicant_sex')->nullable();
            $table->string('applicant_civil_status')->nullable();
            $table->date('applicant_birthdate')->nullable();
            $table->text('applicant_address')->nullable();
            $table->string('applicant_mobile')->nullable();
            $table->string('applicant_school')->nullable();
            $table->string('applicant_course')->nullable();
            $table->string('applicant_year_level')->nullable();
            $table->string('applicant_gwa')->nullable();

            // Parent / Guardian info
            $table->string('parent_name')->nullable();
            $table->string('parent_relationship')->nullable();
            $table->string('parent_occupation')->nullable();
            $table->string('parent_monthly_income')->nullable();

            // IAS Scorecard scores (8 categories)
            $table->tinyInteger('score_housing')->nullable();       // 1-3
            $table->tinyInteger('score_employment')->nullable();    // 1-3
            $table->tinyInteger('score_income')->nullable();        // 1-3
            $table->tinyInteger('score_family_size')->nullable();   // 1-3
            $table->tinyInteger('score_water_sanitation')->nullable(); // 1-3
            $table->tinyInteger('score_electricity')->nullable();   // 1-3
            $table->tinyInteger('score_assets')->nullable();        // 1-3
            $table->tinyInteger('score_vulnerability')->nullable(); // 1-2

            // Computed total & category
            $table->tinyInteger('total_score')->nullable();
            $table->string('indigency_category')->nullable(); // A, B, C

            // Signatories
            $table->string('client_name_signatory')->nullable();
            $table->string('client_relationship')->nullable();
            $table->date('client_signature_date')->nullable();
            $table->date('assessment_conducted_date')->nullable();
            $table->string('caseworker_name')->nullable();

            // Verifier result
            $table->string('verifier_result')->nullable(); // priority / further_validation / disqualified
            $table->string('disqualification_reason')->nullable();

            // Remarks / notes
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_indigency_forms');
    }
};
