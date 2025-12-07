<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToTestOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::table('test_order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('test_order_id')->nullable();
            $table->foreign('test_order_id', 'test_order_fk_10774339')->references('id')->on('test_orders');
            $table->unsignedBigInteger('test_id')->nullable();
            $table->foreign('test_id', 'test_fk_10774340')->references('id')->on('lab_tests');
        });
    }
}
