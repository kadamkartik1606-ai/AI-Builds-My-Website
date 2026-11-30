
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
        Schema::create('business_projects', function (Blueprint $table) {
            $table->id();

            // Project owner (nullable until authentication is implemented)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Business information
            $table->string('business_name', 150);
            $table->string('city', 120);
            $table->string('category', 100)->nullable();

            // Unique project identifier
            $table->string('slug', 180)->unique();

            // Business description
            $table->text('description')->nullable();

            // Current project processing status
            $table->string('status', 30)
                ->default('draft')
                ->index();

            // Created at and updated at
            $table->timestamps();

            // Search optimization
            $table->index(['business_name', 'city']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_projects');
    }
};
