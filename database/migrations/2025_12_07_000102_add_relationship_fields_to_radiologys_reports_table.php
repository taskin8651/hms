<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToRadiologysReportsTable extends Migration
{
    public function up()
    {
        Schema::table('radiologys_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->foreign('order_item_id', 'order_item_fk_10774419')->references('id')->on('radiology_orders');
            $table->unsignedBigInteger('radiologist_id')->nullable();
            $table->foreign('radiologist_id', 'radiologist_fk_10774421')->references('id')->on('doctors');
        });
    }
}
