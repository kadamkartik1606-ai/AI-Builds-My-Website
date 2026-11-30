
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
        Schema::create('generated_websites', function (Blueprint $table) {
            $table->id();

            // Associated business project
            $table->foreignId('business_project_id')
                ->constrained('business_projects')
                ->cascadeOnDelete();

            // AI-generated structured website content
            $table->json('website_content')->nullable();

            // Website version number
            $table->unsignedInteger('version')->default(1);

            // Website generation and publishing status
            $table->string('status', 30)
                ->default('draft')
                ->index();

            // Public website URL identifier
            $table->string('public_slug', 180)
                ->nullable()
                ->unique();

            // Publishing date
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            // Efficiently retrieve website versions
            $table->index(['business_project_id', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generated_websites');
    }
};
