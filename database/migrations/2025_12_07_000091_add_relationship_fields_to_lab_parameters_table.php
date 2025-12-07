<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToLabParametersTable extends Migration
{
    public function up()
    {
        Schema::table('lab_parameters', function (Blueprint $table) {
            $table->unsignedBigInteger('test_id')->nullable();
            $table->foreign('test_id', 'test_fk_10774316')->references('id')->on('lab_tests');
        });
    }
}
