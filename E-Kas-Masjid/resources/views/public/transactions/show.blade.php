@extends('layouts.public', ['title' => 'Detail Transaksi ' . $transaction->transaction_code])
@section('content')
    @include('transactions._public_detail', ['backRoute' => 'public.transactions.index'])
@endsection
