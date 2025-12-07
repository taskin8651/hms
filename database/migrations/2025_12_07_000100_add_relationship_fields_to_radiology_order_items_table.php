<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToRadiologyOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::table('radiology_order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('radiology_order_id')->nullable();
            $table->foreign('radiology_order_id', 'radiology_order_fk_10774393')->references('id')->on('radiology_orders');
            $table->unsignedBigInteger('test_id')->nullable();
            $table->foreign('test_id', 'test_fk_10774394')->references('id')->on('radiology_tests');
        });
    }
}
