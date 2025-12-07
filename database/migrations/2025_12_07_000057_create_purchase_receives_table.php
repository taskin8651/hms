<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseReceivesTable extends Migration
{
    public function up()
    {
        Schema::create('purchase_receives', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('receive_date')->nullable();
            $table->datetime('received_by')->nullable();
            $table->string('status')->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
