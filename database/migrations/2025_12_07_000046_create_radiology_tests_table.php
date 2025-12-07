<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadiologyTestsTable extends Migration
{
    public function up()
    {
        Schema::create('radiology_tests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('code')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->string('modality')->nullable();
            $table->longText('instructions')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
