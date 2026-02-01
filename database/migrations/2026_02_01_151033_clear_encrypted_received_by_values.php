<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Clear all encrypted received_by values (they look like hashes)
        // This will reset them so they can be set with actual admin names going forward
        DB::table('repairs')
            ->whereNotNull('received_by')
            ->where('received_by', 'LIKE', '%a%')
            ->where('received_by', 'LIKE', '%e%')
            ->whereRaw('LENGTH(received_by) > 50')
            ->update(['received_by' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cannot reverse this migration as we don't have the original encrypted values
    }
};
