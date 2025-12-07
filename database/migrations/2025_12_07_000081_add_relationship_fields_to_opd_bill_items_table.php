<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToOpdBillItemsTable extends Migration
{
    public function up()
    {
        Schema::table('opd_bill_items', function (Blueprint $table) {
            $table->unsignedBigInteger('opd_bill_id')->nullable();
            $table->foreign('opd_bill_id', 'opd_bill_fk_10774129')->references('id')->on('opd_bills');
            $table->unsignedBigInteger('billing_item_id')->nullable();
            $table->foreign('billing_item_id', 'billing_item_fk_10774130')->references('id')->on('billing_items');
        });
    }
}
