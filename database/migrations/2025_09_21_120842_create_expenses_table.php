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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('trip_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3);   // USD, EUR, AUD など
            $table->decimal('rate', 10, 4);  // その時の為替レート (1USD=108.5JPY とか)
            $table->decimal('converted_amount', 12, 2)->nullable(); // 計算済みの金額（円換算）
            $table->string('category');
            $table->text('note')->nullable();
            $table->date('spent_on')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
