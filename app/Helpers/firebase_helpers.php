<?php

use Illuminate\Support\Facades\Log;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\Guzzle6HttpHandler;
use GuzzleHttp\Client as GuzzleClient;

/**
 * Get Firebase Access Token
 */
if (!function_exists('getFirebaseAccessToken')) {
    function getFirebaseAccessToken()
    {
        $path = public_path('Collagekey.json');
 // your service account JSON

        if (!file_exists($path)) {
            throw new \Exception("Firebase service account file not found.");
        }

        $credentials = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            $path
        );

        $token = $credentials->fetchAuthToken(new Guzzle6HttpHandler(new GuzzleClient()));

        return $token['access_token'] ?? null;
    }
}

/**
 * Get Firebase Project ID from service account
 */
if (!function_exists('getFirebaseProjectId')) {
    function getFirebaseProjectId()
    {
        $path = public_path('Collagekey.json');

        if (!file_exists($path)) {
            throw new \Exception("Firebase service account file not found.");
        }

        $data = json_decode(file_get_contents($path), true);

        return $data['project_id'] ?? '';
    }
}

/**
 * Send Firebase Push Notification using CURL
 */
if (!function_exists('sendFirebaseMessageWithCurl')) {
    function sendFirebaseMessageWithCurl($deviceToken, $title, $body)
    {
        try {
            $accessToken = getFirebaseAccessToken();
            $projectId = getFirebaseProjectId();

            if (!$accessToken || !$projectId) {
                return ['error' => 'Access token or project ID is missing'];
            }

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
                ],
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
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                return ['error' => curl_error($ch)];
            }

            curl_close($ch);

            Log::info('FCM Notification', [
                'to' => $deviceToken,
                'status' => $httpCode,
                'response' => $response
            ]);

            return [
                'status' => $httpCode,
                'response' => json_decode($response, true)
            ];

        } catch (\Exception $e) {
            Log::error('FCM Notification Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
}
