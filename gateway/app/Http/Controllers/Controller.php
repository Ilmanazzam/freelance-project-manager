<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

abstract class Controller
{
    /**
     * セッションに保存したJWTを使い、Project ServiceのAPIを呼び出すクライアントを返す
     */
    protected function projectApi(): PendingRequest
    {
        return Http::withToken(session('jwt_token'))
            ->baseUrl(config('microservices.project_service_url').'/api')
            ->acceptJson();
    }

    /**
     * トークンが無効・期限切れの場合、セッションを破棄してログインへ
     */
    protected function forceLogout()
    {
        session()->forget(['jwt_token', 'user']);

        return redirect()->route('login')->withErrors(['email' => 'Sesi berakhir, silakan login kembali.']);
    }
}
