<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {

            $table->id();

            // ================= UUID =================
            $table->uuid('uuid')->unique();

            // ================= BASIC INFO =================
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');

            // ================= DEMOGRAPHICS =================
            $table->date('birthdate'); // ✔ replaces age
            $table->enum('gender', ['Male', 'Female']);

            // 🔥 FIX: Use STRING instead of ENUM (prevents future bugs)
            $table->string('sector')->nullable();

            // ================= ADDITIONAL INFO =================
            $table->string('civil_status')->nullable();
            $table->string('religion')->nullable();
            $table->string('nationality')->nullable();

            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->string('education')->nullable();
            $table->string('employment_status')->nullable();
            $table->integer('household_size')->nullable();

            // ================= CONTACT =================
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();

            // ================= FAMILY =================
            $table->string('head_of_family')->nullable();
            $table->string('relationship')->nullable();
            $table->decimal('family_income', 10, 2)->nullable();

            // ================= CASE =================
            $table->string('assistance_type')->nullable();
            $table->text('case_description')->nullable();

            // ================= SPECIAL FLAGS =================
            $table->boolean('is_pwd')->default(false);
            $table->boolean('is_pregnant')->default(false);
            $table->boolean('is_senior')->default(false);
            $table->boolean('is_solo_parent')->default(false);
            $table->boolean('is_4ps')->default(false);
            $table->boolean('is_indigenous')->default(false);

            // ================= SYSTEM =================
            $table->timestamps();

            // ================= INDEX =================
            $table->index('uuid');
            $table->index('last_name');
            $table->index('sector');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
