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
        Schema::create('writing_styles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('traits');
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('editorial_briefs', function (Blueprint $table) {
            $table->foreign('writing_style_id')->references('id')->on('writing_styles')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('editorial_briefs', function (Blueprint $table) {
            $table->dropForeign(['writing_style_id']);
        });
        Schema::dropIfExists('writing_styles');
    }
};
