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
        Schema::create('send_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('customer_name')->nullable();
            $table->string('customer_email');
            $table->string('message')->nullable();
            $table->string('password')->nullable();
            $table->string('token')->unique();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_size');
            $table->integer('total_files')->default(1);
            $table->integer('max_downloads')->default(1);
            $table->integer('downloads')->default(0);
            $table->dateTime('expires_at');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('send_files');
    }
};
