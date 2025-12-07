<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSampleCollectionsTable extends Migration
{
    public function up()
    {
        Schema::create('sample_collections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('collected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
