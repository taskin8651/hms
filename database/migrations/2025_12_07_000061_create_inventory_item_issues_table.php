<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryItemIssuesTable extends Migration
{
    public function up()
    {
        Schema::create('inventory_item_issues', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('issue_date')->nullable();
            $table->string('issued_to')->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
