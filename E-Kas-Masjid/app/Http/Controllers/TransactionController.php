<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionService $transactionService
    ) {}

    /**
     * Daftar transaksi yang sudah dipublikasikan untuk Publik / Jamaah.
     */
    public function publicIndex(Request $request): View
    {
        $query = Transaction::query()
            ->published()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($request->filled('type') && in_array($request->type, [Transaction::TYPE_PEMASUKAN, Transaction::TYPE_PENGELUARAN], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->category_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(15)->withQueryString();
        $categories = Category::query()->active()->orderBy('type')->orderBy('name')->get();

        $viewName = $request->user()?->isJamaah() ? 'jamaah.transactions.index' : 'public.transactions.index';

        return view($viewName, compact('transactions', 'categories'));
    }

    /**
     * Detail transaksi yang dipublikasikan untuk Publik / Jamaah.
     */
    public function publicShow(Request $request, Transaction $transaction): View
    {
        if (! $transaction->isApproved() || ! $transaction->is_published) {
            abort(403, 'Transaksi ini belum dipublikasikan atau tidak tersedia untuk umum.');
        }

        $transaction->load(['category', 'approver:id,name']);
        $viewName = $request->user()?->isJamaah() ? 'jamaah.transactions.show' : 'public.transactions.show';

        return view($viewName, compact('transaction'));
    }

    /**
     * Daftar seluruh transaksi untuk Bendahara & Administrator.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Transaction::class);

        /** @var User $user */
        $user = $request->user();

        $query = Transaction::query()
            ->with(['category', 'creator', 'approver'])
            ->withCount('pendingCorrections')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($user->isAdministrator() && $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        if ($request->filled('type') && in_array($request->type, [Transaction::TYPE_PEMASUKAN, Transaction::TYPE_PENGELUARAN], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status') && in_array($request->status, [
            Transaction::STATUS_PENDING,
            Transaction::STATUS_APPROVED,
            Transaction::STATUS_REJECTED,
        ], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->category_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->boolean('mine')) {
            $query->where('created_by', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(15)->withQueryString();
        $categories = Category::query()->orderBy('type')->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    public function create(): View
    {
        $this->authorize('create', Transaction::class);

        $categories = Category::query()->active()->orderBy('type')->orderBy('name')->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $this->authorize('create', Transaction::class);

        $transaction = $this->transactionService->createTransaction(
            data: $request->validated(),
            actor: $request->user(),
            proof: $request->file('proof')
        );

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->transaction_code} berhasil dicatat dengan status Pending.");
    }

    public function show(Request $request, int $id): View
    {
        /** @var User $user */
        $user = $request->user();

        $query = Transaction::query()->with([
            'category',
            'creator',
            'approver',
            'deleter',
            'corrections.requester',
            'corrections.reviewer',
        ]);

        if ($user->isAdministrator()) {
            $query->withTrashed();
        }

        $transaction = $query->findOrFail($id);

        $this->authorize('view', $transaction);

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $this->authorize('update', $transaction);

        $categories = Category::query()->active()->orderBy('type')->orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('update', $transaction);

        $this->transactionService->updatePendingTransaction(
            transaction: $transaction,
            data: $request->validated(),
            actor: $request->user(),
            proof: $request->file('proof')
        );

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function approve(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('approve', $transaction);

        $this->transactionService->approveTransaction($transaction, $request->user());

        return back()->with('success', "Transaksi {$transaction->transaction_code} telah disetujui dan masuk perhitungan saldo.");
    }

    public function reject(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('reject', $transaction);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $this->transactionService->rejectTransaction($transaction, $request->user(), $validated['rejection_reason']);

        return back()->with('success', "Transaksi {$transaction->transaction_code} telah ditolak.");
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('delete', $transaction);

        $validated = $request->validate([
            'deletion_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'deletion_reason.required' => 'Alasan penghapusan transaksi wajib diisi.',
        ]);

        $this->transactionService->softDeleteTransaction($transaction, $request->user(), $validated['deletion_reason']);

        return redirect()
            ->route('transactions.index')
            ->with('success', "Transaksi {$transaction->transaction_code} berhasil dihapus sementara (Soft Delete).");
    }

    public function restore(Request $request, int $id): RedirectResponse
    {
        $trashed = Transaction::withTrashed()->findOrFail($id);
        $this->authorize('restore', $trashed);

        $validated = $request->validate([
            'restore_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $transaction = $this->transactionService->restoreTransaction(
            transactionId: $id,
            admin: $request->user(),
            reason: $validated['restore_reason'] ?? null
        );

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->transaction_code} berhasil dipulihkan.");
    }

    /**
     * Akses bukti transaksi secara aman melalui controller dengan authorization.
     */
    public function downloadProof(Request $request, int $id): StreamedResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        $query = Transaction::query();
        if ($user?->isAdministrator()) {
            $query->withTrashed();
        }

        $transaction = $query->findOrFail($id);

        if (! $transaction->proof_path || ! Storage::disk('local')->exists($transaction->proof_path)) {
            abort(404, 'Berkas bukti transaksi tidak ditemukan.');
        }

        if ($user) {
            $this->authorize('downloadProof', $transaction);
        } elseif (
            ! config('security.privacy.allow_public_proof', false)
            || ! $transaction->hasPublicProof()
        ) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses bukti transaksi ini.');
        }

        $mimeType = (string) (Storage::disk('local')->mimeType($transaction->proof_path) ?: 'application/octet-stream');
        $allowedMimes = (array) config('security.uploads.allowed_mimes', [
            'image/jpeg',
            'image/png',
            'application/pdf',
        ]);

        if (! in_array($mimeType, $allowedMimes, true)) {
            abort(415, 'Tipe berkas bukti transaksi tidak didukung.');
        }

        $filename = basename((string) ($transaction->proof_original_name ?: basename($transaction->proof_path)));
        $filename = str_replace(['"', "\r", "\n"], '', $filename) ?: 'bukti-transaksi';

        $headers = [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ];

        if ($mimeType === 'application/pdf') {
            $headers['Content-Security-Policy'] = "default-src 'none'; sandbox";

            return Storage::disk('local')->download($transaction->proof_path, $filename, $headers);
        }

        return Storage::disk('local')->response($transaction->proof_path, $filename, $headers);
    }
}
