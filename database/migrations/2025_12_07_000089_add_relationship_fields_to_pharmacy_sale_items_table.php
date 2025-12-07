<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToPharmacySaleItemsTable extends Migration
{
    public function up()
    {
        Schema::table('pharmacy_sale_items', function (Blueprint $table) {
            $table->unsignedBigInteger('pharmacy_sale_id')->nullable();
            $table->foreign('pharmacy_sale_id', 'pharmacy_sale_fk_10774238')->references('id')->on('pharmacy_sales');
            $table->unsignedBigInteger('medicine_id')->nullable();
            $table->foreign('medicine_id', 'medicine_fk_10774239')->references('id')->on('medicines');
        });
    }
}
