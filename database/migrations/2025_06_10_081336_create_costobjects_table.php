<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('costobjects', function (Blueprint $table) {
            $table->id();
            $table->string('cost object');
            $table->integer('cost');
            $table->string('cultyear');
            $table->string('description');
            $table->foreign('id')->references('id')->on('inputs')->onDelete('cascade')->onUpdate('cascade');
            $table->enum('approval',['yes','no']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('costobjects');
    }
};
