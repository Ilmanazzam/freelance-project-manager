<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class VerifyJwtToken
{
    /**
     * Auth Serviceが発行したJWTを、共有JWT_SECRETで検証する。
     * Project Serviceにはusersテーブルが無いため、DB参照は行わず、
     * トークンのpayload(sub=user_id, role)を直接request属性に格納する。
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $payload = JWTAuth::parseToken()->getPayload();
        } catch (TokenExpiredException $e) {
            return response()->json(['error' => 'Token has expired'], 401);
        } catch (TokenInvalidException $e) {
            return response()->json(['error' => 'Token is invalid'], 401);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Token not provided'], 401);
        }

        $request->attributes->set('auth_user_id', (int) $payload->get('sub'));
        $request->attributes->set('auth_role', $payload->get('role'));

        return $next($request);
    }
}
