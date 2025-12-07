<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToLabTestsTable extends Migration
{
    public function up()
    {
        Schema::table('lab_tests', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id', 'category_fk_10774306')->references('id')->on('lab_test_categories');
        });
    }
}
