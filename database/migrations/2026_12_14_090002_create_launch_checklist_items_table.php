<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('launch_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('category');
            $table->string('label');
            $table->string('hint')->nullable();
            $table->boolean('auto')->default(false);
            $table->boolean('required')->default(true);
            $table->string('status')->default('pending'); // pending, passed, failed
            $table->text('detail')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('launch_checklist_items');
    }
};
