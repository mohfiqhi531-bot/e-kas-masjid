<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'captcha' => ['required', 'digits_between:1,2'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $expected = $this->session()->get('security.captcha_answer');
            if ($expected === null || (string) $this->input('captcha') !== (string) $expected) {
                $validator->errors()->add('captcha', 'Jawaban CAPTCHA tidak tepat. Silakan coba lagi.');
            }
        });
    }

    protected function passedValidation(): void
    {
        $this->session()->forget(['security.captcha_answer', 'security.captcha_question']);
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'CAPTCHA wajib diisi.',
        ];
    }
}
