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
        // Create units table
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Create sub_units table
        Schema::create('sub_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('acronym');
            $table->timestamps();
        });

        // Insert RPH as the default unit
        DB::table('units')->insert([
            'name' => 'RPH',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Get the RPH unit ID
        $rphId = DB::table('units')->where('name', 'RPH')->first()->id;

        // Insert all departments as sub-units under RPH
        $departments = [
            ['acronym' => 'RPRMD', 'name' => 'Regional Personnel and Records Management Division'],
            ['acronym' => 'RID', 'name' => 'Regional Intelligence Division'],
            ['acronym' => 'ROMD', 'name' => 'Regional Operation Management Division'],
            ['acronym' => 'RLRDD', 'name' => 'Regional Logistics and Research and Development Division'],
            ['acronym' => 'RCADD', 'name' => 'Regional Community Affairs and Development Division'],
            ['acronym' => 'RCD', 'name' => 'Regional Comptrollership Division'],
            ['acronym' => 'RIDMD', 'name' => 'Regional Investigation and Detective Management Division'],
            ['acronym' => 'RPSMD', 'name' => 'Regional Plans and Strategy Management Division'],
            ['acronym' => 'RLDDD', 'name' => 'Regional Learning and Doctrine Development Division'],
            ['acronym' => 'RICTMD', 'name' => 'Regional Information and Communication Technology Management Division'],
            ['acronym' => 'RHSU', 'name' => 'Regional Headquarters Support Unit'],
        ];

        foreach ($departments as $dept) {
            DB::table('sub_units')->insert([
                'unit_id' => $rphId,
                'acronym' => $dept['acronym'],
                'name' => $dept['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_units');
        Schema::dropIfExists('units');
    }
};
