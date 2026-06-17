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
        Schema::create('cooperation_proposal_audits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_proposal_id');
            $table->string('no_va')->nullable();
            $table->string('file_faktur_pajak_1')->nullable();
            $table->string('file_bukti_tf')->nullable();
            $table->string('file_faktur_pajak_2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cooperation_proposal_audits');
    }
};
