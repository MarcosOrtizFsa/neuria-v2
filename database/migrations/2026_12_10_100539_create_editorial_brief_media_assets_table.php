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
        Schema::create('editorial_brief_media_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('editorial_brief_media_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->index();
            $table->string('url', 2048);
            $table->string('title')->nullable();
            $table->text('caption')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->index(['editorial_brief_media_id', 'is_active', 'sort_order'], 'editorial_media_assets_api_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('editorial_brief_media_assets');
    }
};
