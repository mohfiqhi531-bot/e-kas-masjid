@extends('layouts.jamaah', ['title' => 'Transaksi Publik — Jamaah', 'pageTitle' => 'Riwayat Transaksi Publik'])
@section('content')
    @include('transactions._public_list', ['detailRoute' => 'jamaah.transactions.show'])
@endsection
