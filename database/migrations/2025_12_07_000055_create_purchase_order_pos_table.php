<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderPosTable extends Migration
{
    public function up()
    {
        Schema::create('purchase_order_pos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('order_date')->nullable();
            $table->datetime('expected_date')->nullable();
            $table->string('status')->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
