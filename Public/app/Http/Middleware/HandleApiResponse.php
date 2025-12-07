<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleApiResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Si c'est une requête API et que la réponse n'est pas déjà formatée
        if ($request->is('api/*') && !isset($response->getData()->status)) {
            $data = $response->getData();
            
            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                return response()->json([
                    'status' => 'success',
                    'data' => $data,
                ], $response->getStatusCode());
            }
        }

        return $response;
    }
}








