<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdBillsTable extends Migration
{
    public function up()
    {
        Schema::create('ipd_bills', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('bill_date')->nullable();
            $table->integer('total_amount')->nullable();
            $table->string('discount')->nullable();
            $table->integer('paid_amount')->nullable();
            $table->string('payment_method')->nullable();
            $table->longText('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
