<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryStockAdjustmentsTable extends Migration
{
    public function up()
    {
        Schema::create('inventory_stock_adjustments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('adjustment_type')->nullable();
            $table->string('qty')->nullable();
            $table->longText('reason')->nullable();
            $table->datetime('adjusted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
