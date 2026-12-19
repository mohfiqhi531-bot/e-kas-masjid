<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Masjid — {{ $periodLabel }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.4; }
        .header { text-align: center; border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; color: #0f172a; }
        .header p { margin: 2px 0; font-size: 10px; color: #475569; }
        .meta { margin-bottom: 14px; font-size: 10px; color: #475569; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary-table td { border: 1px solid #cbd5e1; padding: 8px; width: 25%; }
        .summary-label { font-size: 9px; text-transform: uppercase; color: #64748b; display: block; }
        .summary-value { font-size: 12px; font-weight: bold; color: #0f172a; }
        h2 { font-size: 12px; margin: 14px 0 6px; color: #0f172a; border-left: 3px solid #059669; padding-left: 6px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data th { background-color: #f1f5f9; border: 1px solid #cbd5e1; padding: 6px; text-align: left; font-size: 10px; }
        table.data td { border: 1px solid #cbd5e1; padding: 6px; font-size: 10px; }
        .text-right { text-align: right; }
        .income { color: #047857; font-weight: bold; }
        .expense { color: #be123c; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 9px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $mosqueName }}</h1>
        @if($mosqueAddress)
            <p>{{ $mosqueAddress }}</p>
        @endif
        <p><strong>LAPORAN KEUANGAN KAS MASJID — {{ strtoupper($periodLabel) }}</strong></p>
    </div>

    <div class="meta">
        Periode: {{ \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') }}
        • Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-label">Pemasukan Periode</span>
                <span class="summary-value income">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Pengeluaran Periode</span>
                <span class="summary-value expense">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Surplus / Defisit</span>
                <span class="summary-value">Rp {{ number_format($summary['net_period'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Saldo Kas Resmi</span>
                <span class="summary-value">Rp {{ number_format($summary['current_balance'], 0, ',', '.') }}</span>
            </td>
        </tr>
    </table>

    <h2>Rincian Transaksi ({{ $transactions->count() }} item)</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 18%;">Kode</th>
                <th style="width: 18%;">Kategori</th>
                <th>Keterangan</th>
                <th class="text-right" style="width: 18%;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $tx)
                <tr>
                    <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $tx->transaction_code }}</td>
                    <td>{{ $tx->category?->name ?? '-' }}</td>
                    <td>{{ $tx->description }}</td>
                    <td class="text-right {{ $tx->type === 'pemasukan' ? 'income' : 'expense' }}">
                        {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen resmi dihasilkan oleh Sistem Transparansi E-Kas Masjid.
    </div>
</body>
</html>
