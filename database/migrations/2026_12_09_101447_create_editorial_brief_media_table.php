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
        Schema::create('editorial_brief_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('editorial_brief_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_outlet_id')->constrained()->restrictOnDelete();
            $table->string('overline')->nullable();
            $table->string('title')->nullable();
            $table->text('summary')->nullable();
            $table->longText('body');
            $table->string('status', 40)->default('BORRADOR')->index();
            $table->timestamp('personalized_at')->nullable();
            $table->timestamps();
            $table->unique(['editorial_brief_id', 'media_outlet_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('editorial_brief_media');
    }
};
