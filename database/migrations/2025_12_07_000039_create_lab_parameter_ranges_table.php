<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabParameterRangesTable extends Migration
{
    public function up()
    {
        Schema::create('lab_parameter_ranges', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('gender')->nullable();
            $table->float('min_value', 15, 2)->nullable();
            $table->float('max_value', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
