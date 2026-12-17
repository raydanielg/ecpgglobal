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
        Schema::table('partnership_enquiries', function (Blueprint $table) {
            $table->string('stakeholder_type')->nullable()->after('position');
            $table->string('shipment_origin')->nullable()->after('stakeholder_type');
            $table->string('shipment_destination')->nullable()->after('shipment_origin');
            $table->string('shipment_type')->nullable()->after('shipment_destination');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partnership_enquiries', function (Blueprint $table) {
            $table->dropColumn(['stakeholder_type', 'shipment_origin', 'shipment_destination', 'shipment_type']);
        });
    }
};
