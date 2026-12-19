<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCorrectionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionCorrection;
use App\Services\CorrectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CorrectionController extends Controller
{
    public function __construct(
        private readonly CorrectionService $correctionService
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', TransactionCorrection::class);

        $query = TransactionCorrection::query()
            ->with(['transaction.category', 'requester', 'reviewer'])
            ->latest();

        if ($request->filled('status') && in_array($request->status, [
            TransactionCorrection::STATUS_PENDING,
            TransactionCorrection::STATUS_APPROVED,
            TransactionCorrection::STATUS_REJECTED,
        ], true)) {
            $query->where('status', $request->status);
        }

        $corrections = $query->paginate(15)->withQueryString();

        return view('corrections.index', compact('corrections'));
    }

    public function create(Transaction $transaction): View
    {
        $this->authorize('create', TransactionCorrection::class);

        if (! $transaction->isApproved()) {
            abort(403, 'Koreksi hanya dapat diajukan untuk transaksi berstatus Approved.');
        }

        $transaction->load('category');
        $categories = Category::query()
            ->active()
            ->where('type', $transaction->type)
            ->orderBy('name')
            ->get();

        return view('corrections.create', compact('transaction', 'categories'));
    }

    public function store(StoreCorrectionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('create', TransactionCorrection::class);

        $validated = $request->validated();

        $this->correctionService->requestCorrection(
            transaction: $transaction,
            bendahara: $request->user(),
            newData: $validated,
            reason: $validated['reason']
        );

        return redirect()
            ->route('corrections.index')
            ->with('success', "Pengajuan koreksi untuk transaksi {$transaction->transaction_code} berhasil dikirim dan menunggu persetujuan Administrator.");
    }

    public function approve(Request $request, TransactionCorrection $correction): RedirectResponse
    {
        $this->authorize('approve', $correction);

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->correctionService->approveCorrection(
            correction: $correction,
            admin: $request->user(),
            reviewNotes: $validated['review_notes'] ?? null
        );

        return back()->with('success', 'Pengajuan koreksi disetujui dan perubahan telah diterapkan secara atomik.');
    }

    public function reject(Request $request, TransactionCorrection $correction): RedirectResponse
    {
        $this->authorize('reject', $correction);

        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'review_notes.required' => 'Catatan penolakan koreksi wajib diisi.',
        ]);

        $this->correctionService->rejectCorrection(
            correction: $correction,
            admin: $request->user(),
            reviewNotes: $validated['review_notes']
        );

        return back()->with('success', 'Pengajuan koreksi telah ditolak.');
    }
}
