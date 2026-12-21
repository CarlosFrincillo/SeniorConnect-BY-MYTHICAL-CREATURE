<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
 public function handle(Request $request, Closure $next, string $role): Response
 {
 if (!$request->session()->has('logged_user')) {
 return redirect()->route('login');
 }
 if (session('logged_user.role') !== $role) {
 abort(403);
 }
 return $next($request);
 }
}
