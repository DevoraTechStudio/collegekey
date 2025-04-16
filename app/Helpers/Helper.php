<?php

namespace App\Helpers;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\Guzzle6HttpHandler;
use GuzzleHttp\Client as GuzzleClient;
class Helper
{
    /**
     *  the provided encrypted data.
     *
     * @param  string $encryptedData
     * @return array
     */

     
    
     



public static function encryptData($data)
{
    $key = '12345678901234567890123456789012'; // Must be 32 bytes for AES-256
    $iv = random_bytes(16); // Generate a random 16-byte IV

    // Convert data to JSON string
    $plaintext = json_encode($data);

    // Encrypt using AES-256-CBC
    $ciphertext = openssl_encrypt($plaintext, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

    // Encode IV and ciphertext to Base64 and concatenate with ':'
    return base64_encode($iv) . ':' . base64_encode($ciphertext);
}

    



public static function decryptData($data)
{
    $encryptedValue = $data;
    $key = '12345678901234567890123456789012';
    [$iv, $ciphertext] = explode(':', $encryptedValue);

    // Decode from Base64
    $iv = base64_decode($iv);
    $ciphertext = base64_decode($ciphertext);

    if (strlen($iv) !== 16) {
        return null;
    }

    // Decrypt using AES-256-CBC
    $decrypted = openssl_decrypt($ciphertext, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

    // Convert decrypted JSON string to array
    return json_decode($decrypted, true);
}

}
