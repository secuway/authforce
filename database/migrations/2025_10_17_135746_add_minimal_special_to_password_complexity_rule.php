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
            $table->boolean('minimal_special')->default(false)->after('genkey');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_complexity_rule', function (Blueprint $table) {
            $table->dropColumn('minimal_special');
        });
    }
};
