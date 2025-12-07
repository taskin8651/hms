<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockPurchasesTable extends Migration
{
    public function up()
    {
        Schema::create('stock_purchases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('invoice_no')->nullable();
            $table->string('supplier_name')->nullable();
            $table->datetime('purchase_date')->nullable();
            $table->integer('total_amount')->nullable();
            $table->longText('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
