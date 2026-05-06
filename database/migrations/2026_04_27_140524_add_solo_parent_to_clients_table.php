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

            // ================================
            // SPECIAL CATEGORY FLAGS FIX
            // ================================

            if (! Schema::hasColumn('clients', 'is_solo_parent')) {
                $table->boolean('is_solo_parent')->default(false)->after('is_pregnant');
            }

            if (! Schema::hasColumn('clients', 'is_4ps')) {
                $table->boolean('is_4ps')->default(false)->after('is_solo_parent');
            }

            if (! Schema::hasColumn('clients', 'is_indigenous')) {
                $table->boolean('is_indigenous')->default(false)->after('is_4ps');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {

            if (Schema::hasColumn('clients', 'is_solo_parent')) {
                $table->dropColumn('is_solo_parent');
            }

            if (Schema::hasColumn('clients', 'is_4ps')) {
                $table->dropColumn('is_4ps');
            }

            if (Schema::hasColumn('clients', 'is_indigenous')) {
                $table->dropColumn('is_indigenous');
            }

        });
    }
};
