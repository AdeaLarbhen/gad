<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {

            /*
            |----------------------------------------------------------
            | SPECIAL CATEGORIES FIX (DASHBOARD COUNTERS)
            |----------------------------------------------------------
            */

            // Ensure all boolean flags exist + consistent defaults
            if (! Schema::hasColumn('clients', 'is_pwd')) {
                $table->boolean('is_pwd')->default(false)->after('case_description');
            }

            if (! Schema::hasColumn('clients', 'is_senior')) {
                $table->boolean('is_senior')->default(false)->after('is_pwd');
            }

            if (! Schema::hasColumn('clients', 'is_pregnant')) {
                $table->boolean('is_pregnant')->default(false)->after('is_senior');
            }

            /* 🔥 THIS IS THE CRITICAL FIX (SOLO PARENT) */
            if (! Schema::hasColumn('clients', 'is_solo_parent')) {
                $table->boolean('is_solo_parent')->default(false)->after('is_pregnant');
            }

            if (! Schema::hasColumn('clients', 'is_4ps')) {
                $table->boolean('is_4ps')->default(false)->after('is_solo_parent');
            }

            if (! Schema::hasColumn('clients', 'is_indigenous')) {
                $table->boolean('is_indigenous')->default(false)->after('is_4ps');
            }

            /*
            |----------------------------------------------------------
            | SAFETY INDEX (OPTIONAL BUT GOOD FOR DASHBOARD SPEED)
            |----------------------------------------------------------
            */
            if (! $this->hasIndex('clients', 'clients_is_pwd_index')) {
                $table->index('is_pwd');
            }

            if (! $this->hasIndex('clients', 'clients_is_senior_index')) {
                $table->index('is_senior');
            }

            if (! $this->hasIndex('clients', 'clients_is_solo_parent_index')) {
                $table->index('is_solo_parent');
            }

            if (! $this->hasIndex('clients', 'clients_is_indigenous_index')) {
                $table->index('is_indigenous');
            }

            /*
            |----------------------------------------------------------
            | AGE SUPPORT (ONLY IF MISSING)
            |----------------------------------------------------------
            */
            if (! Schema::hasColumn('clients', 'birthdate')) {
                $table->date('birthdate')->nullable()->after('last_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {

            if ($this->hasIndex('clients', 'clients_is_pwd_index')) {
                $table->dropIndex(['is_pwd']);
            }

            if ($this->hasIndex('clients', 'clients_is_senior_index')) {
                $table->dropIndex(['is_senior']);
            }

            if ($this->hasIndex('clients', 'clients_is_solo_parent_index')) {
                $table->dropIndex(['is_solo_parent']);
            }

            if ($this->hasIndex('clients', 'clients_is_indigenous_index')) {
                $table->dropIndex(['is_indigenous']);
            }

            // Optional rollback (safe remove)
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

    private function hasIndex(string $table, string $indexName): bool
    {
        return collect(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]))->isNotEmpty();
    }
};
