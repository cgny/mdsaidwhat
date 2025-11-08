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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('no_id')->primary();

            // Polymorphic: users (default), but can notify doctors, admins, etc.
            $table->string('type'); // \App\Notifications\SomeNotification::class
            $table->morphs('notifiable'); // notifiable_type, notifiable_id

            $table->text('data'); // JSON payload as text for portability
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // Helpful indexes
            $table->index(['notifiable_type', 'notifiable_id']);
            $table->index('read_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
