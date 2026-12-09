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
        Schema::create('editorial_briefs', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->unsignedBigInteger('writing_style_id')->nullable()->index();
            $table->longText('context_task');
            $table->string('text_type', 40);
            $table->json('tones');
            $table->string('language_level', 40);
            $table->string('length_format', 40);
            $table->string('paragraph_format', 40);
            $table->string('citation_style', 40);
            $table->string('status', 40)->default('PENDIENTE')->index();
            $table->string('overline')->nullable();
            $table->string('title')->nullable();
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();
            $table->string('model')->nullable();
            $table->string('openai_response_id')->nullable()->unique();
            $table->unsignedInteger('input_tokens')->nullable();
            $table->unsignedInteger('output_tokens')->nullable();
            $table->unsignedInteger('total_tokens')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('editorial_briefs');
    }
};
