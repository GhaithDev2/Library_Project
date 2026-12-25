<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TypeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next,$type): Response
    {

        if($request->user()->type!=$type){
            return response()->json([
                'message'=>"unauthorized"
            ],404);
        }

            return $next($request);

    }
}
