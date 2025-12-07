<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToPurchaseOrderPosTable extends Migration
{
    public function up()
    {
        Schema::table('purchase_order_pos', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id', 'supplier_fk_10774471')->references('id')->on('supplier_vendor_masters');
        });
    }
}
