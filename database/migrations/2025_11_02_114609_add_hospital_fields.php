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

        Schema::table('hospitals', function (Blueprint $table) {
            $table->string('address_1')->nullable()->index()->after('name');
            $table->string('address_2')->nullable()->index()->after('address_1');
            $table->string('country')->nullable()->index()->after('state');
            $table->string('postal_code')->nullable()->index()->after('country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn(
                [
                    'address_1',
                    'address_2',
                    'country',
                    'postal_code',
                ]
            );
        });
    }
};
