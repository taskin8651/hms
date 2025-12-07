<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToTestResultDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('test_result_details', function (Blueprint $table) {
            $table->unsignedBigInteger('test_result_id')->nullable();
            $table->foreign('test_result_id', 'test_result_fk_10774361')->references('id')->on('test_result_entries');
            $table->unsignedBigInteger('parameter_id')->nullable();
            $table->foreign('parameter_id', 'parameter_fk_10774362')->references('id')->on('lab_parameters');
        });
    }
}
