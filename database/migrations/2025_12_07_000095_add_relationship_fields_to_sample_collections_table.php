<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToSampleCollectionsTable extends Migration
{
    public function up()
    {
        Schema::table('sample_collections', function (Blueprint $table) {
            $table->unsignedBigInteger('test_order_item_id')->nullable();
            $table->foreign('test_order_item_id', 'test_order_item_fk_10774347')->references('id')->on('test_order_items');
            $table->unsignedBigInteger('collected_by_id')->nullable();
            $table->foreign('collected_by_id', 'collected_by_fk_10774348')->references('id')->on('users');
        });
    }
}
