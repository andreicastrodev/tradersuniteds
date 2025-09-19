<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LowercaseUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $path = $request->path();
        $lowercasePath = strtolower($path);

        if ($path !== $lowercasePath) {
            return redirect()->to($request->getSchemeAndHttpHost() . '/' . $lowercasePath);
        }

        return $next($request);
    }
}
