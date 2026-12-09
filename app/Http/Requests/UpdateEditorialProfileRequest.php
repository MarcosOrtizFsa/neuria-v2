<?php

namespace App\Http\Requests;

use App\Support\EditorialProfileOptions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEditorialProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('editEditorial', $this->route('mediaOutlet')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'production' => array_replace([
                'research_policy' => EditorialProfileOptions::RESEARCH_AUTOMATIC,
                'prioritize_official_sources' => true,
                'allow_reliable_non_official_sources' => true,
                'fallback_to_general_content' => true,
                'use_subtitles' => false,
            ], $this->input('production', [])),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'language' => ['required', 'string', 'max:10'],
            'identity' => ['required', 'array'],
            'identity.country' => ['nullable', 'string', 'max:100'],
            'identity.province' => ['nullable', 'string', 'max:150'],
            'identity.locality' => ['nullable', 'string', 'max:150'],
            'identity.audience' => ['nullable', 'string', 'max:2000'],
            'identity.focus' => ['nullable', 'string', 'max:5000'],
            'identity.tones' => ['nullable', 'array', 'max:8'],
            'identity.tones.*' => ['string', Rule::in(array_keys(EditorialProfileOptions::TONES))],
            'identity.styles' => ['nullable', 'array', 'max:6'],
            'identity.styles.*' => ['string', Rule::in(array_keys(EditorialProfileOptions::STYLES))],
            'identity.tone' => ['nullable', 'string', 'max:1000'],
            'identity.style' => ['nullable', 'string', 'max:2000'],
            'identity.preferred_vocabulary' => ['nullable', 'string', 'max:5000'],
            'identity.avoid_expressions' => ['nullable', 'string', 'max:5000'],
            'production' => ['required', 'array'],
            'production.content_types' => ['nullable', 'array', 'max:7'],
            'production.content_types.*' => ['string', Rule::in(array_keys(EditorialProfileOptions::CONTENT_TYPES))],
            'production.research_policy' => ['required', Rule::in(array_keys(EditorialProfileOptions::RESEARCH_POLICIES))],
            'production.prioritize_official_sources' => ['required', 'boolean'],
            'production.allow_reliable_non_official_sources' => ['required', 'boolean'],
            'production.fallback_to_general_content' => ['required', 'boolean'],
            'production.preferred_length' => ['nullable', 'string', 'max:255'],
            'production.title_structure' => ['nullable', 'string', 'max:2000'],
            'production.summary_style' => ['nullable', 'string', 'max:2000'],
            'production.body_structure' => ['nullable', 'string', 'max:5000'],
            'production.use_subtitles' => ['required', 'boolean'],
            'production.quote_preferences' => ['nullable', 'string', 'max:2000'],
            'production.output_format' => ['nullable', 'string', 'max:255'],
            'additional_instructions' => ['nullable', 'string', 'max:10000'],
            'change_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
