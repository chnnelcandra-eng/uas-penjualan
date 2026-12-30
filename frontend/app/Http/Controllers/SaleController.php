<?php
namespace App\Http\Controllers;
use App\Services\Api;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function create()
    {
        return view('sale', ['products' => Api::call('get', '/products')]);
    }

    public function store(Request $r)
    {
        $items = array_values(array_filter($r->input('items', []), fn($i) => !empty($i['product_id'])));
        $sale = Api::call('post', '/sales', ['items' => $items]);
        return redirect("/reports/{$sale['id']}")->with('ok', 'Transaksi tersimpan');
    }

    public function report(Request $r)
    {
        $dari = $r->input('dari', now()->toDateString());
        $sampai = $r->input('sampai', now()->toDateString());

        return view('report', [
            'sales' => Api::call('get', '/reports/sales', compact('dari','sampai')),
            'dari' => $dari,
            'sampai' => $sampai,
        ]);
    }

    public function detail($id)
    {
        return view('detail', ['sale' => Api::call('get', "/reports/sales/$id")]);
    }
}