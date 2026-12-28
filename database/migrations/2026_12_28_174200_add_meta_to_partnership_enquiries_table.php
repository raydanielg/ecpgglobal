<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partnership_enquiries', function (Blueprint $table) {
            $table->string('enquiry_type', 40)->default('partnership')->after('shipment_type');
            $table->json('meta')->nullable()->after('enquiry_type');
        });
    }

    public function down(): void
    {
        Schema::table('partnership_enquiries', function (Blueprint $table) {
            $table->dropColumn(['enquiry_type', 'meta']);
        });
    }
};
