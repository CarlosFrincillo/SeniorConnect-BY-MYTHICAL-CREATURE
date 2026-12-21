<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class CheckSimulationLogin
{
   public function handle(Request $request, Closure $next): Response
   {
       if (!$request->session()->has('logged_user')) {
           return redirect()->route('login');
       }
       return $next($request);
   }
}