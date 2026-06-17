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
        Schema::table('users', function (Blueprint $table) {
            $table->string('prefix_title', 50)->nullable();
            $table->string('suffix_title', 50)->nullable();

            $table->string('employee_id_number', 30)->nullable(); // NIP
            $table->string('department', 100)->nullable();
            $table->string('type', 50)->nullable();               // e.g., Lecturer, Staff
            $table->string('rank', 20)->nullable();

            // Access & Position
            $table->string('functional_position', 100)->nullable(); // e.g., Lector
            $table->string('employment_status', 50)->nullable();    // e.g., Permanent, Contract
            $table->string('system_role', 50)->nullable();
            $table->string('no_wa', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
