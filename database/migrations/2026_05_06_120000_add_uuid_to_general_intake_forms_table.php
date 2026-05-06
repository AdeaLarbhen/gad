<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_intake_forms', function (Blueprint $table) {
            if (! Schema::hasColumn('general_intake_forms', 'uuid')) {
                $table->uuid('uuid')->nullable()->unique()->after('id');
            }
        });

        foreach (DB::table('general_intake_forms')->whereNull('uuid')->get() as $row) {
            DB::table('general_intake_forms')->where('id', $row->id)->update([
                'uuid' => (string) Str::uuid(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('general_intake_forms', function (Blueprint $table) {
            if (Schema::hasColumn('general_intake_forms', 'uuid')) {
                $table->dropUnique(['uuid']);
                $table->dropColumn('uuid');
            }
        });
    }
};
