<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestResultDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('test_result_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->float('result_value', 15, 2)->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
