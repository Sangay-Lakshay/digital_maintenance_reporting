<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaintenanceRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('tenant_id');
            $table->bigInteger('property_id');
            $table->bigInteger('unit_id');
            $table->bigInteger('asset_id')->nullable();
            $table->string('title');
            $table->text('description');
            $table->string('category');
            $table->integer('sla_hours');
            $table->datetime('reported_at');
            $table->bigInteger('triaged_by')->nullable();
            $table->datetime('triaged_at')->nullable();
            $table->bigInteger('approved_quote_id')->nullable();
            $table->datetime('closed_at')->nullable();
            $table->string('priority'); 
            $table->string('status');
            $table->timestamps();
            
            $table->index('tenant_id');
            $table->index('property_id');
            $table->index('unit_id');
            $table->index('status');
            $table->index('priority');
            $table->index('reported_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('maintenance_requests');
    }
}