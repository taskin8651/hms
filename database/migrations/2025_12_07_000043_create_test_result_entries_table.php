<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestResultEntriesTable extends Migration
{
    public function up()
    {
        Schema::create('test_result_entries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('result_date')->nullable();
            $table->longText('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
