<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToNursingNoteDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('nursing_note_details', function (Blueprint $table) {
            $table->unsignedBigInteger('admission_id')->nullable();
            $table->foreign('admission_id', 'admission_fk_10774092')->references('id')->on('admissions');
        });
    }
}
