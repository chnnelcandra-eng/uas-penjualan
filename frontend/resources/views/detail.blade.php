@extends('layout')
@section('isi')
<h3>Detail {{ $sale['no_faktur'] }}</h3>
<p>Tanggal: {{ \Carbon\Carbon::parse($sale['tanggal'])->timezone(config('app.timezone'))->format('d/m/Y H:i') }}<br>Kasir: {{ $sale['user']['name'] }}</p>
<table class="table">
  <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
  @foreach($sale['details'] as $d)
  <tr><td>{{ $d['product']['nama'] }}</td><td>{{ number_format($d['harga']) }}</td><td>{{ $d['qty'] }}</td><td>{{ number_format($d['subtotal']) }}</td></tr>
  @endforeach
  <tr><th colspan="3">Total</th><th>{{ number_format($sale['total']) }}</th></tr>
</table>
@endsection