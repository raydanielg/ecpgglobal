<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // First-party, consent-gated website analytics events.
        // Privacy by design: no raw IP addresses — the session_id is a
        // daily-rotating SHA-1 of IP+UA+date and cannot track visitors
        // across days.
        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->string('event', 32)->index(); // page_view, cta_click, form_start, form_submit, form_error
            $table->string('session_id', 40)->index();
            $table->string('path')->index();
            $table->string('referrer_host')->nullable()->index();
            $table->string('device_type', 16)->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->index();

            $table->index(['event', 'created_at']);
            $table->index(['path', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_events');
    }
};
