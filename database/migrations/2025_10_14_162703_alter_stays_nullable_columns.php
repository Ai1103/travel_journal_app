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
        DB::statement('ALTER TABLE stays MODIFY `check_in` DATE NULL;');
        DB::statement('ALTER TABLE stays MODIFY `check_out` DATE NULL;');
        DB::statement('ALTER TABLE stays MODIFY `cost_currency` VARCHAR(10) NULL;');
        DB::statement('ALTER TABLE stays MODIFY `note` TEXT NULL;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE stays MODIFY `check_in` DATE NOT NULL;');
        DB::statement('ALTER TABLE stays MODIFY `check_out` DATE NOT NULL;');
        DB::statement('ALTER TABLE stays MODIFY `cost_currency` VARCHAR(10) NOT NULL;');
        DB::statement('ALTER TABLE stays MODIFY `note` TEXT NOT NULL;');
    }
};
