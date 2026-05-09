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
        Schema::create('shiping_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shipment_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('shipment_item_id');
            $table->string('main_contract')->nullable();
            $table->string('contract1')->nullable();
            $table->string('contract2')->nullable();
            $table->string('contract3')->nullable();
            $table->string('contract4')->nullable();


            $table->timestamps();

            $table->foreign('shipment_item_id')->references('id')->on('shipment_items')->onDelete('cascade');
            $table->foreign('shipment_id')->references('id')->on('shipment_datas')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shiping_documents');
    }
};
