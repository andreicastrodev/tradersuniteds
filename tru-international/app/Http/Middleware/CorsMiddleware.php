<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        if ($request->getMethod() === 'OPTIONS') {
            return response('', 200)
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Accept,Content-Type, Authorization');
        }

        $response = $next($request);

        // Add CORS headers
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Accept,Content-Type, Authorization');

        return $response;
    }
}


// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;

// class CorsMiddleware
// {
//     public function handle($request, Closure $next)
//     {
//         if ($request->getMethod() === 'OPTIONS') {
//             return response('', 200)
//                 ->header('Access-Control-Allow-Origin', '*')
//                 ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
//                 ->header('Access-Control-Allow-Headers', 'Accept,Content-Type, Authorization');
//         }

//         $response = $next($request);

//         // Check if the response is a BinaryFileResponse (for file downloads)
//         if ($response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) {
//             // Set headers for file downloads
//             $response->headers->set('Access-Control-Allow-Origin', '*');
//             $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
//             $response->headers->set('Access-Control-Allow-Headers', 'Accept,Content-Type, Authorization');
//         } else {
//             // Set headers for other responses
//             $response->headers->set('Access-Control-Allow-Origin', '*');
//             $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
//             $response->headers->set('Access-Control-Allow-Headers', 'Accept,Content-Type, Authorization');
//         }

//         return $response;
//     }
// }