<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Crypt;

class EncryptApiResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       // Proceed with the request
       $response = $next($request);

       // Check if the response is JSON (typically for API responses)
       if ($response->headers->get('Content-Type') == 'application/json') {
           // Encrypt the response content
           $encryptedContent = Crypt::encryptString($response->getContent());

           // Return the encrypted response
           return response($encryptedContent, $response->status())
               ->header('Content-Type', 'application/json');
       }

       // If not JSON, just return the original response
       return $response;
    }
}
