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



if (!function_exists('getFirebaseAccessToken')) {
    function getFirebaseAccessToken()
    {
        $path = public_path('collagekey.json');

        if (!file_exists($path)) {
            throw new \Exception("Firebase service account file not found.");
        }

        $credentials = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            $path
        );

        $token = $credentials->fetchAuthToken(new Guzzle6HttpHandler(new GuzzleClient()));

        return $token['access_token'];
    }
}

if (!function_exists('getFirebaseProjectId')) {
    function getFirebaseProjectId()
    {
        $path = public_path('collagekey.json');

        if (!file_exists($path)) {
            throw new \Exception("Firebase service account file not found.");
        }

        $data = json_decode(file_get_contents($path), true);

        return $data['project_id'] ?? '';
    }
}

if (!function_exists('sendFirebaseMessageWithCurl')) {
    function sendFirebaseMessageWithCurl($deviceToken, $title, $body)
    {
        $accessToken = getFirebaseAccessToken();
        $projectId = getFirebaseProjectId();

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $payload = [
            'message' => [
                'token' => $deviceToken,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => [
                    'notification_type' => 'custom_type',
                ],
                'android' => [
                    'ttl' => '86400s',
                    'notification' => [
                        'click_action' => 'OPEN_ACTIVITY_1',
                    ],
                ],
                'apns' => [
                    'headers' => [
                        'apns-priority' => '10',
                    ],
                    'payload' => [
                        'aps' => [
                            'alert' => [
                                'title' => $title,
                                'body' => $body,
                            ],
                            'sound' => 'default',
                            'badge' => 1,
                        ],
                    ],
                ],
                'webpush' => [
                    'headers' => [
                        'TTL' => '86400',
                    ],
                ],
            ]
        ];

        $headers = [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json",
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return ['error' => curl_error($ch)];
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'response' => json_decode($response, true)
        ];
    }
}
