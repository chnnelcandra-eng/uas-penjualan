<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Toko UAS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  :root { --utama:#0f5c55; --aksen:#f2b33d; --latar:#f3f6f5; }
  body { background:var(--latar); }
  header { background:var(--utama); }
  header a { color:#d6ebe8; text-decoration:none; padding:1rem .25rem; border-bottom:3px solid transparent; }
  header a:hover, header a.aktif { color:#fff; border-color:var(--aksen); }
  main { max-width:960px; }
  h3 { color:var(--utama); font-weight:700; margin-bottom:1rem; }
  form.mb-3:not(.d-flex), form[action="/sales"], form[action="/login"], .table {
    background:#fff; border:1px solid #dde5e3; border-radius:10px;
  }
  form.mb-3:not(.d-flex), form[action="/sales"], form[action="/login"] { padding:1.25rem; }
  @media (min-width:768px) {
    form.mb-3:not(.d-flex) { display:grid; grid-template-columns:repeat(4,1fr) auto; gap:.5rem; }
    form.mb-3:not(.d-flex) input { margin:0 !important; }
  }
  .table { border-collapse:separate; border-spacing:0; overflow:hidden; }
  .table th, .table td { padding:.75rem 1rem; vertical-align:middle; }
  .table tr:first-child th { background:#e4efed; color:var(--utama); }
  .btn-primary { --bs-btn-bg:var(--utama); --bs-btn-border-color:var(--utama);
    --bs-btn-hover-bg:#0b4741; --bs-btn-hover-border-color:#0b4741;
    --bs-btn-active-bg:#0b4741; --bs-btn-active-border-color:#0b4741; }
  .tamu main { max-width:380px; padding-top:12vh; }
  .tamu h3 { text-align:center; }
  form[action="/login"] { max-width:none !important; }
  form[action="/login"] .btn { width:100%; }
</style>
</head>
<body class="{{ session('token') ? '' : 'tamu' }}">
@if(session('token'))
<header class="mb-4">
  <nav class="container d-flex align-items-center gap-3" style="max-width:960px">
    <strong class="text-white me-3">Toko UAS</strong>
    <a href="/products" class="{{ request()->is('products*') ? 'aktif' : '' }}">Produk</a>
    <a href="/sales" class="{{ request()->is('sales*') ? 'aktif' : '' }}">Penjualan</a>
    <a href="/reports" class="{{ request()->is('reports*') ? 'aktif' : '' }}">Laporan</a>
    <form method="post" action="/logout" class="ms-auto">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form>
  </nav>
</header>
@endif
<main class="container pb-5">
  @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  @yield('isi')
</main>
</body>
</html>