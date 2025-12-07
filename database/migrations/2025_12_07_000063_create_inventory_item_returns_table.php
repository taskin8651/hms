<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryItemReturnsTable extends Migration
{
    public function up()
    {
        Schema::create('inventory_item_returns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('returned_qty')->nullable();
            $table->datetime('return_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
