<?php

namespace App\Models;

use Database\Factories\EditorialBriefFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable(['public_id', 'requested_by', 'writing_style_id', 'context_task', 'text_type', 'tones', 'language_level', 'length_format', 'paragraph_format', 'citation_style', 'status', 'overline', 'title', 'summary', 'body', 'model', 'openai_response_id', 'input_tokens', 'output_tokens', 'total_tokens', 'error_message', 'started_at', 'generated_at'])]
class EditorialBrief extends Model
{
    /** @use HasFactory<EditorialBriefFactory> */
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (EditorialBrief $brief): void {
            $brief->public_id ??= (string) Str::uuid();
        });
    }

    protected function casts(): array
    {
        return ['tones' => 'array', 'started_at' => 'datetime', 'generated_at' => 'datetime'];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function writingStyle(): BelongsTo
    {
        return $this->belongsTo(WritingStyle::class);
    }

    public function mediaCopies(): HasMany
    {
        return $this->hasMany(EditorialBriefMedia::class);
    }
}
