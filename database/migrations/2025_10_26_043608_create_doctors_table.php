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
        Schema::create('doctors', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('d_id');
            $table->string('first_name',60);
            $table->string('last_name',60);
            $table->string('npi')->nullable()->index();
            $table->string('phone_1')->nullable()->index();
            $table->string('phone_2')->nullable()->index();
            $table->string('phone_3')->nullable()->index();
            $table->string('fax_1')->nullable()->index();
            $table->integer('specialty_id')->nullable()->index();
            $table->integer('hospital_id')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
