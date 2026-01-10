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
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('complaint');
            $table->dateTime('complaint_date_time');
            $table->text('specs')->nullable();
            $table->text('diagnosis')->nullable();
            $table->enum('diagnosis_status', ['pending', 'declined', 'in_progress', 'completed'])->default('pending');
            $table->text('recommendations')->nullable();
            $table->date('date_release')->nullable();
            $table->string('office_concern')->nullable();
            $table->string('received_by')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('items_received')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repairs');
    }
};
