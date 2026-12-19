<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole([
            User::ROLE_BENDAHARA,
            User::ROLE_ADMINISTRATOR,
        ]) ?? false;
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

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.exists' => 'Kategori tidak sesuai dengan jenis transaksi atau tidak aktif.',
            'amount.min' => 'Nominal transaksi minimal Rp 100.',
            'transaction_date.date_format' => 'Format tanggal transaksi harus YYYY-MM-DD.',
            'transaction_date.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi hari ini.',
            'proof.mimes' => 'Bukti transaksi harus berformat JPG, JPEG, PNG, atau PDF.',
            'proof.mimetypes' => 'Isi file bukti transaksi tidak sesuai dengan ekstensinya.',
            'proof.extensions' => 'Ekstensi file bukti transaksi tidak diizinkan.',
            'proof.max' => 'Ukuran file bukti transaksi maksimal 2 MB.',
        ];
    }
}
