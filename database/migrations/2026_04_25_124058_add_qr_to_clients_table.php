<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // QR SYSTEM NOW USES UUID
        // No qr_code column needed anymore
    }

    public function down(): void
    {
        // Nothing to rollback
    }
};
