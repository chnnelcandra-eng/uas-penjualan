<?php
namespace App\Http\Controllers;
use App\Services\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function form() { return view('login'); }

    public function login(Request $r)
    {
        $res = Http::acceptJson()->post(config('services.api.url').'/login', $r->only('email','password'));
        if ($res->failed()) {
            return back()->withErrors($res->json('message') ?? 'Login gagal');
        }
        $r->session()->regenerate();
        session(['token' => $res->json('token')]);
        return redirect('/products');
    }

    public function logout(Request $r)
    {
        Api::call('post', '/logout');
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }
}