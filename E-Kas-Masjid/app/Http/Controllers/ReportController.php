<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Services\BalanceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly BalanceService $balanceService
    ) {}

    public function index(Request $request): View
    {
        $reportData = $this->buildReportData($request);

        return view('reports.index', $reportData);
    }

    public function exportPdf(Request $request): Response
    {
        $reportData = $this->buildReportData($request);

        $pdf = Pdf::loadView('reports.pdf', $reportData)
            ->setPaper('a4', 'portrait');

        $filename = sprintf('laporan-kas-masjid-%s.pdf', now()->format('Ymd-His'));

        return $pdf->download($filename);
    }

    private function buildReportData(Request $request): array
    {
        $user = $request->user();
        $publishedOnly = ! $user || $user->isJamaah();

        $period = $request->input('period', 'bulanan');
        $type = $request->input('type', 'all');

        $today = Carbon::today();
        $selectedDate = $request->input('date', $today->toDateString());
        $selectedMonth = (int) $request->input('month', $today->month);
        $selectedYear = (int) $request->input('year', $today->year);

        [$startDate, $endDate, $periodLabel] = match ($period) {
            'harian' => [
                Carbon::parse($selectedDate)->toDateString(),
                Carbon::parse($selectedDate)->toDateString(),
                'Harian (' . Carbon::parse($selectedDate)->translatedFormat('d F Y') . ')',
            ],
            'tahunan' => [
                Carbon::create($selectedYear, 1, 1)->startOfYear()->toDateString(),
                Carbon::create($selectedYear, 12, 31)->endOfYear()->toDateString(),
                "Tahunan ({$selectedYear})",
            ],
            'custom' => [
                $request->input('start_date', $today->copy()->startOfMonth()->toDateString()),
                $request->input('end_date', $today->toDateString()),
                'Periode Kustom',
            ],
            default => [
                Carbon::create($selectedYear, $selectedMonth, 1)->startOfMonth()->toDateString(),
                Carbon::create($selectedYear, $selectedMonth, 1)->endOfMonth()->toDateString(),
                'Bulanan (' . Carbon::create($selectedYear, $selectedMonth, 1)->translatedFormat('F Y') . ')',
            ],
        };

        $query = Transaction::query()
            ->approved()
            ->with('category')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->orderBy('transaction_date')
            ->orderBy('id');

        if ($publishedOnly) {
            $query->where('is_published', true);
        }

        if (in_array($type, [Transaction::TYPE_PEMASUKAN, Transaction::TYPE_PENGELUARAN], true)) {
            $query->where('type', $type);
        }

        $transactions = $query->get();
        $summary = $this->balanceService->getSummary($startDate, $endDate, $publishedOnly);
        $incomeBreakdown = $this->balanceService->getCategoryBreakdown(Transaction::TYPE_PEMASUKAN, $startDate, $endDate, $publishedOnly);
        $expenseBreakdown = $this->balanceService->getCategoryBreakdown(Transaction::TYPE_PENGELUARAN, $startDate, $endDate, $publishedOnly);

        $mosqueName = SystemSetting::getValue('mosque_name', 'Masjid Agung Al-Ikhlas');
        $mosqueAddress = SystemSetting::getValue('mosque_address', '');

        return compact(
            'period',
            'type',
            'selectedDate',
            'selectedMonth',
            'selectedYear',
            'startDate',
            'endDate',
            'periodLabel',
            'transactions',
            'summary',
            'incomeBreakdown',
            'expenseBreakdown',
            'mosqueName',
            'mosqueAddress',
            'publishedOnly'
        );
    }
}
