<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdBillsTable extends Migration
{
    public function up()
    {
        Schema::create('opd_bills', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('bill_date')->nullable();
            $table->decimal('total_amount', 15, 2)->nullable();
            $table->decimal('discount', 15, 2)->nullable();
            $table->integer('paid_amount')->nullable();
            $table->string('payment_method')->nullable();
            $table->longText('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
