<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{6,30}$/'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'consent' => ['accepted'],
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
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone.regex' => 'Format nomor HP tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'consent.accepted' => 'Anda harus menyetujui kebijakan privasi.',
            'captcha.required' => 'CAPTCHA wajib diisi.',
        ];
    }
}
