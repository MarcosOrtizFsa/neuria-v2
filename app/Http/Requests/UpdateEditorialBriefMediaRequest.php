<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEditorialBriefMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('REDACCION.MODIFICAR') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'overline' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:3000'],
            'body' => ['required', 'string', 'max:100000'],
            'assets' => ['nullable', 'array', 'max:20'],
            'assets.*.type' => ['required', Rule::in(['IMAGE', 'AUDIO', 'VIDEO', 'DOCUMENT'])],
            'assets.*.url' => ['required', 'url:http,https', 'max:2048'],
            'assets.*.title' => ['nullable', 'string', 'max:255'],
            'assets.*.caption' => ['nullable', 'string', 'max:2000'],
            'assets.*.is_active' => ['nullable', 'boolean'],
        ];
    }
}
