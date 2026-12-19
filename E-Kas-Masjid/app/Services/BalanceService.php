<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BalanceService
{
    public function getInitialBalance(): float
    {
        return (float) SystemSetting::getValue('initial_balance', '0.00');
    }

    /**
     * Hitung ringkasan kas resmi:
     * Saldo = Saldo Awal + Pemasukan Approved (tidak dihapus) - Pengeluaran Approved (tidak dihapus).
     * Transaksi Pending, Rejected, dan Soft-Deleted tidak pernah memengaruhi saldo.
     */
    public function getSummary(?string $startDate = null, ?string $endDate = null, bool $publishedOnly = false): array
    {
        $initialBalance = $this->getInitialBalance();

        $baseQuery = Transaction::query()->approved();

        if ($publishedOnly) {
            $baseQuery->where('is_published', true);
        }

        if ($startDate) {
            $baseQuery->whereDate('transaction_date', '>=', $startDate);
        }

        if ($endDate) {
            $baseQuery->whereDate('transaction_date', '<=', $endDate);
        }

        $totalIncome = (float) (clone $baseQuery)->income()->sum('amount');
        $totalExpense = (float) (clone $baseQuery)->expense()->sum('amount');

        // Saldo kas keseluruhan selalu dihitung dari Saldo Awal + seluruh Approved s.d. akhir periode (jika endDate diset)
        $cumulativeQuery = Transaction::query()->approved();
        if ($publishedOnly) {
            $cumulativeQuery->where('is_published', true);
        }
        if ($endDate) {
            $cumulativeQuery->whereDate('transaction_date', '<=', $endDate);
        }

        $cumulativeIncome = (float) (clone $cumulativeQuery)->income()->sum('amount');
        $cumulativeExpense = (float) (clone $cumulativeQuery)->expense()->sum('amount');
        $currentBalance = round($initialBalance + $cumulativeIncome - $cumulativeExpense, 2);

        return [
            'initial_balance' => round($initialBalance, 2),
            'total_income' => round($totalIncome, 2),
            'total_expense' => round($totalExpense, 2),
            'net_period' => round($totalIncome - $totalExpense, 2),
            'current_balance' => $currentBalance,
        ];
    }

    /**
     * Data grafik bulanan 12 bulan untuk tahun tertentu (hanya transaksi Approved).
     */
    public function getMonthlyChartData(int $year, bool $publishedOnly = false): array
    {
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        $query = Transaction::query()
            ->approved()
            ->whereYear('transaction_date', $year);

        if ($publishedOnly) {
            $query->where('is_published', true);
        }

        $transactions = $query->get(['type', 'amount', 'transaction_date']);

        $grouped = [];
        foreach ($transactions as $tx) {
            $month = (int) Carbon::parse($tx->transaction_date)->format('n');
            $grouped[$month][$tx->type] = ($grouped[$month][$tx->type] ?? 0) + (float) $tx->amount;
        }

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        for ($m = 1; $m <= 12; $m++) {
            $labels[] = $monthNames[$m];
            $incomeData[] = round($grouped[$m][Transaction::TYPE_PEMASUKAN] ?? 0, 2);
            $expenseData[] = round($grouped[$m][Transaction::TYPE_PENGELUARAN] ?? 0, 2);
        }

        return [
            'labels' => $labels,
            'income' => $incomeData,
            'expense' => $expenseData,
        ];
    }

    /**
     * Rincian total per kategori untuk transaksi Approved.
     */
    public function getCategoryBreakdown(
        string $type,
        ?string $startDate = null,
        ?string $endDate = null,
        bool $publishedOnly = false
    ): Collection {
        $query = Transaction::query()
            ->select('category_id', DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as total_count'))
            ->approved()
            ->where('type', $type)
            ->with('category:id,name')
            ->groupBy('category_id');

        if ($publishedOnly) {
            $query->where('is_published', true);
        }

        if ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }

        return $query->orderByDesc('total_amount')->get();
    }
}
