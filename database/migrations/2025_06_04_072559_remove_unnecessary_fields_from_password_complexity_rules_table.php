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
        Schema::table('password_complexity_rules', function (Blueprint $table) {
            $table->dropColumn([
                'min_length',
                'min_uppercase',
                'min_lowercase',
                'min_numeric',
                'min_special',
                'max_numeric',
                'max_special',
                'require_uppercase',
                'require_lowercase',
                'require_numeric',
                'require_special',
                'allowed_uppercase',
                'allowed_lowercase',
                'allowed_numeric',
                'allowed_special'
            ]);
            $table->integer('length')->default(12)->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_complexity_rules', function (Blueprint $table) {
            $table->integer('min_length')->default(8)->after('name');
            $table->integer('min_uppercase')->default(1)->after('min_length');
            $table->integer('min_lowercase')->default(1)->after('min_uppercase');
            $table->integer('min_numeric')->default(1)->after('min_lowercase');
            $table->integer('min_special')->default(1)->after('min_numeric');
            $table->integer('max_numeric')->default(1)->after('min_special');
            $table->integer('max_special')->default(1)->after('max_numeric');
            $table->boolean('require_uppercase')->default(true)->after('max_special');
            $table->boolean('require_lowercase')->default(true)->after('require_uppercase');
            $table->boolean('require_numeric')->default(true)->after('require_lowercase');
            $table->boolean('require_special')->default(true)->after('require_numeric');
            $table->string('allowed_uppercase')->default('ABCDEFGHIJKLMNOPQRSTUVWXYZ')->after('require_special');
            $table->string('allowed_lowercase')->default('abcdefghijklmnopqrstuvwxyz')->after('allowed_uppercase');
            $table->string('allowed_numeric')->default('0123456789')->after('allowed_lowercase');
            $table->string('allowed_special')->default('!@#$%^&*()-_=+[]{}|;:,.<>?')->after('allowed_numeric');
            $table->dropColumn('length');
        });
    }
};
