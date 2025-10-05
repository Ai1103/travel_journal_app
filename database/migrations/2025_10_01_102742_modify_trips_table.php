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
        Schema::table('trips', function (Blueprint $table) {
            $table->date('started_on')->nullable(false)->change();
            $table->date('ended_on')->nullable(false)->change();
            $table->dropColumn(['description', 'base_currency', 'visibility']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->date('started_on')->nullable()->change();
        $table->date('ended_on')->nullable()->change();

        $table->text('description')->nullable();
        $table->string('base_currency', 3)->nullable();
        $table->string('visibility', 20)->default('private');
        });
    }
};
