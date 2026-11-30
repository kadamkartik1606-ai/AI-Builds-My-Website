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
        Schema::create('business_facts', function (Blueprint $table) {
            $table->id();

            // Associated business project
            $table->foreignId('business_project_id')
                ->constrained('business_projects')
                ->cascadeOnDelete();

            // Original source record (optional for manually provided facts)
            $table->foreignId('business_source_id')
                ->nullable()
                ->constrained('business_sources')
                ->nullOnDelete();

            // Extracted business information
            $table->string('fact_key', 100);
            $table->text('fact_value');

            // Information provenance
            $table->string('source_name', 150)->nullable();
            $table->text('source_url')->nullable();

            // User verification status
            $table->string('confirmation_status', 30)
                ->default('pending')
                ->index();

            $table->timestamps();

            // Efficiently find facts belonging to a business
            $table->index(['business_project_id', 'fact_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_facts');
    }
};
