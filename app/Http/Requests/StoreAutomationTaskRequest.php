<?php

namespace App\Http\Requests;

use App\Models\AutomationTask;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAutomationTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', AutomationTask::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'organization_id' => [Rule::requiredIf($this->user()?->role?->code !== 'CLIENTE'), 'nullable', 'integer', Rule::exists('organizations', 'id')->where('is_active', true)],
            'media_channel_id' => ['required', 'integer', Rule::exists('media_channels', 'id')->where('status', 'ACTIVO')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:150'], 'topic' => ['required', 'string', 'max:1000'],
            'instructions' => ['nullable', 'string', 'max:5000'], 'editorial_approach' => ['nullable', 'string', 'max:3000'],
            'language' => ['required', 'string', 'max:20'], 'domains_text' => ['required', 'string', 'max:5000'],
            'domains' => ['required', 'array', 'min:1', 'max:20'], 'domains.*' => ['required', 'string', 'max:253', 'regex:/^(?:https?:\/\/)?(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}\/?$/i'],
            'frequency' => ['required', Rule::in(['DAILY', 'SELECTED_DAYS', 'WEEKLY'])], 'days' => ['required_unless:frequency,DAILY', 'array', 'min:1'], 'days.*' => ['integer', 'between:1,7'],
            'time' => ['required', 'date_format:H:i'], 'timezone' => ['required', 'timezone:all'],
            'min_characters' => ['required', 'integer', 'min:200', 'max:20000'], 'max_characters' => ['required', 'integer', 'gte:min_characters', 'max:30000'],
            'no_news_policy' => ['required', Rule::in(['NO_CONTENT'])],
            'publication_policy' => ['required', Rule::in(['AUTOMATIC', 'PENDING_REVIEW'])],
            'notification_email' => ['nullable', 'email:rfc', 'max:254'],
            'image_strategy' => ['required', Rule::in(['AUTO_HYBRID', 'AI_GENERATED', 'LICENSED_SEARCH', 'MEDIA_DEFAULT', 'NONE'])],
            'image_orientation' => ['required', Rule::in(['LANDSCAPE', 'SQUARE', 'PORTRAIT'])],
            'image_review_policy' => ['required', Rule::in(['REQUIRED', 'FOLLOW_PUBLICATION'])],
            'image_fallback_policy' => ['required', Rule::in(['MEDIA_DEFAULT_THEN_REVIEW', 'PENDING_REVIEW', 'NO_IMAGE'])],
            'image_style' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'domains' => collect(preg_split('/[\r\n,]+/', (string) $this->input('domains_text')))->map(fn (string $domain) => trim($domain))->filter()->values()->all(),
            'notification_email' => filled($this->input('notification_email')) ? mb_strtolower(trim((string) $this->input('notification_email'))) : null,
            'image_style' => filled($this->input('image_style')) ? trim((string) $this->input('image_style')) : null,
        ]);
    }
}
