@extends('layout')
@section('isi')
<h3>{{ $edit ? 'Ubah' : 'Tambah' }} Produk</h3>
<form method="post" action="{{ $edit ? '/products/'.$edit['id'] : '/products' }}" class="mb-3">
  @csrf
  @if($edit) @method('PUT') @endif
  @foreach(['kode','nama','harga','stok'] as $f)
    <input name="{{ $f }}" value="{{ old($f, $edit[$f] ?? '') }}" placeholder="{{ ucfirst($f) }}" class="form-control mb-1" required>
  @endforeach
  <button class="btn btn-primary">Simpan</button>
</form>
<table class="table">
  <tr><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
  @foreach($products as $p)
  <tr>
    <td>{{ $p['kode'] }}</td><td>{{ $p['nama'] }}</td><td>{{ number_format($p['harga']) }}</td><td>{{ $p['stok'] }}</td>
    <td>
      <a href="/products?edit={{ $p['id'] }}">Ubah</a>
      <form method="post" action="/products/{{ $p['id'] }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-link text-danger p-0">Hapus</button></form>
    </td>
  </tr>
  @endforeach
</table>
@endsection