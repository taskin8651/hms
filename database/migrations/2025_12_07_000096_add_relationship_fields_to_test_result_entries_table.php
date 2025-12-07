<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToTestResultEntriesTable extends Migration
{
    public function up()
    {
        Schema::table('test_result_entries', function (Blueprint $table) {
            $table->unsignedBigInteger('test_order_item_id')->nullable();
            $table->foreign('test_order_item_id', 'test_order_item_fk_10774354')->references('id')->on('test_order_items');
        });
    }
}
