<?php

namespace App\Services;

use App\Models\ContentDistributionEvent;
use App\Models\EditorialBriefMedia;
use App\Models\GeneratedDraft;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EditorialBriefPublicationService
{
    public function __construct(private readonly ContentDistributionEventService $events) {}

    public function publish(EditorialBriefMedia $copy, User $user): GeneratedDraft
    {
        return DB::transaction(function () use ($copy, $user): GeneratedDraft {
            $copy = EditorialBriefMedia::query()
                ->with('editorialBrief')
                ->lockForUpdate()
                ->findOrFail($copy->id);
            $draft = GeneratedDraft::query()
                ->where('editorial_brief_media_id', $copy->id)
                ->lockForUpdate()
                ->first();
            $isNew = $draft === null;

            $attributes = [
                'media_outlet_id' => $copy->media_outlet_id,
                'origin' => 'REDACCION',
                'overline' => $copy->overline,
                'title' => $copy->title,
                'summary' => $copy->summary,
                'body' => $copy->body,
                'category' => 'REDACCION',
                'tags' => [],
                'source_references' => [],
                'editorial_warnings' => [],
                'model' => $copy->editorialBrief->model,
                'generated_at' => $copy->editorialBrief->generated_at ?? now(),
                'technical_error' => null,
            ];

            if ($isNew) {
                $draft = GeneratedDraft::create([
                    ...$attributes,
                    'editorial_brief_media_id' => $copy->id,
                    'status' => 'PENDIENTE_REVISION',
                    'available_at' => now(),
                ]);
                $history = $draft->statusHistory()->create([
                    'user_id' => $user->id,
                    'from_status' => 'PENDIENTE_REVISION',
                    'to_status' => 'DISPONIBLE',
                    'reason' => 'Contenido de Redacción distribuido al medio mediante API.',
                ]);
                $draft->update(['status' => 'DISPONIBLE']);
                $this->events->record($draft, $history);

                return $draft->fresh();
            }

            $draft->update($attributes);
            ContentDistributionEvent::create([
                'generated_draft_id' => $draft->id,
                'media_outlet_id' => $copy->media_outlet_id,
                'media_channel_id' => null,
                'event_type' => 'CONTENT_UPDATED',
                'content_public_id' => $draft->public_id,
                'occurred_at' => now(),
            ]);

            return $draft->fresh();
        });
    }
}
