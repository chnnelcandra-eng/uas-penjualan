<?php
namespace Database\Seeders;

use App\Models\{User, Product};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name'=>'Admin', 'email'=>'admin@uas.test', 'password'=>'password']);
        Product::create(['kode'=>'P001', 'nama'=>'Buku', 'harga'=>5000, 'stok'=>50]);
        Product::create(['kode'=>'P002', 'nama'=>'Pulpen', 'harga'=>3000, 'stok'=>100]);
    }
}