<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdVisitsTable extends Migration
{
    public function up()
    {
        Schema::create('opd_visits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('visit_date')->nullable();
            $table->longText('symptoms')->nullable();
            $table->longText('diagnosis')->nullable();
            $table->string('vitals')->nullable();
            $table->longText('notes')->nullable();
            $table->date('followup_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
