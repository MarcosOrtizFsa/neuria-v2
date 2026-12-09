<?php

namespace App\Models;

use Database\Factories\WritingStyleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'traits', 'is_active', 'created_by'])]
class WritingStyle extends Model
{
    /** @use HasFactory<WritingStyleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editorialBriefs(): HasMany
    {
        return $this->hasMany(EditorialBrief::class);
    }
}
