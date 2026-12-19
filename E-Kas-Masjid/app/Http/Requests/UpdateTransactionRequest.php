<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $transaction = $this->route('transaction');

        if (! $user || ! $transaction instanceof Transaction) {
            return false;
        }

        if ($user->isAdministrator()) {
            return true;
        }

        return $user->isBendahara()
            && $transaction->isPending()
            && $transaction->created_by === $user->id;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_proof_public' => $this->boolean('is_proof_public'),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in([Transaction::TYPE_PEMASUKAN, Transaction::TYPE_PENGELUARAN])],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(
                    fn ($query) => $query
                        ->where('type', $this->input('type'))
                        ->where('is_active', true)
                ),
            ],
            'amount' => ['required', 'numeric', 'min:100', 'max:999999999999.99'],
            'transaction_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'description' => ['required', 'string', 'min:5', 'max:2000'],
            'proof' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'mimetypes:image/jpeg,image/png,application/pdf',
                'extensions:jpg,jpeg,png,pdf',
                'max:'.(int) config('security.uploads.max_kb', 2048),
            ],
            'is_proof_public' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }
}
