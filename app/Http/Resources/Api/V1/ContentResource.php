<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->public_id,
            'overline' => $this->overline,
            'title' => $this->title,
            'summary' => $this->summary,
            'body' => $this->body,
            'category' => $this->category,
            'tags' => $this->tags ?? [],
            'channel_id' => $this->destination?->mediaChannel?->id,
            'generated_at' => $this->generated_at?->toIso8601String(),
            'available_from' => $this->available_at?->toIso8601String(),
            'status' => 'AVAILABLE',
            'sources' => ($this->research?->sources ?? collect())->map(fn ($source): array => [
                'name' => $source->title,
                'url' => $source->url,
                'publisher' => $source->publisher,
                'consulted_at' => $source->consulted_at?->toIso8601String(),
            ])->values(),
            'assets' => ($this->editorialBriefMedia?->assets ?? collect())
                ->where('is_active', true)
                ->map(fn ($asset): array => [
                    'type' => $asset->type,
                    'url' => $asset->url,
                    'title' => $asset->title,
                    'caption' => $asset->caption,
                ])->values(),
            'metadata' => [
                'generated_by_ai' => true,
                'editorial_reviewed_by_neuria' => $this->origin === 'REDACCION',
                'editorial_profile_version' => $this->editorialProfileVersion?->version,
                'origin' => $this->origin,
            ],
        ];
    }
}
