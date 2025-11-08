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
        Schema::create('hospitals', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('h_id');
            $table->string('name')->index();
            $table->string('city')->nullable()->index();
            $table->string('state')->nullable()->index();
            $table->integer('country_id')->nullable()->index();
            $table->string('phone_1',16)->nullable()->index();
            $table->string('phone_2',16)->nullable()->index();
            $table->string('phone_3',16)->nullable()->index();
            $table->string('fax_1',16)->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};
