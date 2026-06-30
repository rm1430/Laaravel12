<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgeCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        // print_r($request->age);
        // echo "echo from age check middleware";
        if($request->age<18){
            return response("You are not allowed to access this page",403);
        }
        else{
            return $next($request);
        }
    }
}
