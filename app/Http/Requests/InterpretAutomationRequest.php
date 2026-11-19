<?php

namespace App\Http\Requests;

use App\Models\AutomationTask;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InterpretAutomationRequest extends FormRequest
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
            'request_text' => ['required', 'string', 'min:20', 'max:10000'],
            'organization_id' => [Rule::requiredIf($this->user()?->role?->code !== 'CLIENTE'), 'nullable', 'integer', Rule::exists('organizations', 'id')->where('is_active', true)],
            'media_channel_id' => ['required', 'integer', Rule::exists('media_channels', 'id')->where('status', 'ACTIVO')->whereNull('deleted_at')],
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
            'notification_email' => filled($this->input('notification_email')) ? mb_strtolower(trim((string) $this->input('notification_email'))) : null,
            'image_style' => filled($this->input('image_style')) ? trim((string) $this->input('image_style')) : null,
        ]);
    }
}
