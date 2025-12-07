<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorRoundsTable extends Migration
{
    public function up()
    {
        Schema::create('doctor_rounds', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('round_time')->nullable();
            $table->longText('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
