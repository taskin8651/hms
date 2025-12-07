<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadiologysReportsTable extends Migration
{
    public function up()
    {
        Schema::create('radiologys_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('report_date')->nullable();
            $table->longText('impression')->nullable();
            $table->longText('findings')->nullable();
            $table->longText('recommendations')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
