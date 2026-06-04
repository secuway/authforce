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
        Schema::table('usages', function (Blueprint $table) {
            $table->integer('days_count')->after('year');
            $table->decimal('total', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usages', function (Blueprint $table) {
            $table->dropColumn('days_count');
            $table->dropColumn('total');
        });
    }
};
