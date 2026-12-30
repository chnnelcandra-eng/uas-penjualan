<?php
namespace App\Services;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class Api
{
    public static function call(string $method, string $url, array $data = [])
    {
        $http = Http::baseUrl(config('services.api.url'))
            ->acceptJson()->withToken(session('token'));
        $res = $method === 'get' ? $http->get($url, $data) : $http->$method($url, $data);

        if ($res->status() === 401) {
            session()->forget('token');
            throw new HttpResponseException(redirect('/login'));
        }
        if ($res->status() === 422) {
            throw ValidationException::withMessages(['api' => $res->json('message')]);
        }
        return $res->throw()->json();
    }
}