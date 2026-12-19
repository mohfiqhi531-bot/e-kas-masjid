<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCorrectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $transaction = $this->route('transaction');

        if (! $user || ! $transaction instanceof Transaction) {
            return false;
        }

        return $user->hasRole([User::ROLE_BENDAHARA, User::ROLE_ADMINISTRATOR])
            && $transaction->isApproved();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Transaction $transaction */
        $transaction = $this->route('transaction');

        return [
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(
                    fn ($query) => $query
                        ->where('type', $transaction->type)
                        ->where('is_active', true)
                ),
            ],
            'amount' => ['required', 'numeric', 'min:100', 'max:999999999999.99'],
            'transaction_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'description' => ['required', 'string', 'min:5', 'max:2000'],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'Alasan pengajuan koreksi wajib diisi.',
            'reason.min' => 'Alasan koreksi minimal 10 karakter.',
        ];
    }
}
