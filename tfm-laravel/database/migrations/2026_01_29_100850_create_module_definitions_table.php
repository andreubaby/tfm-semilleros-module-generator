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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('name', 150);
            $table->string('slug', 100);
            $table->string('input_mode', 10)->default('json'); // text|json|yaml
            $table->longText('input_text')->nullable();
            $table->json('spec_json');
            $table->string('status', 20)->default('draft'); // draft|ready|generated

            $table->timestamps();

            $table->unique(['project_id', 'slug']);
            $table->index(['project_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_definitions');
    }
};
