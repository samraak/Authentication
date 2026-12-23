<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ExpireSession
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    { if(Auth::check()){
          $session = $request->session();
     if ($session->has('last_activity')&&(time()-session('last_activity')>1800)){
        Auth::logout();
        $session->invalidate();
        $session->regeneratesession();
        return response()->json([
            'status'=>401,
            'message'=>'Session expired. Please login again.'
            ],401       
        );
     }
    }
     $request->session()->put('last_activity', time());
     return $next($request);
    }
}
