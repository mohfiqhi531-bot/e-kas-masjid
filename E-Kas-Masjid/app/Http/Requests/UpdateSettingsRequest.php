<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdministrator() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'mosque_name' => trim((string) $this->input('mosque_name')),
            'mosque_address' => $this->filled('mosque_address')
                ? trim((string) $this->input('mosque_address'))
                : '',
            'bendahara_can_manage_categories' => $this->boolean('bendahara_can_manage_categories'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'mosque_name' => ['required', 'string', 'max:255'],
            'mosque_address' => ['nullable', 'string', 'max:500'],
            'initial_balance' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'bendahara_can_manage_categories' => ['boolean'],
        ];
    }
}
