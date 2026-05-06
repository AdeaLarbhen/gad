<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('general_intake_forms')) {
            return;
        }

        Schema::create('general_intake_forms', function (Blueprint $table) {
            $table->id();
            $table->date('date_of_interview')->nullable();
            $table->string('intake_interview_no')->nullable();
            $table->json('category')->nullable();
            $table->string('other_referral')->nullable();

            $table->string('client_surname')->nullable();
            $table->string('client_given_name')->nullable();
            $table->string('client_middle_name')->nullable();
            $table->string('client_extension')->nullable();
            $table->string('client_age')->nullable();
            $table->string('client_sex')->nullable();
            $table->string('client_nickname')->nullable();
            $table->string('client_civil_status')->nullable();
            $table->date('client_birthdate')->nullable();
            $table->string('client_place_of_birth')->nullable();
            $table->string('client_religion')->nullable();
            $table->string('client_skills_hobby')->nullable();
            $table->text('client_present_address')->nullable();
            $table->string('client_landline')->nullable();
            $table->string('client_mobile')->nullable();
            $table->string('client_email')->nullable();
            $table->string('client_educational_attainment')->nullable();
            $table->string('client_trabaho')->nullable();
            $table->string('client_buwanang_kita')->nullable();

            $table->boolean('beneficiary_same_as_above')->default(false);
            $table->string('beneficiary_surname')->nullable();
            $table->string('beneficiary_given_name')->nullable();
            $table->string('beneficiary_middle_name')->nullable();
            $table->string('beneficiary_extension')->nullable();
            $table->string('beneficiary_age')->nullable();
            $table->string('beneficiary_sex')->nullable();
            $table->string('beneficiary_relasyon')->nullable();
            $table->string('beneficiary_civil_status')->nullable();
            $table->date('beneficiary_birthdate')->nullable();
            $table->string('beneficiary_place_of_birth')->nullable();
            $table->string('beneficiary_religion')->nullable();
            $table->string('beneficiary_trabaho')->nullable();
            $table->string('beneficiary_skills_hobby')->nullable();
            $table->string('beneficiary_buwanang_kita')->nullable();
            $table->text('beneficiary_address')->nullable();

            $table->json('family_composition')->nullable();
            $table->json('supporting_info')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_intake_forms');
    }
};
