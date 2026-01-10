<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table to change enum
        // This migration is mainly for MySQL/PostgreSQL compatibility
        // SQLite will use the updated migration file directly
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE repairs MODIFY COLUMN diagnosis_status ENUM('pending', 'declined', 'in_progress', 'completed') DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE repairs MODIFY COLUMN diagnosis_status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending'");
        }
    }
};
