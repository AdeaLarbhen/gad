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
        Schema::table('clients', function (Blueprint $table) {

            if (! Schema::hasColumn('clients', 'birthdate')) {
                $table->date('birthdate')->nullable();
            }

            if (! Schema::hasColumn('clients', 'civil_status')) {
                $table->string('civil_status')->nullable();
            }

            if (! Schema::hasColumn('clients', 'religion')) {
                $table->string('religion')->nullable();
            }

            if (! Schema::hasColumn('clients', 'nationality')) {
                $table->string('nationality')->nullable();
            }

            if (! Schema::hasColumn('clients', 'occupation')) {
                $table->string('occupation')->nullable();
            }

            if (! Schema::hasColumn('clients', 'monthly_income')) {
                $table->string('monthly_income')->nullable();
            }

            if (! Schema::hasColumn('clients', 'education')) {
                $table->string('education')->nullable();
            }

            if (! Schema::hasColumn('clients', 'employment_status')) {
                $table->string('employment_status')->nullable();
            }

            if (! Schema::hasColumn('clients', 'sector')) {
                $table->string('sector')->nullable();
            }

            if (! Schema::hasColumn('clients', 'household_size')) {
                $table->integer('household_size')->nullable();
            }

            if (! Schema::hasColumn('clients', 'email')) {
                $table->string('email')->nullable();
            }

            if (! Schema::hasColumn('clients', 'head_of_family')) {
                $table->string('head_of_family')->nullable();
            }

            if (! Schema::hasColumn('clients', 'relationship')) {
                $table->string('relationship')->nullable();
            }

            if (! Schema::hasColumn('clients', 'family_income')) {
                $table->string('family_income')->nullable();
            }

            if (! Schema::hasColumn('clients', 'assistance_type')) {
                $table->string('assistance_type')->nullable();
            }

            if (! Schema::hasColumn('clients', 'case_description')) {
                $table->text('case_description')->nullable();
            }

            if (! Schema::hasColumn('clients', 'is_solo_parent')) {
                $table->boolean('is_solo_parent')->default(false);
            }

            if (! Schema::hasColumn('clients', 'is_4ps')) {
                $table->boolean('is_4ps')->default(false);
            }

            if (! Schema::hasColumn('clients', 'is_indigenous')) {
                $table->boolean('is_indigenous')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = [
            'birthdate',
            'civil_status',
            'religion',
            'nationality',
            'occupation',
            'monthly_income',
            'education',
            'employment_status',
            'sector',
            'household_size',
            'email',
            'head_of_family',
            'relationship',
            'family_income',
            'assistance_type',
            'case_description',
            'is_solo_parent',
            'is_4ps',
            'is_indigenous',
        ];

        Schema::table('clients', function (Blueprint $table) use ($columns) {
            $existingColumns = array_filter(
                $columns,
                fn ($column) => Schema::hasColumn('clients', $column)
            );

            if ($existingColumns !== []) {
                $table->dropColumn($existingColumns);
            }
        });
    }
};
