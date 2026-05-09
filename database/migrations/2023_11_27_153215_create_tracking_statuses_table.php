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
        Schema::create('tracking_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shipment_id');
            $table->unsignedBigInteger('shipment_item_id');
            $table->text('satus_details');
            $table->string('employe_email')->nullable();
            $table->string('employe_name')->nullable();
            $table->timestamps();

            $table->foreign('shipment_id')->references('id')->on('shipment_datas')->onDelete('cascade');
            $table->foreign('shipment_item_id')->references('id')->on('shipment_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracking_statuses');
    }
};
