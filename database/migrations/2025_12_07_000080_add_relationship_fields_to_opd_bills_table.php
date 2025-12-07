<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToOpdBillsTable extends Migration
{
    public function up()
    {
        Schema::table('opd_bills', function (Blueprint $table) {
            $table->unsignedBigInteger('opd_id')->nullable();
            $table->foreign('opd_id', 'opd_fk_10774115')->references('id')->on('opd_visits');
            $table->unsignedBigInteger('patient_id')->nullable();
            $table->foreign('patient_id', 'patient_fk_10774116')->references('id')->on('patients');
        });
    }
}
