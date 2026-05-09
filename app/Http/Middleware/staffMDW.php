<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class staffMDW
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) 
        {
            if( Auth::user()->role_as == '@1$0S')
            {
                return $next($request);
            }else{
                return response(view('user_pages/errors-404'), 404);

            }
            
        } else {
            // User is not authenticated or does not have the appropriate role
            return response(view('user_pages/errors-404'), 404);
        }
    }
}
