<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_projects', function (Blueprint $table) {
            $table->string('website_url', 2048)->nullable()->after('description');
            $table->string('google_business_url', 2048)->nullable()->after('website_url');
            $table->json('social_links')->nullable()->after('google_business_url');
        });
    }

    public function down(): void
    {
        Schema::table('business_projects', function (Blueprint $table) {
            $table->dropColumn(['website_url', 'google_business_url', 'social_links']);
        });
    }
};
