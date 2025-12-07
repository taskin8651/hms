<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToRadiologyTestsTable extends Migration
{
    public function up()
    {
        Schema::table('radiology_tests', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id', 'category_fk_10774375')->references('id')->on('radiology_test_categories');
        });
    }
}
