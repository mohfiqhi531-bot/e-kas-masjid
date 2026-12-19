@extends('layouts.public', ['title' => 'Transaksi Publik'])
@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Riwayat Transaksi Publik</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Daftar transaksi keuangan masjid yang telah disetujui dan dipublikasikan</p>
    </div>
    @include('transactions._public_list', ['detailRoute' => 'public.transactions.show'])
@endsection
