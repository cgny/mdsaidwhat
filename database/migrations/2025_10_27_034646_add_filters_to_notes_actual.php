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
        $this->down();
        Schema::table('notes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedBigInteger('hospital_id'); // Manually define the column
            $table->foreign('hospital_id')->references('h_id')->on('hospitals');
            //$table->foreignId('hospital_id')->nullable()->after('patient_id')->constrained()->nullOnDelete();

            $table->unsignedBigInteger('doctor_id'); // Manually define the column
            $table->foreign('doctor_id')->references('d_id')->on('doctors');
            //$table->foreignId('doctor_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();

            $table->unsignedBigInteger('primary_diagnosis_id'); // Manually define the column
            $table->foreign('primary_diagnosis_id')->references('di_id')->on('diagnoses');
            //$table->foreignId('primary_diagnosis_id')->nullable()->after('doctor_id')->constrained('diagnoses')->nullOnDelete();

            $table->unsignedInteger('status_id')->default(0)->index()->after('primary_diagnosis_id');
            // 1–5 severity (or 0–100 scale); index for range filters
            $table->unsignedInteger('severity_id')->default(0)->index()->after('status_id');

            // canonical service/encounter datetime for date filters
            $table->dateTime('encountered_at')->nullable()->index()->after('severity_id');

            // helpful composite indexes for common queries
            $table->index(['hospital_id','encountered_at']);
            $table->index(['doctor_id','encountered_at']);
            $table->index(['primary_diagnosis_id','encountered_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        return;
        Schema::table('notes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hospital_id');
            $table->dropConstrainedForeignId('doctor_id');
            $table->dropConstrainedForeignId('primary_diagnosis_id');
            $table->dropColumn([
                'primary_diagnosis_id',
                'hospital_id',
                'doctor_id',
            ]);
            $table->dropColumn([
                'status_id',
                'severity_id',
                'encountered_at',
            ]);
        });
    }
};
