<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockPurchaseItemsTable extends Migration
{
    public function up()
    {
        Schema::create('stock_purchase_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('quantity')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('batch_no')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->decimal('mrp', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
