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
        Schema::create('kelengkapan_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->boolean("is_checked")->default(false);
            $table->foreignId('cooperation_proposal_id')->constrained('cooperation_proposals')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelengkapan_proposals');
    }
};
