<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScanUploadsTable extends Migration
{
    public function up()
    {
        Schema::create('scan_uploads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->datetime('uploaded_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
