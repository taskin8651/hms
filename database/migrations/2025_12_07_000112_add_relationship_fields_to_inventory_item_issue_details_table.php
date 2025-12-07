<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToInventoryItemIssueDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('inventory_item_issue_details', function (Blueprint $table) {
            $table->unsignedBigInteger('item_issue_id')->nullable();
            $table->foreign('item_issue_id', 'item_issue_fk_10774539')->references('id')->on('inventory_item_issues');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->foreign('item_id', 'item_fk_10774540')->references('id')->on('item_master_inventories');
        });
    }
}
