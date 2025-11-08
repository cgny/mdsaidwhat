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
        Schema::dropIfExists('diagnosis_note');
        Schema::create('diagnosis_note', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('dn_id');
            $table->unsignedBigInteger('note_id'); // Manually define the column
            $table->foreign('note_id')->references('n_id')->on('notes');


            $table->unsignedBigInteger('diagnosis_id'); // Manually define the column
            $table->foreign('diagnosis_id')->references('di_id')->on('diagnoses');
            //$table->primary(['note_id','diagnosis_id']);
            $table->index(['diagnosis_id','note_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnosis_note');
    }
};
