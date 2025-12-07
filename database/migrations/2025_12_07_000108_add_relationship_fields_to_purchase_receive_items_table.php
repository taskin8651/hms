<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToPurchaseReceiveItemsTable extends Migration
{
    public function up()
    {
        Schema::table('purchase_receive_items', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_receive_id')->nullable();
            $table->foreign('purchase_receive_id', 'purchase_receive_fk_10774499')->references('id')->on('purchase_receives');
            $table->unsignedBigInteger('purchase_order_item_id')->nullable();
            $table->foreign('purchase_order_item_id', 'purchase_order_item_fk_10774500')->references('id')->on('purchase_order_items');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->foreign('item_id', 'item_fk_10774501')->references('id')->on('item_master_inventories');
        });
    }
}
