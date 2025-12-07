<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockAdjustmentsTable extends Migration
{
    public function up()
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type')->nullable();
            $table->integer('quantity')->nullable();
            $table->longText('reason')->nullable();
            $table->datetime('adjusted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
