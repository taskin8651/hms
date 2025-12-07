<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToInventoryItemReturnsTable extends Migration
{
    public function up()
    {
        Schema::table('inventory_item_returns', function (Blueprint $table) {
            $table->unsignedBigInteger('item_issue_id')->nullable();
            $table->foreign('item_issue_id', 'item_issue_fk_10774546')->references('id')->on('inventory_item_issues');
            $table->unsignedBigInteger('returned_by_id')->nullable();
            $table->foreign('returned_by_id', 'returned_by_fk_10774548')->references('id')->on('users');
        });
    }
}
