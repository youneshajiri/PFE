<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('title');  // Changed from 'name' to match your frontend
            $table->text('description')->nullable();
            $table->string('price');  // Using string to match your "1999 DHS / nuit" format
            $table->string('image')->nullable();
            $table->string('type')->default('standard');  // standard, suite, etc.
            $table->integer('capacity')->default(2);
            $table->json('features')->nullable();  // Store features as JSON
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};