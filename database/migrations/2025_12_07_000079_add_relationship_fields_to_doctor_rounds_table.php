<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToDoctorRoundsTable extends Migration
{
    public function up()
    {
        Schema::table('doctor_rounds', function (Blueprint $table) {
            $table->unsignedBigInteger('admission_id')->nullable();
            $table->foreign('admission_id', 'admission_fk_10774098')->references('id')->on('admissions');
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->foreign('doctor_id', 'doctor_fk_10774099')->references('id')->on('doctors');
        });
    }
}
