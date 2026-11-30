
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
        Schema::create('business_sources', function (Blueprint $table) {
            $table->id();

            // Parent business project
            $table->foreignId('business_project_id')
                ->constrained('business_projects')
                ->cascadeOnDelete();

            // Source information
            $table->string('source_type', 50)->index();
            $table->text('source_url')->nullable();

            // Uploaded file information
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();

            // Extracted information
            $table->longText('extracted_content')->nullable();

            // Processing information
            $table->string('processing_status', 30)
                ->default('pending')
                ->index();

            $table->text('processing_error')->nullable();

            // Additional source information
            $table->json('source_metadata')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_sources');
    }
};
