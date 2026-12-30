<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Sale extends Model
{
    protected $fillable = ['no_faktur','tanggal','user_id','total'];
    protected $casts = ['tanggal'=>'datetime'];

    public function details() { return $this->hasMany(SaleDetail::class); }
    public function user() { return $this->belongsTo(User::class); }

    public function scopePeriode($q, $dari, $sampai)
    {
        return $q->when($dari, fn($q) => $q->whereDate('tanggal','>=',$dari))
                 ->when($sampai, fn($q) => $q->whereDate('tanggal','<=',$sampai));
    }

    public static function buat(array $items, int $userId): self
    {
        return DB::transaction(function () use ($items, $userId) {
            $sale = self::create([
                'no_faktur' => 'INV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(3)),
                'tanggal' => now(),
                'user_id' => $userId,
            ]);
            $total = 0;

            foreach ($items as $item) {
                $p = Product::lockForUpdate()->findOrFail($item['product_id']);
                if ($p->stok < $item['qty']) {
                    throw ValidationException::withMessages(['items' => "Stok {$p->nama} tidak cukup"]);
                }
                $subtotal = $p->harga * $item['qty'];
                $sale->details()->create([
                    'product_id'=>$p->id, 'qty'=>$item['qty'],
                    'harga'=>$p->harga, 'subtotal'=>$subtotal,
                ]);
                $p->decrement('stok', $item['qty']);
                $total += $subtotal;
            }

            $sale->update(['total'=>$total]);
            return $sale->load('details.product','user');
        });
    }
}