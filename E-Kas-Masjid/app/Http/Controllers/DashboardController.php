<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\TransactionCorrection;
use App\Models\User;
use App\Services\BalanceService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly BalanceService $balanceService
    ) {}

    public function publicHome(): View
    {
        $year = (int) now()->year;
        $summary = $this->balanceService->getSummary(publishedOnly: true);
        $monthlySummary = $this->balanceService->getSummary(
            startDate: now()->startOfMonth()->toDateString(),
            endDate: now()->endOfMonth()->toDateString(),
            publishedOnly: true
        );
        $chartData = $this->balanceService->getMonthlyChartData($year, publishedOnly: true);

        $recentTransactions = Transaction::query()
            ->published()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $mosqueName = SystemSetting::getValue('mosque_name', 'Masjid Agung Al-Ikhlas');
        $mosqueAddress = SystemSetting::getValue('mosque_address', '');

        return view('public.home', compact(
            'summary',
            'monthlySummary',
            'chartData',
            'recentTransactions',
            'mosqueName',
            'mosqueAddress',
            'year'
        ));
    }

    public function jamaah(): View
    {
        $year = (int) now()->year;
        $summary = $this->balanceService->getSummary(publishedOnly: true);
        $monthlySummary = $this->balanceService->getSummary(
            startDate: now()->startOfMonth()->toDateString(),
            endDate: now()->endOfMonth()->toDateString(),
            publishedOnly: true
        );
        $chartData = $this->balanceService->getMonthlyChartData($year, publishedOnly: true);

        $recentTransactions = Transaction::query()
            ->published()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $incomeBreakdown = $this->balanceService->getCategoryBreakdown(
            Transaction::TYPE_PEMASUKAN,
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString(),
            publishedOnly: true
        );

        $expenseBreakdown = $this->balanceService->getCategoryBreakdown(
            Transaction::TYPE_PENGELUARAN,
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString(),
            publishedOnly: true
        );

        return view('jamaah.dashboard', compact(
            'summary',
            'monthlySummary',
            'chartData',
            'recentTransactions',
            'incomeBreakdown',
            'expenseBreakdown',
            'year'
        ));
    }

    public function bendahara(): View
    {
        $year = (int) now()->year;
        $summary = $this->balanceService->getSummary();
        $chartData = $this->balanceService->getMonthlyChartData($year);

        $counts = [
            'pending' => Transaction::query()->pending()->count(),
            'approved' => Transaction::query()->approved()->count(),
            'rejected' => Transaction::query()->rejected()->count(),
            'pending_corrections' => TransactionCorrection::query()->pending()->count(),
        ];

        $recentTransactions = Transaction::query()
            ->with(['category', 'creator'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $recentCorrections = TransactionCorrection::query()
            ->with(['transaction', 'requester'])
            ->latest()
            ->limit(5)
            ->get();

        return view('bendahara.dashboard', compact(
            'summary',
            'chartData',
            'counts',
            'recentTransactions',
            'recentCorrections',
            'year'
        ));
    }

    public function admin(): View
    {
        $year = (int) now()->year;
        $summary = $this->balanceService->getSummary();
        $chartData = $this->balanceService->getMonthlyChartData($year);

        $stats = [
            'total_users' => User::query()->count(),
            'total_bendahara' => User::query()->where('role', User::ROLE_BENDAHARA)->count(),
            'total_transactions' => Transaction::query()->count(),
            'pending_transactions' => Transaction::query()->pending()->count(),
            'pending_corrections' => TransactionCorrection::query()->pending()->count(),
            'trashed_transactions' => Transaction::onlyTrashed()->count(),
        ];

        $pendingTransactions = Transaction::query()
            ->pending()
            ->with(['category', 'creator'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $pendingCorrections = TransactionCorrection::query()
            ->pending()
            ->with(['transaction.category', 'requester'])
            ->latest()
            ->limit(5)
            ->get();

        $recentAuditLogs = AuditLog::query()
            ->latest('created_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'summary',
            'chartData',
            'stats',
            'pendingTransactions',
            'pendingCorrections',
            'recentAuditLogs',
            'year'
        ));
    }
}
