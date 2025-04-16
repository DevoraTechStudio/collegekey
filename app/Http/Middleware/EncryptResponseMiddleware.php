<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\Helper;

class EncryptResponseMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 🔓 Decrypt incoming request data
        if ($request->has('encryptedText')) {
            $decryptedData = Helper::decryptData($request->input('encryptedText'));
            if (!$decryptedData) {
                return response()->json(['error' => 'Invalid encrypted data'], 400);
            }
            $request->merge($decryptedData); // Merge decrypted data into the request
        }

        // ⏩ Process request
        $response = $next($request);

        // 🔒 Encrypt outgoing response data
        $data = $response->getData(true);
        $encryptedData = Helper::encryptData($data);

        // Return both encrypted and decrypted data
        return response()->json([
            'encryptedText' => $encryptedData,
            'decryptedData' => $data // Optional: for debugging purposes
        ]);
    }
}
