<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Crypt;

class DecryptRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the request has the encrypted data in JSON format
        if ($request->has('jesondata')) {
            // Get the encrypted content from the request body
           return $encryptedContent = $request->input('jesondata'); // Use input() for form-data or json() for raw JSON

            try {
                // Decrypt the encrypted content
                $decryptedData = Crypt::decryptString($encryptedContent); // Decrypt the string

                // Convert decrypted string back into an array
                $dataArray = json_decode($decryptedData, true);

                // Replace the request content with the decrypted data
                $request->replace($dataArray);
            } catch (\Exception $e) {
                // Log the error message for debugging
                \Log::error('Decryption failed: ' . $e->getMessage());

                // If decryption fails, return an error response
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to decrypt data: ' . $e->getMessage(),
                ], 500);
            }
        }

        // Proceed to the next middleware/controller
        return $next($request);
    }
}
