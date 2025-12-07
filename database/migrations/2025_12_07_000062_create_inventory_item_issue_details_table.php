<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryItemIssueDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('inventory_item_issue_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('issued_qty')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
