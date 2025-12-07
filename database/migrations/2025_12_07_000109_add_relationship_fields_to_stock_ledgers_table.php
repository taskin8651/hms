<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToStockLedgersTable extends Migration
{
    public function up()
    {
        Schema::table('stock_ledgers', function (Blueprint $table) {
            $table->unsignedBigInteger('item_id')->nullable();
            $table->foreign('item_id', 'item_fk_10774510')->references('id')->on('item_master_inventories');
        });
    }
}
