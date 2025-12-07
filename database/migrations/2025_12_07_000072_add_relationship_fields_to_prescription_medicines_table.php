<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToPrescriptionMedicinesTable extends Migration
{
    public function up()
    {
        Schema::table('prescription_medicines', function (Blueprint $table) {
            $table->unsignedBigInteger('prescription_id')->nullable();
            $table->foreign('prescription_id', 'prescription_fk_10774007')->references('id')->on('prescriptions');
        });
    }
}
