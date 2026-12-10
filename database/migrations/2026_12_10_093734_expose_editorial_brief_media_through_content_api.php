<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('generated_drafts', function (Blueprint $table): void {
            $table->unsignedBigInteger('news_request_destination_id')->nullable()->change();
            $table->unsignedBigInteger('news_research_id')->nullable()->change();
            $table->foreignId('editorial_brief_media_id')->nullable()->unique()->after('news_research_id')->constrained('editorial_brief_media')->cascadeOnDelete();
            $table->foreignId('media_outlet_id')->nullable()->after('editorial_brief_media_id')->constrained()->restrictOnDelete();
            $table->string('origin', 40)->default('AGENCIA')->after('media_outlet_id')->index();
            $table->string('overline')->nullable()->after('origin');
        });

        Schema::table('content_distribution_events', function (Blueprint $table): void {
            $table->unsignedBigInteger('media_channel_id')->nullable()->change();
        });

        DB::table('editorial_brief_media')
            ->join('editorial_briefs', 'editorial_briefs.id', '=', 'editorial_brief_media.editorial_brief_id')
            ->whereNotNull('editorial_brief_media.title')
            ->whereNotNull('editorial_brief_media.summary')
            ->select([
                'editorial_brief_media.*',
                'editorial_briefs.requested_by',
                'editorial_briefs.model',
                'editorial_briefs.generated_at',
            ])
            ->orderBy('editorial_brief_media.id')
            ->each(function (object $copy): void {
                $publicId = (string) Str::uuid();
                $occurredAt = $copy->updated_at ?? now();
                $draftId = DB::table('generated_drafts')->insertGetId([
                    'public_id' => $publicId,
                    'editorial_brief_media_id' => $copy->id,
                    'media_outlet_id' => $copy->media_outlet_id,
                    'origin' => 'REDACCION',
                    'overline' => $copy->overline,
                    'title' => $copy->title,
                    'summary' => $copy->summary,
                    'body' => $copy->body,
                    'category' => 'REDACCION',
                    'tags' => json_encode([], JSON_THROW_ON_ERROR),
                    'source_references' => json_encode([], JSON_THROW_ON_ERROR),
                    'editorial_warnings' => json_encode([], JSON_THROW_ON_ERROR),
                    'status' => 'DISPONIBLE',
                    'model' => $copy->model,
                    'generated_at' => $copy->generated_at ?? $copy->created_at,
                    'available_at' => $occurredAt,
                    'created_at' => $copy->created_at,
                    'updated_at' => $occurredAt,
                ]);
                $historyId = DB::table('content_status_histories')->insertGetId([
                    'generated_draft_id' => $draftId,
                    'user_id' => $copy->requested_by,
                    'from_status' => 'PENDIENTE_REVISION',
                    'to_status' => 'DISPONIBLE',
                    'reason' => 'Contenido histórico de Redacción incorporado al inventario API.',
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);
                DB::table('content_distribution_events')->insert([
                    'public_id' => (string) Str::uuid(),
                    'generated_draft_id' => $draftId,
                    'content_status_history_id' => $historyId,
                    'media_outlet_id' => $copy->media_outlet_id,
                    'media_channel_id' => null,
                    'event_type' => 'CONTENT_AVAILABLE',
                    'content_public_id' => $publicId,
                    'occurred_at' => $occurredAt,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('generated_drafts')->where('origin', 'REDACCION')->delete();

        Schema::table('content_distribution_events', function (Blueprint $table): void {
            $table->unsignedBigInteger('media_channel_id')->nullable(false)->change();
        });

        Schema::table('generated_drafts', function (Blueprint $table): void {
            $table->dropForeign(['editorial_brief_media_id']);
            $table->dropForeign(['media_outlet_id']);
            $table->dropUnique(['editorial_brief_media_id']);
            $table->dropIndex(['origin']);
            $table->dropColumn(['editorial_brief_media_id', 'media_outlet_id', 'origin', 'overline']);
            $table->unsignedBigInteger('news_request_destination_id')->nullable(false)->change();
            $table->unsignedBigInteger('news_research_id')->nullable(false)->change();
        });
    }
};
