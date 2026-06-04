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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('zip_code')->nullable()->after('location');
            $table->string('city')->nullable()->after('zip_code');
            $table->string('street')->nullable()->after('city');
            $table->string('house_number')->nullable()->after('street');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('zip_code');
            $table->dropColumn('city');
            $table->dropColumn('street');
            $table->dropColumn('house_number');
        });
    }
};
