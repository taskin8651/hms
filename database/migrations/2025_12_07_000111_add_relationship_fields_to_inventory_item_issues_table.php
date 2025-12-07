<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToInventoryItemIssuesTable extends Migration
{
    public function up()
    {
        Schema::table('inventory_item_issues', function (Blueprint $table) {
            $table->unsignedBigInteger('issued_by_id')->nullable();
            $table->foreign('issued_by_id', 'issued_by_fk_10774533')->references('id')->on('users');
        });
    }
}
