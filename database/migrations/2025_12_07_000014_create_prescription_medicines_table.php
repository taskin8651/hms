<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrescriptionMedicinesTable extends Migration
{
    public function up()
    {
        Schema::create('prescription_medicines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('medicine_name')->nullable();
            $table->string('dose')->nullable();
            $table->string('frequency')->nullable();
            $table->string('duration')->nullable();
            $table->longText('instructions')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
