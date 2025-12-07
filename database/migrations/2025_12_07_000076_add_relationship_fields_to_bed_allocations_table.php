<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToBedAllocationsTable extends Migration
{
    public function up()
    {
        Schema::table('bed_allocations', function (Blueprint $table) {
            $table->unsignedBigInteger('admission_id')->nullable();
            $table->foreign('admission_id', 'admission_fk_10774072')->references('id')->on('admissions');
            $table->unsignedBigInteger('bed_id')->nullable();
            $table->foreign('bed_id', 'bed_fk_10774073')->references('id')->on('beds');
        });
    }
}
