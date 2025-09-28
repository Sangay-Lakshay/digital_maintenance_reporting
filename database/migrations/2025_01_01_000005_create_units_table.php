<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUnitsTable extends Migration
{
    public function up()
    {
        Schema::create('units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('property_id');
            $table->string('unit_code');
            $table->string('level');
            $table->timestamps();
            
            $table->index('property_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('units');
    }
}