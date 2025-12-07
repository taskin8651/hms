<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToInventoryStockAdjustmentsTable extends Migration
{
    public function up()
    {
        Schema::table('inventory_stock_adjustments', function (Blueprint $table) {
            $table->unsignedBigInteger('item_id')->nullable();
            $table->foreign('item_id', 'item_fk_10774521')->references('id')->on('item_master_inventories');
            $table->unsignedBigInteger('adjusted_by_id')->nullable();
            $table->foreign('adjusted_by_id', 'adjusted_by_fk_10774525')->references('id')->on('users');
        });
    }
}
