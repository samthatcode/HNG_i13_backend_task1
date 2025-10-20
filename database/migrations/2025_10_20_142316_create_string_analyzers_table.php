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
        Schema::create('string_analyzers', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->text('value');
            $table->unsignedInteger('length');
            $table->boolean('is_palindrome');
            $table->unsignedInteger('unique_characters');
            $table->unsignedInteger('word_count');
            $table->string('sha256_hash');
            $table->json('character_frequency_map');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strings');
    }
};
