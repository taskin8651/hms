<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToRadiologyReportDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('radiology_report_details', function (Blueprint $table) {
            $table->unsignedBigInteger('radiology_report_id')->nullable();
            $table->foreign('radiology_report_id', 'radiology_report_fk_10774429')->references('id')->on('radiologys_reports');
        });
    }
}
