<?php

namespace App\Models;

use Database\Factories\EditorialBriefMediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['editorial_brief_id', 'media_outlet_id', 'overline', 'title', 'summary', 'body', 'status', 'personalized_at'])]
class EditorialBriefMedia extends Model
{
    /** @use HasFactory<EditorialBriefMediaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['personalized_at' => 'datetime'];
    }

    public function editorialBrief(): BelongsTo
    {
        return $this->belongsTo(EditorialBrief::class);
    }

    public function mediaOutlet(): BelongsTo
    {
        return $this->belongsTo(MediaOutlet::class);
    }

    public function apiContent(): HasOne
    {
        return $this->hasOne(GeneratedDraft::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(EditorialBriefMediaAsset::class)->orderBy('sort_order')->orderBy('id');
    }
}
