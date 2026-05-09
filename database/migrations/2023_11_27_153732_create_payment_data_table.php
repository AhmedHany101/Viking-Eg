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
        Schema::create('payment_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shipment_id');
            $table->unsignedBigInteger('shipment_item_id');
            $table->unsignedBigInteger('user_id');
            $table->string('employe_email')->nullable();
            $table->string('employe_name')->nullable();

            $table->decimal('car_price_le',30,0)->default(0);
            $table->decimal('car_price_eu',30,0)->default(0);
            $table->decimal('paid_car_price_le',30,0)->default(0);
            $table->decimal('paid_car_price_eu',30,0)->default(0);
            $table->decimal('remaing_car_price_le',30,0)->default(0);
            $table->decimal('remaing_car_price_eu',30,0)->default(0);

            $table->decimal('shipping_cost_le',30,0)->default(0);
            $table->decimal('shipping_cost_eu',30,0)->default(0);
            $table->decimal('paid_shipping_cost_le',30,0)->default(0);
            $table->decimal('paid_shipping_cost_eu',30,0)->default(0);
            $table->decimal('remaing_shipping_cost_le',30,0)->default(0);
            $table->decimal('remaing_shipping_cost_eu',30,0)->default(0);

            $table->decimal('conversion_commission_le',30,0)->default(0);
            $table->decimal('conversion_commission_eu',30,0)->default(0);
            $table->decimal('paid_conversion_commission_le',30,0)->default(0);
            $table->decimal('paid_conversion_commission_eu',30,0)->default(0);
            $table->decimal('remaing_conversion_commission_le',30,0)->default(0);
            $table->decimal('remaing_conversion_commission_eu',30,0)->default(0);

            
            $table->decimal('company_commission_le',30,0)->default(0);
            $table->decimal('company_commission_eu',30,0)->default(0);
            $table->decimal('paid_company_commission_le',30,0)->default(0);
            $table->decimal('paid_company_commission_eu',30,0)->default(0);
            $table->decimal('remaing_company_commission_le',30,0)->default(0);
            $table->decimal('remaing_company_commission_eu',30,0)->default(0);

           

            $table->decimal('customs_le',30,0)->default(0);
            $table->decimal('customs_eu',30,0)->default(0);
            $table->decimal('paid_customs_le',30,0)->default(0);
            $table->decimal('paid_customs_eu',30,0)->default(0);
            $table->decimal('remaing_customs_le',30,0)->default(0);
            $table->decimal('remaing_customs_eu',30,0)->default(0);

            $table->decimal('customs_clearance_commission_le',30,0)->default(0);
            $table->decimal('customs_clearance_commission_eu',30,0)->default(0);
            $table->decimal('paid_customs_clearance_commission_le',30,0)->default(0);
            $table->decimal('paid_customs_clearance_commission_eu',30,0)->default(0);
            $table->decimal('remaing_customs_clearance_commission_le',30,0)->default(0);
            $table->decimal('remaing_customs_clearance_commission_eu',30,0)->default(0);

            $table->decimal('grand_total_le',30,0)->default(0);
            $table->decimal('grand_total_eu',30,0)->default(0);

            $table->decimal('total_paid_le',30,0)->default(0);
            $table->decimal('total_paid_eu',30,0)->default(0);

            $table->decimal('total_remaing_le',30,0)->default(0);
            $table->decimal('total_remaing_eu',30,0)->default(0);


            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('shipment_id')->references('id')->on('shipment_datas')->onDelete('cascade');
            $table->foreign('shipment_item_id')->references('id')->on('shipment_items')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_data');
    }
};
