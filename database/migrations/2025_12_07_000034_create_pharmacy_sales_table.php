<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePharmacySalesTable extends Migration
{
    public function up()
    {
        Schema::create('pharmacy_sales', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('sale_no')->nullable();
            $table->datetime('sale_date')->nullable();
            $table->decimal('total_amount', 15, 2)->nullable();
            $table->decimal('discount', 15, 2)->nullable();
            $table->decimal('paid_amount', 15, 2)->nullable();
            $table->string('payment_method')->nullable();
            $table->longText('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
