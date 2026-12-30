<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{Product, SaleDetail};
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function rules($id = null)
    {
        return [
            'kode'=>"required|unique:products,kode,$id",
            'nama'=>'required',
            'harga'=>'required|integer|min:0',
            'stok'=>'required|integer|min:0',
        ];
    }

    public function index() { return Product::all(); }
    public function show(Product $product) { return $product; }

    public function store(Request $r)
    {
        return response()->json(Product::create($r->validate($this->rules())), 201);
    }

    public function update(Request $r, Product $product)
    {
        $product->update($r->validate($this->rules($product->id)));
        return $product;
    }

    public function destroy(Product $product)
    {
        if (SaleDetail::where('product_id', $product->id)->exists()) {
            return response()->json(['message'=>'Produk sudah pernah terjual'], 422);
        }
        $product->delete();
        return response()->json(['message'=>'Produk dihapus']);
    }
}