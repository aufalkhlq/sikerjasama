<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cooperation_proposals_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_proposal_id');
            $table->string('status', 150);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('cooperation_proposal_id')
                ->references('id')->on('cooperation_proposals')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cooperation_proposals_status');
    }
};

