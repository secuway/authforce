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
        Schema::create('password_set_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->bigInteger('password_set_id')->unsigned();
            $table->foreign('password_set_id')->references('id')->on('password_sets')->onDelete('cascade');
            $table->bigInteger('complexity_rule_id')->unsigned()->nullable();
            $table->foreign('complexity_rule_id')->references('id')->on('password_complexity_rules')->onDelete('cascade');
            $table->bigInteger('main_category_id')->unsigned()->nullable();
            $table->foreign('main_category_id')->references('id')->on('password_set_categories')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_main_category')->default(false);
            $table->integer('order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_set_categories');
    }
};
