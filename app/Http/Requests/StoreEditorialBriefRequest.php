<?php

namespace App\Http\Requests;

use App\Support\EditorialBriefOptions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEditorialBriefRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('REDACCION.ALTA') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'context_task' => ['required', 'string', 'min:20', 'max:30000'],
            'text_type' => ['required', Rule::in(array_keys(EditorialBriefOptions::TEXT_TYPES))],
            'tones' => ['required', 'array', 'min:1', 'max:5'],
            'tones.*' => ['string', 'distinct', Rule::in(array_keys(EditorialBriefOptions::TONES))],
            'language_level' => ['required', Rule::in(array_keys(EditorialBriefOptions::LANGUAGE_LEVELS))],
            'length_format' => ['required', Rule::in(array_keys(EditorialBriefOptions::LENGTHS))],
            'paragraph_format' => ['required', Rule::in(array_keys(EditorialBriefOptions::PARAGRAPH_FORMATS))],
            'citation_style' => ['required', Rule::in(array_keys(EditorialBriefOptions::CITATION_STYLES))],
            'writing_style_id' => ['nullable', Rule::exists('writing_styles', 'id')->where('is_active', true)],
        ];
    }
}
