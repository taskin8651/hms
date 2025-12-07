<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToLabParameterRangesTable extends Migration
{
    public function up()
    {
        Schema::table('lab_parameter_ranges', function (Blueprint $table) {
            $table->unsignedBigInteger('parameter_id')->nullable();
            $table->foreign('parameter_id', 'parameter_fk_10774323')->references('id')->on('lab_parameters');
        });
    }
}
