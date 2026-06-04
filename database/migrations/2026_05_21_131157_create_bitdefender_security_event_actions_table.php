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
        Schema::create('bitdefender_security_event_actions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('bitdefender_security_event_id');

            $table->string('type')->index();
            $table->string('status')->default('pending')->index();

            $table->string('endpoint_id')->nullable()->index();
            $table->text('file_path')->nullable();

            $table->string('gravityzone_task_id')->nullable()->index();

            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamp('requested_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->foreign('bitdefender_security_event_id', 'bd_event_actions_event_fk')
                ->references('id')
                ->on('bitdefender_security_events')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitdefender_security_event_actions');
    }
};
