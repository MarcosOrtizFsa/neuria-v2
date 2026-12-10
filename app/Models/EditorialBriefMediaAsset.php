<?php

namespace App\Models;

use Database\Factories\EditorialBriefMediaAssetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['editorial_brief_media_id', 'type', 'url', 'title', 'caption', 'sort_order', 'is_active'])]
class EditorialBriefMediaAsset extends Model
{
    /** @use HasFactory<EditorialBriefMediaAssetFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function editorialBriefMedia(): BelongsTo
    {
        return $this->belongsTo(EditorialBriefMedia::class);
    }
}
