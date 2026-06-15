<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * JWTペイロードのsubクレーム(Auth ServiceのユーザーID)
     */
    protected function authUserId(Request $request): int
    {
        return (int) $request->attributes->get('auth_user_id');
    }

    /**
     * JWTペイロードのroleクレームがadminかどうか
     */
    protected function isAdmin(Request $request): bool
    {
        return $request->attributes->get('auth_role') === 'admin';
    }
}
