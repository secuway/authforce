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
        Schema::create('bitdefender_security_events', function (Blueprint $table) {
            $table->id();
            $table->string('module');
            $table->string('bitdefender_id');
            $table->string('computer_name');
            $table->string('computer_ip');
            $table->string('computer_id');
            $table->string('status')->default('active');
            $table->boolean('mail_sent')->default(false);
            $table->text('event_response')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitdefender_security_events');
    }
};
