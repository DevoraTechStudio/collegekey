<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;

class CurlController extends Controller
{

    public static function UploadVideoAPI($url){

        $endpoint = "https://api.cloudflare.com/client/v4/accounts/73c19810eacfd2d04462bad221d66d00/stream/copy/";

        // API Token
        $api_token = "2ERL5FveTZ72IjpzR1n0EsV4g8QdSORNWT7jWqN_";

        // URL of the video to download
        // $video_url = "https://uptechwebsolutions.com/myqueen/story/uploads/Story_image0_1710847272750.mp4";
        // echo $url;
        // exit;
    
        // Initialize cURL session
        try {
            // Initialize cURL session
            $ch = curl_init();
            
            // Set cURL options
            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Authorization: Bearer $api_token",
                "Content-Type: application/json"
            ));
            
            // Prepare the video data
            $video_data = array(
                "url" => $url,
            );
            
            // Set the POST data
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($video_data));
            
            // Execute the cURL request
            $response = curl_exec($ch);

            // print_r($response);

            Log::info('cURL Response:', ['response' => $response]);

            
            // Check for cURL errors
            if(curl_errno($ch)) {
                throw new Exception('cURL error: ' . curl_error($ch));
            }
            
            // Close cURL session
            curl_close($ch);
            
            // Decode the response
            $responseData = json_decode(stripslashes($response), true);
            
            // Check if the request was successful
            if($responseData['success'] == true){
                $video_url = $responseData['result']['preview'];
            } else {
                throw new Exception('Request failed: ' . $responseData['message']);
            }
            
            return $video_url;

            
        } catch(Exception $e) {
            // Handle any exceptions
            echo 'Error: ' . $e->getMessage();
        }
    }

	public static function UploadCloudImage($imagePath){

        // return $url;
        $token ='2ERL5FveTZ72IjpzR1n0EsV4g8QdSORNWT7jWqN_';
        $end_point_url = 'https://api.cloudflare.com/client/v4/accounts/73c19810eacfd2d04462bad221d66d00/images/v1';
        // $end_point_url = 'https://api.cloudflare.com/client/v4/accounts/fgdfgdfgd/images/v1';

        if (!filter_var($end_point_url, FILTER_VALIDATE_URL)) {
            die('Invalid URL: ' . $end_point_url);
        }
        
      
    if (!file_exists($imagePath)) {
        return 'Image file not found: ' . $imagePath;
    }
    $ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $end_point_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);

// Set headers — include content type for file uploads
$headers = [
    'Authorization: Bearer ' . $token,
    'Content-Type: multipart/form-data'
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Prepare the file upload
$postData = [
    'file' => curl_file_create($imagePath)
];
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

// Execute cURL request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo 'cURL error: ' . curl_error($ch);
    curl_close($ch);
    exit;
}

// Close cURL session
curl_close($ch);

// Decode JSON response
$responseData = json_decode($response, true);

// Debugging: check Cloudflare's response
var_dump($responseData);

$cloud_image_url = null;
if (isset($responseData['success']) && $responseData['success'] === true) {
    $variants = $responseData['result']['variants'] ?? [];
    $cloud_image_url = $variants[0] ?? null;
}

return $cloud_image_url;
    }
}