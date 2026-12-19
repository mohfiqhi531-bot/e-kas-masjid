@extends('layouts.jamaah', ['title' => 'Detail Transaksi ' . $transaction->transaction_code, 'pageTitle' => 'Detail Transaksi'])
@section('content')
    @include('transactions._public_detail', ['backRoute' => 'jamaah.transactions.index'])
@endsection
