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
        Schema::create('generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('spec_hash', 64);
            $table->boolean('llm_used')->default(false);
            $table->string('llm_model', 100)->nullable();
            $table->longText('prompt_snapshot')->nullable();
            $table->longText('llm_raw_output')->nullable();

            $table->string('result_path')->nullable(); // storage path zip
            $table->json('summary')->nullable();

            $table->timestamps();

            $table->index(['module_id', 'created_at']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generations');
    }
};
