<?php
namespace App\Http\Controllers;
use App\Services\Api;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        return view('products', [
            'products' => Api::call('get', '/products'),
            'edit' => $r->edit ? Api::call('get', "/products/{$r->edit}") : null,
        ]);
    }

    public function store(Request $r)
    {
        Api::call('post', '/products', $r->only('kode','nama','harga','stok'));
        return back()->with('ok', 'Produk disimpan');
    }

    public function update(Request $r, $id)
    {
        Api::call('put', "/products/$id", $r->only('kode','nama','harga','stok'));
        return redirect('/products')->with('ok', 'Produk diubah');
    }

    public function destroy($id)
    {
        Api::call('delete', "/products/$id");
        return back()->with('ok', 'Produk dihapus');
    }
}