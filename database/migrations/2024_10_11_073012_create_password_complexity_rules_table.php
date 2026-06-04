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
        Schema::create('password_complexity_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->integer('min_length')->default(8);
            $table->integer('min_uppercase')->default(1);
            $table->integer('min_lowercase')->default(1);
            $table->integer('min_numeric')->default(1);
            $table->integer('min_special')->default(1);
            $table->integer('max_numeric')->default(1);
            $table->integer('max_special')->default(1);
            $table->boolean('require_uppercase')->default(true);
            $table->boolean('require_lowercase')->default(true);
            $table->boolean('require_numeric')->default(true);
            $table->boolean('require_special')->default(true);
            $table->string('allowed_uppercase')->default('ABCDEFGHIJKLMNOPQRSTUVWXYZ');
            $table->string('allowed_lowercase')->default('abcdefghijklmnopqrstuvwxyz');
            $table->string('allowed_numeric')->default('0123456789');
            $table->string('allowed_special')->default('!@#$%^&*()-_=+[]{}|;:,.<>?');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_deletable')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_complexity_rules');
    }
};
