<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBedAllocationsTable extends Migration
{
    public function up()
    {
        Schema::create('bed_allocations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('allocated_at')->nullable();
            $table->datetime('released_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
