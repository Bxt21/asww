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
        Schema::table('repairs', function (Blueprint $table) {
            // Remove shipping-related fields
            $table->dropColumn(['shipping_receipt_path', 'delivery_method']);
            
            // Add unit and sub_unit foreign keys
            $table->foreignId('unit_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
            $table->foreignId('sub_unit_id')->nullable()->after('unit_id')->constrained()->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            // Remove unit fields
            $table->dropForeign(['unit_id']);
            $table->dropForeign(['sub_unit_id']);
            $table->dropColumn(['unit_id', 'sub_unit_id']);
            
            // Restore shipping fields
            $table->text('shipping_receipt_path')->nullable();
            $table->string('delivery_method')->nullable();
        });
    }
};
