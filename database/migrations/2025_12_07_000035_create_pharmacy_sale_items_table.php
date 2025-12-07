<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePharmacySaleItemsTable extends Migration
{
    public function up()
    {
        Schema::create('pharmacy_sale_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('batch_no')->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->decimal('total', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
