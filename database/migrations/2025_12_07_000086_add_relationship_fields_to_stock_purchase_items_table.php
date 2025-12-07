<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToStockPurchaseItemsTable extends Migration
{
    public function up()
    {
        Schema::table('stock_purchase_items', function (Blueprint $table) {
            $table->unsignedBigInteger('stock_purchase_id')->nullable();
            $table->foreign('stock_purchase_id', 'stock_purchase_fk_10774205')->references('id')->on('stock_purchases');
            $table->unsignedBigInteger('medicine_id')->nullable();
            $table->foreign('medicine_id', 'medicine_fk_10774206')->references('id')->on('medicines');
        });
    }
}
