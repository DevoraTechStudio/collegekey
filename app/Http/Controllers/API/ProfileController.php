<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\User;
;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
use App\Models\Product;
use App\Models\Appointment;
class ProfileController extends Controller
{

    public function editprofile_old(Request $request)
    {



    
        $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);
            

             $userid = $request['userid'] ?? null;
             
        $verifytoken = $request['verifytoken'] ?? null;
        $images = $request['image'] ?? []; // Ensure images exist

        try {

            $user = User::find($userid);

            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.'
                ], 200);
            }

            // Check if the verifytoken matches the user's token (assuming the user has a 'token' column)
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200);
            }

            $validator = Validator::make($request, [
                'user_name' => 'string|max:255|unique:users,user_name,' . $userid,
                'email' => 'email|max:255|unique:users,email,' . $userid,
            ]);

            // If validation fails, return errors
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => $validator->errors(),
                ], 200); // HTTP status code 422: Unprocessable Entity
            }

            $imageName = null;
            if (!empty($images)) {
               // Define the path to save the image
               $imagePath = public_path('media/profile_image/');


               if (!preg_match('/^data:image\/(\w+);base64,/', $images, $matches)) {
               
                   return response()->json([
                       'status' => 'false',
                       'message' => 'Invalid Images.'
                   ], 200);
               }
           
               $imageData = substr($images, strpos($images, ',') + 1);
               $imageData = base64_decode($imageData);
               if ($imageData === false) {
                       
                   return response()->json([
                       'status' => 'false',
                       'message' => 'Invalid Decoding.'
                   ], 200);
                   
                   }
         
               // Get extension and generate unique filename
               $extension = $matches[1];
               $imageName = 'image_'. time() . '.' . $extension;
               $imagePaths = public_path('media/profile_image/'.$imageName);
               // Save image to server
               file_put_contents($imagePath . $imageName, $imageData);
               $cloud_flare_url = CurlController::UploadCloudImage($imagePaths);
               // Make sure the directory exists
               if (!file_exists($imagePath)) {
                   mkdir($imagePath, 0777, true);
               }
            }



            $user->update([
                'user_name' => $request['user_name'],
                'email' => $request['email'],
                'businessurl' => $request['businessurl'] ?? $user->businessurl,
                'cluburl' => $request['cluburl'] ?? $user->cluburl,
                'clubtype' => $request['clubtype'] ?? $user->clubtype,
                'businesstype' => $request['businesstype'] ?? $user->businesstype,
                'bio' => $request['bio'] ?? $user->bio,
                'image' => $imageName ?? $user->image,
                'cloud_flare_url' => $cloud_flare_url ,
            ]);
            $users = User::find($userid);
            return response()->json([
                'status' => 'success',
                'message' => 'User Edit successfully.',
                'data' => $users
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }




    public function editprofile(Request $request)
    {
        try {
            $encryptedValue = $request['encryptedvalue'];
            $requestData = Helper::decryptData($encryptedValue);
    
            $userid = $requestData['userid'] ?? null;
            $verifytoken = $requestData['verifytoken'] ?? null;
            // $images = $requestData['image'] ?? []; // Expecting direct image names
            // $cloud_flare_urls = $requestData['cloud_flare_url'] ?? []; // Expecting direct URLs
    
            // Find the user
            $user = User::find($userid);
            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.'
                ], 200);
            }
    
            // Verify token
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200);
            }
    
            // Validate input data
            $validator = Validator::make($requestData, [
                'user_name' => 'string|max:255|unique:users,user_name,' . $userid,
                'email' => 'email|max:255|unique:users,email,' . $userid,
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => $validator->errors(),
                ], 200);
            }
    
            // Update user profile with direct image and URL values
            $user->update([
                'user_name' => $requestData['user_name'] ?? $user->user_name,
                'email' => $requestData['email'] ?? $user->email,
                'businessurl' => $requestData['businessurl'] ?? $user->businessurl,
                'cluburl' => $requestData['cluburl'] ?? $user->cluburl,
                'clubtype' => $requestData['clubtype'] ?? $user->clubtype,
                'businesstype' => $requestData['businesstype'] ?? $user->businesstype,
                'bio' => $requestData['bio'] ?? $user->bio,
                'cloud_flare_url' => $requestData['cloud_flare_url'] ?? $user->cloud_flare_url,
                'image' => $requestData['image'] ?? $user->image,// Direct URLs
            ]);
    
            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully.',
                'data' => $user
            ], 200);
        } catch (Exception $e) {
            Log::error('Error: ' . $e->getMessage());
    
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
    
    public function editprofiletest(Request $request)
    {
        try {
            // $encryptedValue = $request['encryptedvalue'];
            // $requestData = Helper::decryptData($encryptedValue);

            $userid = $request['userid'] ?? null;
            $verifytoken = $request['verifytoken'] ?? null;
            // $images = $request['image'] ?? []; // Expecting direct image names
            // $cloud_flare_urls = $request['cloud_flare_url'] ?? []; // Expecting direct URLs

            // Find the user
            $user = User::find($userid);
            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.'
                ], 200);
            }

            // Verify token
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200);
            }

            // Validate input data
            // $validator = Validator::make($request, [
            //     'user_name' => 'string|max:255|unique:users,user_name,' . $userid,
            //     'email' => 'email|max:255|unique:users,email,' . $userid,
            // ]);

            // if ($validator->fails()) {
            //     return response()->json([
            //         'status' => 'false',
            //         'message' => $validator->errors(),
            //     ], 200);
            // }

            // Update user profile with direct image and URL values
            $user->update([
                'user_name' => $request['user_name'] ?? $user->user_name,
                'email' => $request['email'] ?? $user->email,
                'businessurl' => $request['businessurl'] ?? $user->businessurl,
                'cluburl' => $request['cluburl'] ?? $user->cluburl,
                'clubtype' => $request['clubtype'] ?? $user->clubtype,
                'businesstype' => $request['businesstype'] ?? $user->businesstype,
                'bio' => $request['bio'] ?? $user->bio,
                'cloud_flare_url' => $request['cloud_flare_url'] ?? $user->cloud_flare_url,
                // 'cloud_flare_url' => !empty($cloud_flare_urls) ? $cloud_flare_urls : $user->cloud_flare_url,
                'image' => $request['image'] ?? $user->image,
                // 'image' => !empty($images) ? $images : $user->image,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully.',
                'data' => $user
            ], 200);
        } catch (Exception $e) {
            Log::error('Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }

    public function editprofilefortest(Request $request)
    {
        try {
            // return $request;
            // $encryptedValue = $request['encryptedvalue'];
            // $requestData = Helper::decryptData($encryptedValue);
    
            $userid = $request['userid'] ?? null;
            $verifytoken = $request['verifytoken'] ?? null;
            $images = $request['image'] ?? []; // Expecting direct image names
            $cloud_flare_urls = $request['cloud_flare_url'] ?? []; // Expecting direct URLs
    
            // Find the user
            $user = User::find($userid);
            // return $user;
            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.'
                ], 200);
            }
  
            // Verify token
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200);
            }

            // Update user profile with direct image and URL values
            $user->update([
                'user_name' => $request['user_name'] ?? $user->user_name,
                'email' => $request['email'] ?? $user->email,
                'businessurl' => $request['businessurl'] ?? $user->businessurl,
                'cluburl' => $request['cluburl'] ?? $user->cluburl,
                'clubtype' => $request['clubtype'] ?? $user->clubtype,
                'businesstype' => $request['businesstype'] ?? $user->businesstype,
                'bio' => $request['bio'] ?? $user->bio,
                'image' => !empty($images) ? $images : $user->image, // Direct image names
                'cloud_flare_url' => !empty($cloud_flare_urls) ? $cloud_flare_urls : $user->cloud_flare_url, // Direct URLs
            ]);
    
            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully.',
                'data' => $user
            ], 200);
        } catch (Exception $e) {
            Log::error('Error: ' . $e->getMessage());
    
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
    









    public function changepassword(Request $request)
    {


        try {

            $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);

            $userid = $request['userid'];
            $verifytoken = $request['verifytoken'];
            $currentpassword = $request['currentpassword'];
            $password = $request['password'];

            $user = User::find($userid);

            if (!$user) {
                return response()->json([       
                    'status' => 'false',            
                    'message' => 'User not found.'
                ], 200);
            }
                        // Check if the verifytoken matches the user's token (assuming the user has a 'token' column)
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200); 
            }
            // echo $user->password;
            // echo $currentpassword;
            // exit;

    
            if ($user && Hash::check($currentpassword, $user->password)) {
                $user->password = Hash::make($password);
                $user->save();
                return response()->json([
                    'status' => 'success',
                    'message' => 'password update',             
                ], status: 200);
                   
            }


         
            return response()->json([
                'status' => 'success',
                'message' => 'Currentpassword is wrong',
            ], status: 200);



        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error : ' . $e->getMessage());

            // Return a generic error response                          
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], status: 200);
        }

    }



    public function navigationprofile(Request $request)
    {



    // return $request;
        $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);
            

             $userid = $request['userid'] ?? null;
             
        $verifytoken = $request['verifytoken'] ?? null;
        $post_user_id = $request['post_user_id'] ?? []; // Ensure images exist

        try {

            $user = User::find($userid);

            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.'
                ], 200);
            }

            // Check if the verifytoken matches the user's token (assuming the user has a 'token' column)
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200);
            }

       

        
     



           
            $users = User::where('id', $post_user_id)
                ->with([
                    'posts' => function($query) {
                        $query->with([
                            'postimages',
                            'comments.sender',
                            'comments.receiver',
                            'comments.replies'
                        ])->where('is_deleted', 0)->orderBy('created_at', 'desc');
                    }
                ])
                ->get();
        
                $tablex = collect([
                    'appointment' => Appointment::where('user_id', $userid)->exists(),
                    'product'     => Product::where('user_id', $userid)->exists(),
                ])->filter()->keys()->first();
                
                $exist_f = $tablex ?? 'none';
        
        
            return response()->json([
                'status' => 'success',
                'message' => 'User find successfully.',
                'data' => $users,
                'existin' => $exist_f
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
}