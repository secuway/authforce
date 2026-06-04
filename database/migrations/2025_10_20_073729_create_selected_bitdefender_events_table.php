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
        Schema::create('selected_bitdefender_events', function (Blueprint $table) {
            $table->unsignedBigInteger('event_id')->primary();
            $table->timestamps();
            $table->foreign('event_id')->references('id')->on('bitdefender_events')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('selected_bitdefender_events');
    }
};
