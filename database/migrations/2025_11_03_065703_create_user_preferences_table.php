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
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id('up_id');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->enum('theme', ['light','dark','system'])->default('system');
            $table->string('locale', 10)->default('en');
            $table->string('timezone', 64)->default('America/New_York');
            $table->string('date_format', 32)->default('Y-m-d');

            $table->boolean('notify_email')->default(true);
            $table->boolean('notify_push')->default(false);

            // Room for future per-user feature flags or UI options
            $table->json('extras')->nullable();

            $table->timestamps();

            $table->unique('user_id'); // one row per user
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
