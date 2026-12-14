<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_urls', function (Blueprint $table) {
            $table->id();
            $table->string('url')->unique();
            $table->string('path');
            $table->string('label');
            $table->string('source')->default('page');
            $table->integer('http_status')->nullable();
            $table->string('title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->boolean('noindex')->default(false);
            $table->unsignedTinyInteger('jsonld_count')->default(0);
            $table->unsignedTinyInteger('h1_count')->default(0);
            $table->json('issues')->nullable();
            $table->string('fetched_url')->nullable();
            $table->string('fetch_error')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->json('inspection')->nullable();
            $table->timestamp('inspected_at')->nullable();
            $table->timestamp('indexnow_submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_urls');
    }
};
