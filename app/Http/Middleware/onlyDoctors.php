<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class onlyDoctors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       if(session()->has('doctorid')){
 return $next($request);
    }
       else{
        return redirect('doctorlogin')->with('unregistereddoctor','Please log in or register as doctor to access this feature');
       }
    }
}
