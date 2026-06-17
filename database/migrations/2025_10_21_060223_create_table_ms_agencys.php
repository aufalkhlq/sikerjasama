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
        Schema::create('ms_agencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->smallInteger("created_by")->nullable();
            $table->string("npwp")->nullable();
            $table->string("address")->nullable();
            $table->string("phone")->nullable();
            $table->string("nib")->nullable();
            $table->string("scan_npwp")->nullable();
            $table->string("scan_nib")->nullable();
            $table->string("scan_akta")->nullable();
            $table->string("status")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_agencies');
    }
};
