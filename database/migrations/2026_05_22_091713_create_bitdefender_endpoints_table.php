<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitdefender_endpoints', function (Blueprint $table) {
            $table->id();

            $table->string('endpoint_id')->unique();
            $table->string('name')->nullable()->index();
            $table->string('label')->nullable();
            $table->string('fqdn')->nullable()->index();
            $table->string('ip')->nullable()->index();

            $table->string('company_id')->nullable()->index();
            $table->string('company_name')->nullable()->index();

            $table->string('parent_id')->nullable()->index();
            $table->string('group_id')->nullable()->index();
            $table->unsignedTinyInteger('type')->nullable()->index();

            $table->boolean('managed')->nullable()->index();
            $table->boolean('managed_with_best')->nullable()->index();
            $table->boolean('online')->nullable()->index();

            $table->string('machine_type')->nullable();
            $table->string('operating_system')->nullable();
            $table->boolean('product_outdated')->nullable()->index();

            $table->timestamp('last_seen')->nullable()->index();
            $table->string('last_scan_name')->nullable();
            $table->string('policy_name')->nullable();

            $table->json('macs')->nullable();
            $table->json('inventory_path')->nullable();
            $table->json('raw')->nullable();

            $table->timestamp('synced_at')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'name']);
            $table->index(['online', 'managed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitdefender_endpoints');
    }
};
