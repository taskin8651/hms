<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNursingNotesTable extends Migration
{
    public function up()
    {
        Schema::create('nursing_notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('recorded_at')->nullable();
            $table->string('bp')->nullable();
            $table->integer('pulse')->nullable();
            $table->integer('temperature')->nullable();
            $table->integer('spo_2')->nullable();
            $table->integer('respiration_rate')->nullable();
            $table->longText('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
