<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierVendorMastersTable extends Migration
{
    public function up()
    {
        Schema::create('supplier_vendor_masters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->longText('address')->nullable();
            $table->string('gst_number')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
