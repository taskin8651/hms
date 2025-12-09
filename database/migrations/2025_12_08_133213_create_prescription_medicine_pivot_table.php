<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrescriptionMedicinePivotTable extends Migration
{
    public function up()
    {
        Schema::create('prescription_medicine_pivot', function (Blueprint $table) {
            $table->id();

            // foreign key to prescriptions table
            $table->unsignedBigInteger('prescription_id');
            $table->foreign('prescription_id')
                  ->references('id')
                  ->on('prescriptions')
                  ->onDelete('cascade');

            // Medicine fields (no master required)
            $table->string('medicine_name');
            $table->string('dose')->nullable();
            $table->string('frequency')->nullable();
            $table->string('duration')->nullable();
            $table->text('instructions')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('prescription_medicine_pivot');
    }
}
