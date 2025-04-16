<?php
//  return $request;
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
use Symfony\Component\DomCrawler\Crawler;
class EmailverfiyController extends Controller
{
    public function verfiycollage(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];
        $decryptData = Helper::decryptData($encryptedValue);


        $email = $decryptData['email'];
        $academicApiUrl = "https://api.apyhub.com/validate/email/academic";
        $academicApiToken = "APY0GjQsnmV21iW8lirjMtqWsSDIpVsNzcSMIxp771Z8DHdlzNYiWnZRCobgj1Ib8TmRmij8DP";

        $academicResponse = Http::withHeaders([
            "Content-Type" => "application/json",
            "apy-token" => $academicApiToken
        ])->post($academicApiUrl, ['email' => $email]);

        // Debugging line to check the response
        $academicData = $academicResponse->json();

        // Check if 'data' exists in the response
        $isAcademic = $academicData['data'] ?? false; // This will default to false if 'data' is missing

        $isAcademic ? 'true' : 'false';


        if ($isAcademic != 'true') {
            return [
                'is_valid' => false,
                'message' => 'This is not student email'
            ];
        }

        // Step 2: Check if the email is deliverable
        $emailValidationApiKey = "1faf3ccebf1845238ce720da8d2e513e";
        $emailValidationApiUrl = "https://emailvalidation.abstractapi.com/v1/?api_key={$emailValidationApiKey}&email={$email}";

        $emailValidationResponse = Http::get($emailValidationApiUrl);
        $emailValidationData = $emailValidationResponse->json();

        $isDeliverable = isset($emailValidationData['deliverability']) && $emailValidationData['deliverability'] === "DELIVERABLE";
        $title = '';
        $isUniversityValid = false;
        $domain = explode('@', $email)[1];
        $response = Http::get($domain);
        if ($response->successful()) {
            // Use DomCrawler to extract the title tag
            $crawler = new Crawler($response->body());
            $title = $crawler->filter('title')->text();
            $isUniversityValid = !empty($title);
     
        }
        return response()->json([
            'status' => 'true',
            'is_valid' => $isAcademic && $isDeliverable && $isUniversityValid,
            'is_academic' => $isAcademic,
            'academic_message' => $isAcademic ? 'Success:  Student Email is valid.' : 'Failed: Student Email is not valid.',
            'deliverable' => $isDeliverable,
            'deliverable_message' => $isDeliverable ? 'Success: Email is valid.' : 'Failed: Email is not valid.',
           'university_message' => $isUniversityValid ? 'Success: University Find Sucessfully.' : 'Failed: University not Find.',
            'University' => $title,
        ], 200);
    }

 

public function verfiycollage123(Request $request)
{
    try {
        // $encryptedValue = $request['encryptedvalue'];
        // $decryptData = Helper::decryptData($encryptedValue);
        $email = $request['email'];

        // Academic Email Validation
        $academicApiUrl = "https://api.apyhub.com/validate/email/academic";
        $academicApiToken = "APY0GjQsnmV21iW8lirjMtqWsSDIpVsNzcSMIxp771Z8DHdlzNYiWnZRCobgj1Ib8TmRmij8DP";

        $academicResponse = Http::withHeaders([
            "Content-Type" => "application/json",
            "apy-token" => $academicApiToken
        ])->post($academicApiUrl, ['email' => $email]);

        if (!$academicResponse->successful()) {
            return response()->json(['error' => 'Failed to validate academic email'], 500);
        }

        $academicData = $academicResponse->json();
        $isAcademic = $academicData['data'] ?? false;

        if (!$isAcademic) {
            return response()->json([
                'is_valid' => false,
                'message' => 'This is not a student email'
            ], 400);
        }

        // Step 2: Check Email Deliverability
        $emailValidationApiKey = "1faf3ccebf1845238ce720da8d2e513e";
        $emailValidationApiUrl = "https://emailvalidation.abstractapi.com/v1/?api_key={$emailValidationApiKey}&email={$email}";

        $emailValidationResponse = Http::get($emailValidationApiUrl);
        if (!$emailValidationResponse->successful()) {
            return response()->json(['error' => 'Failed to validate email deliverability'], 500);
        }

        $emailValidationData = $emailValidationResponse->json();
        $isDeliverable = isset($emailValidationData['deliverability']) && $emailValidationData['deliverability'] === "DELIVERABLE";

        // Step 3: Validate University Website
        $domain = explode('@', $email)[1];
        $isUniversityValid = false;
        $title = '';

        try {
            $response = Http::get("https://{$domain}");
            if ($response->successful()) {
                $crawler = new Crawler($response->body());
                $title = $crawler->filter('title')->count() ? $crawler->filter('title')->text() : '';
                $isUniversityValid = !empty($title);
            }
        } catch (\Exception $e) {
            $isUniversityValid = false;
        }

        return response()->json([
            'status' => true,
            'is_valid' => $isAcademic && $isDeliverable && $isUniversityValid,
            'is_academic' => $isAcademic,
            'academic_message' => $isAcademic ? 'Success: Student Email is valid.' : 'Failed: Student Email is not valid.',
            'deliverable' => $isDeliverable,
            'deliverable_message' => $isDeliverable ? 'Success: Email is valid.' : 'Failed: Email is not valid.',
            'university_message' => $isUniversityValid ? 'Success: University found successfully.' : 'Failed: University not found.',
            'University' => $title,
        ], 200);

    } catch (\Exception $e) {
        return response()->json(['error' => 'An unexpected error occurred', 'details' => $e->getMessage()], 500);
    }
}


    public function getWebsiteTitle(Request $request)
    {
        // Send GET request to the URL
        $url = $request->input('url');
        $response = Http::get($url);

        if ($response->successful()) {
            // Use DomCrawler to extract the title tag
            $crawler = new Crawler($response->body());
            $title = $crawler->filter('title')->text();

            return response()->json([
                'title' => $title
            ]);
        }

        return response()->json([
            'error' => 'Failed to retrieve website title.'
        ], 500);
    }
}












