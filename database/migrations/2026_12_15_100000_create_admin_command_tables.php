<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('suspended_at')->nullable()->index();
            $table->timestamp('last_login_at')->nullable();
        });

        Schema::table('partnership_enquiries', function (Blueprint $table) {
            $table->timestamp('follow_up_at')->nullable()->index();
        });

        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->index();
            $table->string('email')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('result')->default('success');
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['type', 'created_at']);
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('to');
            $table->string('subject');
            $table->string('mailable')->nullable();
            $table->string('status')->default('sent')->index();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['suspended_at', 'last_login_at']);
        });

        Schema::table('partnership_enquiries', function (Blueprint $table) {
            $table->dropColumn('follow_up_at');
        });

        Schema::dropIfExists('security_events');
        Schema::dropIfExists('email_logs');
    }
};
