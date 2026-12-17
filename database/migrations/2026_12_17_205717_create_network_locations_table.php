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
        Schema::create('network_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country');
            $table->string('city')->nullable();
            $table->string('category'); // flagship | future_african | international_hub
            $table->string('facility_type')->default('gateway'); // gateway | collection_hub
            $table->string('status')->default('planned'); // development | planned | potential | ready | live
            $table->string('operator_relationship')->default('tbd'); // group | partner | tbd
            $table->text('services')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('contact')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('cta_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['category', 'is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('network_locations');
    }
};
