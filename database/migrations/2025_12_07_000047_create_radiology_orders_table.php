<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadiologyOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('radiology_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('order_date')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
