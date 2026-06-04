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
            $table->timestamp('last_used')->nullable();
            $table->integer('times_used')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_complexity_rules', function (Blueprint $table) {
            $table->dropColumn('last_used');
            $table->dropColumn('times_used');
        });
    }
};
