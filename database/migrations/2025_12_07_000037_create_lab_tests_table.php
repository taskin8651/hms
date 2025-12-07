<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabTestsTable extends Migration
{
    public function up()
    {
        Schema::create('lab_tests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('code')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->string('sample_type')->nullable();
            $table->longText('instructions')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
