@extends('layout')
@section('isi')
<h3>Laporan Penjualan</h3>
<form class="d-flex gap-2 mb-3">
  <input type="date" name="dari" value="{{ $dari }}" class="form-control">
  <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
  <button class="btn btn-secondary">Filter</button>
  <a href="/reports" class="btn btn-outline-secondary">Hari ini</a>
</form>
<table class="table">
  <tr><th>Faktur</th><th>Tanggal</th><th>Kasir</th><th>Total</th></tr>
  @foreach($sales as $s)
  <tr>
    <td><a href="/reports/{{ $s['id'] }}">{{ $s['no_faktur'] }}</a></td>
    <td>{{ \Carbon\Carbon::parse($s['tanggal'])->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</td>
    <td>{{ $s['user']['name'] }}</td><td>{{ number_format($s['total']) }}</td>
  </tr>
  @endforeach
  <tr><th colspan="3">Grand Total</th><th>{{ number_format(collect($sales)->sum('total')) }}</th></tr>
</table>
@endsection