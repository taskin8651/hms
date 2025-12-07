<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomsTable extends Migration
{
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('room_number')->nullable();
            $table->string('room_type')->nullable();
            $table->decimal('charges_per_day', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
