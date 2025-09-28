<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestAttachmentsTable extends Migration
{
    public function up()
    {
        Schema::create('request_attachments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('request_id');
            $table->bigInteger('uploader_id');
            $table->string('file_url');
            $table->string('mime_type');
            $table->bigInteger('size_bytes');
            $table->boolean('malware_clean')->default(false);
            $table->timestamps();
            
            $table->index('request_id');
            $table->index('uploader_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('request_attachments');
    }
}