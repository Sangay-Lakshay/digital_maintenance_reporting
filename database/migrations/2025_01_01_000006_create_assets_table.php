<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetsTable extends Migration
{
    public function up()
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('property_id');
            $table->bigInteger('unit_id');
            $table->string('name');
            $table->string('category');
            $table->string('serial_no')->nullable();
            $table->string('status'); // Using string instead of enum
            $table->timestamps();
            
            $table->index('property_id');
            $table->index('unit_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('assets');
    }
}