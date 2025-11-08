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
        Schema::dropIfExists('note_summaries');
        Schema::create('note_summaries', function (Blueprint $table) {
            $table->bigIncrements('ns_id');
            $table->unsignedBigInteger('note_id');
            $table->longText('summary');         // patient-friendly text
            $table->json('glossary')->nullable(); // list of {term, definition}
            $table->json('model_metadata')->nullable(); // prompts, model name, tokens
            $table->timestamps();

       });


        Schema::table('note_summaries', function (Blueprint $table) {
           // $table->foreign('note_id')->references('n_id')->on('notes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('note_summaries');
    }
};
