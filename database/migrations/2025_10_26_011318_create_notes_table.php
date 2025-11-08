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
        Schema::create('notes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('n_id');
            $table->unsignedInteger('patient_id');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // optional
            $table->string('mrn')->nullable()->index(); // medical record number (not PHI itself)
            //$table->date('dob')->nullable();
            //$table->string('email')->nullable();
            $table->json('contacts')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
