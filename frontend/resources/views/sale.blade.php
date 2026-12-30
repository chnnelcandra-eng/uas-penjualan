@extends('layout')
@section('isi')
<h3>Penjualan</h3>
<form method="post" action="/sales">
  @csrf
  @for($i = 0; $i < 5; $i++)
  <div class="d-flex gap-2 mb-2">
    <select name="items[{{ $i }}][product_id]" class="form-select">
      <option value="">Pilih produk</option>
      @foreach($products as $p)
        <option value="{{ $p['id'] }}">{{ $p['nama'] }} (stok {{ $p['stok'] }})</option>
      @endforeach
    </select>
    <input type="number" min="1" name="items[{{ $i }}][qty]" class="form-control" placeholder="Qty">
  </div>
  @endfor
  <button class="btn btn-primary">Simpan Transaksi</button>
</form>
@endsection