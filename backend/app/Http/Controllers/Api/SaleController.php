<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'items'=>'required|array|min:1',
            'items.*.product_id'=>'required|distinct|exists:products,id',
            'items.*.qty'=>'required|integer|min:1',
        ]);
        return response()->json(Sale::buat($data['items'], $r->user()->id), 201);
    }

    public function report(Request $r)   // master
    {
        return Sale::with('user:id,name')->periode($r->dari, $r->sampai)->latest('tanggal')->get();
    }

    public function detail(Sale $sale)   // master + detail
    {
        return $sale->load('user:id,name', 'details.product');
    }
}