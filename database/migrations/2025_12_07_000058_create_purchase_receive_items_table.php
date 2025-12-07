<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseReceiveItemsTable extends Migration
{
    public function up()
    {
        Schema::create('purchase_receive_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('received_qty')->nullable();
            $table->string('batch_number')->nullable();
            $table->datetime('expiry_date')->nullable();
            $table->decimal('mrp', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
