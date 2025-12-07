<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToScanUploadsTable extends Migration
{
    public function up()
    {
        Schema::table('scan_uploads', function (Blueprint $table) {
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->foreign('order_item_id', 'order_item_fk_10774401')->references('id')->on('radiology_orders');
            $table->unsignedBigInteger('uploaded_by_id')->nullable();
            $table->foreign('uploaded_by_id', 'uploaded_by_fk_10774403')->references('id')->on('users');
        });
    }
}
