<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToIpdBillItemsTable extends Migration
{
    public function up()
    {
        Schema::table('ipd_bill_items', function (Blueprint $table) {
            $table->unsignedBigInteger('ipd_bill_id')->nullable();
            $table->foreign('ipd_bill_id', 'ipd_bill_fk_10774158')->references('id')->on('ipd_bills');
            $table->unsignedBigInteger('billing_item_id')->nullable();
            $table->foreign('billing_item_id', 'billing_item_fk_10774159')->references('id')->on('billing_items');
        });
    }
}
