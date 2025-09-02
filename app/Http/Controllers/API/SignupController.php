<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\Models\User;
use App\Models\Clubbusines;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
class SignupController extends Controller
{
    public function index_old(Request $request)
    {

        try {

            $encryptedValue = $request['encryptedvalue'];
            $decryptdata = Helper::decryptData($encryptedValue);

            // Extract necessary data from the decrypted data
            $user_name = $decryptdata['user_name'] ?? null;
            $email = $decryptdata['email'] ?? null;
            $password = $decryptdata['password'] ?? null;
            $role = $decryptdata['role'] ?? null;
            $businessurl = $decryptdata['businessurl'] ?? null;
            $cluburl = $decryptdata['cluburl'] ?? null;
            $clubtype = $decryptdata['clubtype'] ?? null;
            $businesstype = $decryptdata['businesstype'] ?? null;
            $customclubtype = $decryptdata['customclubtype'] ?? null;
            $custombusinesstype = $decryptdata['custombusinesstype'] ?? null;
            $university_name = $decryptdata['university_name'] ?? null;
            $images = $decryptdata['image'] ?? null;

            // Validator to ensure required fields are provided and valid
            $validator = Validator::make($decryptdata, [
                'user_name' => 'required|string|max:255|unique:users,user_name',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:4',
            ]);

            // If validation fails, return errors
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => $validator->errors(),
                ], 200); // HTTP status code 422: Unprocessable Entity
            }

            if ($customclubtype) {
                $custom_club = Clubbusines::create([
                    'type' => "club",
                    'name' => $customclubtype,
                    'cate' => 'sub',
                ]);
                $clubtype_id = $custom_club->id; // Assign new club type ID
            } else {
                $clubtype_id = $clubtype; // Use selected club type ID
            }

            if ($custombusinesstype) {
                $custom_busines = Clubbusines::create([
                    "type" => "business",
                    "name" => $custombusinesstype,
                    'cate' => 'sub',
                ]);
                $businesstype_id = $custom_busines->id; // Assign new business type ID
            } else {
                $businesstype_id = $businesstype; // Use selected business type ID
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
                $imageName = 'image_' . time() . '.' . $extension;
                $imagePaths = public_path('media/profile_image/' . $imageName);
                // Save image to server
                file_put_contents($imagePath . $imageName, $imageData);
                $cloud_flare_url = CurlController::UploadCloudImage($imagePaths);
                // Make sure the directory exists
                if (!file_exists($imagePath)) {
                    mkdir($imagePath, 0777, true);
                }

            }

            $user = User::create([
                'user_name' => $user_name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'businessurl' => $businessurl,
                'cluburl' => $cluburl,
                'clubtype' => $clubtype_id,
                'businesstype' => $businesstype_id,
                'verifytoken' => 'testuniconnact',
                'university_name' => $university_name, // Add university field
                'image' => $imageName
            ]);
            $existingStudents = User::where('university_name', $university_name)
                ->where('id', '!=', $user->id) // Exclude the newly registered user
                ->get();

            if (!empty($clubtype_id) || !empty($businesstype_id)) {
                foreach ($existingStudents as $student) {
                    $type = !empty($clubtype_id) ? "club" : "business"; // Determine the type dynamically
                    $name = !empty($clubtype_id) ? $user_name : $user_name; // Assign appropriate name
                    $message = 'A new ' . $type . ', "' . $name . '", has been registered at ' . $university_name . '. Check it out!';

                    Notification::create([
                        'sender_id' => $user->id,
                        'message' => $message,
                        'type' => $type,
                    ]);

                    Helper::sendPushNotification($student->fcm_token, "New $type at $university_name", $message);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully.',
                'data' => $user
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





    public function indexfortest(Request $request)
    {
        try {
            // Extract necessary data from the request
            $user_name = $request->input('user_name');
            $email = $request->input('email');
            $password = $request->input('password');
            $role = $request->input('role');
            $businessurl = $request->input('businessurl');
            $cluburl = $request->input('cluburl');
            $clubtype = $request->input('clubtype');
            $businesstype = $request->input('businesstype');
            $customclubtype = $request->input('customclubtype');
            $custombusinesstype = $request->input('custombusinesstype');
            $university_name = $request->input('university_name');
            $images = $request->input('image', []);
            $cloud_flare_urls = $request->input('cloud_flare_url', []);

            // Validate input data
            $validator = Validator::make($request->all(), [
                'user_name' => 'required|string|max:255|unique:users,user_name',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:4',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => $validator->errors(),
                ], 422);
            }

            // Handle custom club or business type creation
            $clubtype_id = $clubtype;
            $businesstype_id = $businesstype;

            if ($customclubtype) {
                $club = Clubbusines::create([
                    'type' => "club",
                    'name' => $customclubtype,
                    'cate' => 'sub',
                ]);
                $clubtype_id = $club->id;
            }

            if ($custombusinesstype) {
                $business = Clubbusines::create([
                    "type" => "business",
                    "name" => $custombusinesstype,
                    'cate' => 'sub',
                ]);
                $businesstype_id = $business->id;
            }

            // Create the user
            $user = User::create([
                'user_name' => $user_name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'businessurl' => $businessurl,
                'cluburl' => $cluburl,
                'clubtype' => $clubtype_id,
                'businesstype' => $businesstype_id,
                'verifytoken' => 'testuniconnact',
                'university_name' => $university_name,
                'cloud_flare_url' => json_encode($cloud_flare_urls), // Ensure correct data format
                'image' => json_encode($images), // Store as JSON
            ]);

            // Notify existing students about the new club or business
            if ($clubtype_id || $businesstype_id) {
                $existingStudents = User::where('university_name', $university_name)
                    ->where('id', '!=', $user->id)
                    ->get();

                foreach ($existingStudents as $student) {
                    $type = $clubtype_id ? "club" : "business";
                    $message = "A new $type, \"$user_name\", has been registered at $university_name. Check it out!";

                    Notification::create([
                        'sender_id' => $user->id,
                        'message' => $message,
                        'type' => $type,
                    ]);

                    Helper::sendPushNotification($student->fcm_token, "New $type at $university_name", $message);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully.',
                'data' => $user
            ], 201); // 201: Created

        } catch (Exception $e) {
            // Log the error for debugging
            Log::error('Error creating user: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.',
            ], 500); // 500: Internal Server Error
        }
    }




    public function index(Request $request)
    {

        try {
            $encryptedValue = $request['encryptedvalue'];
            $decryptdata = Helper::decryptData($encryptedValue);

            // Extract necessary data from the decrypted data
            $user_name = $decryptdata['user_name'] ?? null;
            $email = $decryptdata['email'] ?? null;
            $password = $decryptdata['password'] ?? null;
            $role = $decryptdata['role'] ?? null;
            $businessurl = $decryptdata['businessurl'] ?? null;
            $cluburl = $decryptdata['cluburl'] ?? null;
            $clubtype = $decryptdata['clubtype'] ?? null;
            $businesstype = $decryptdata['businesstype'] ?? null;
            $customclubtype = $decryptdata['customclubtype'] ?? null;
            $custombusinesstype = $decryptdata['custombusinesstype'] ?? null;
            $university_name = $decryptdata['university_name'] ?? null;
            $images = $decryptdata['image'] ?? [];
            $cloud_flare_urls = $decryptdata['cloud_flare_url'] ?? [];
            $fcm_token = $decryptdata['fcm_token'] ?? null;

            // Validator to ensure required fields are provided and valid
            $validator = Validator::make($decryptdata, [
                'user_name' => 'required|string|max:255|unique:users,user_name',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:4',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => $validator->errors(),
                ], 200);
            }

            if ($customclubtype) {
                $custom_club = Clubbusines::create([
                    'type' => "club",
                    'name' => $customclubtype,
                    'cate' => 'sub',
                ]);
                $clubtype_id = $custom_club->id;
            } else {
                $clubtype_id = $clubtype;
            }

            if ($custombusinesstype) {
                $custom_busines = Clubbusines::create([
                    "type" => "business",
                    "name" => $custombusinesstype,
                    'cate' => 'sub',
                ]);
                $businesstype_id = $custom_busines->id;
            } else {
                $businesstype_id = $businesstype;
            }

            $user = User::create([
                'user_name' => $user_name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'businessurl' => $businessurl,
                'cluburl' => $cluburl,
                'clubtype' => $clubtype_id,
                'businesstype' => $businesstype_id,
                'verifytoken' => 'testuniconnact',
                'university_name' => $university_name,
                'cloud_flare_url' => $cloud_flare_urls,
                'image' => $images, 
                'fcm_token' => $fcm_token,
            ]);

            $userdata = User::where('email', $email)->first();
            $extraData = [
                'notification_type' => 'new user',
                'user_name' =>  $userdata->user_name,
                'email' =>$userdata->email,
                'role' => $userdata->role,
                'businessurl' => $userdata->businessurl ?? '',
                'cluburl' => $userdata->cluburl ?? '',
                'clubtype' => $userdata->clubtype ?? '',
                'businesstype' => $userdata->businesstype ?? '',
                'university_name' => $userdata->university_name ?? '',
                'cloud_flare_url' => $userdata->cloud_flare_url ?? '',
                'image' => $userdata->image ?? '', 
                
            ];

            // Notify users in the same university if the role is not 'personal'
            if (($user->role !== 'personal') && (!empty($clubtype_id) || !empty($businesstype_id))) {
                $type = !empty($clubtype_id) ? "club" : "business";
                $notify_type = 'new_user';
                $message = 'A new ' . $type . ', "' . $user_name . '", has been registered at ' . $university_name . '. Check it out!';

                $deviceTokens = User::whereNotNull('fcm_token')
                    ->where('university_name', $university_name)
                    ->where('id', '!=', $user->id)
                    ->pluck('fcm_token')
                    ->toArray();

                foreach ($deviceTokens as $token) {
                    Notification::create([
                        'sender_id' => $user->id,
                        'message' => $message,
                        'type' => $type,
                        'notify_type' => $notify_type,
                    ]);

                    $response = sendFirebaseMessageWithCurl($token, "New $type at $university_name", $message,$extraData);
                    \Log::info('FCM response for token: ' . $token, $response);
                }
            }


            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully.',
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
    public function indexgetnoty(Request $request)
    {
        try {
            $encryptedValue = $request['encryptedvalue'];
            $decryptdata = Helper::decryptData($encryptedValue);

            $user_name = $decryptdata['user_name'] ?? null;
            $email = $decryptdata['email'] ?? null;
            $password = $decryptdata['password'] ?? null;
            $role = $decryptdata['role'] ?? null;
            $businessurl = $decryptdata['businessurl'] ?? null;
            $cluburl = $decryptdata['cluburl'] ?? null;
            $clubtype = $decryptdata['clubtype'] ?? null;
            $businesstype = $decryptdata['businesstype'] ?? null;
            $customclubtype = $decryptdata['customclubtype'] ?? null;
            $custombusinesstype = $decryptdata['custombusinesstype'] ?? null;
            $university_name = $decryptdata['university_name'] ?? null;
            $images = $decryptdata['image'] ?? [];
            $cloud_flare_urls = $decryptdata['cloud_flare_url'] ?? [];
            $fcm_token = $decryptdata['fcm_token'] ?? null;

            $validator = Validator::make($decryptdata, [
                'user_name' => 'required|string|max:255|unique:users,user_name',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:4',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => $validator->errors(),
                ], 200);
            }

            if ($customclubtype) {
                $custom_club = Clubbusines::create([
                    'type' => "club",
                    'name' => $customclubtype,
                    'cate' => 'sub',
                ]);
                $clubtype_id = $custom_club->id;
            } else {
                $clubtype_id = $clubtype;
            }

            if ($custombusinesstype) {
                $custom_busines = Clubbusines::create([
                    "type" => "business",
                    "name" => $custombusinesstype,
                    'cate' => 'sub',
                ]);
                $businesstype_id = $custom_busines->id;
            } else {
                $businesstype_id = $businesstype;
            }

            $user = User::create([
                'user_name' => $user_name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'businessurl' => $businessurl,
                'cluburl' => $cluburl,
                'clubtype' => $clubtype_id,
                'businesstype' => $businesstype_id,
                'verifytoken' => 'testuniconnact',
                'university_name' => $university_name,
                'cloud_flare_url' => $cloud_flare_urls,
                'image' => $images,
                'fcm_token' => $fcm_token,
            ]);

            // Notify users in the same university
            if (!empty($clubtype_id) || !empty($businesstype_id)) {
                $type = !empty($clubtype_id) ? "club" : "business";
                $notify_type = 'new_user';
                $message = 'A new ' . $type . ', "' . $user_name . '", has been registered at ' . $university_name . '. Check it out!';

                $deviceTokens = User::whereNotNull('fcm_token')
                    ->where('university_name', $university_name)
                    ->where('id', '!=', $user->id)
                    ->pluck('fcm_token')
                    ->toArray();

                foreach ($deviceTokens as $token) {
                    Notification::create([
                        'sender_id' => $user->id,
                        'message' => $message,
                        'type' => $type,
                        'notify_type' => $notify_type,
                    ]);

                    $response = sendFirebaseMessageWithCurl($token, "New $type at $university_name", $message);
                    \Log::info('FCM response for token: ' . $token, $response);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully.',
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


    public function index123(Request $request)
    {
        // return $request;
        try {
            $encryptedValue = $request['encryptedvalue'];
            $decryptdata = Helper::decryptData($encryptedValue);
            // return $decryptdata;
            // Extract necessary data
            $user_name = $decryptdata['user_name'] ?? null;
            $email = $decryptdata['email'] ?? null;
            $password = $decryptdata['password'] ?? null;
            $role = $decryptdata['role'] ?? null;
            $businessurl = $decryptdata['businessurl'] ?? null;
            $cluburl = $decryptdata['cluburl'] ?? null;
            $clubtype = $decryptdata['clubtype'] ?? null;
            $businesstype = $decryptdata['businesstype'] ?? null;
            $customclubtype = $decryptdata['customclubtype'] ?? null;
            $custombusinesstype = $decryptdata['custombusinesstype'] ?? null;
            $university_name = $decryptdata['university_name'] ?? null;
            $images = $decryptdata['image'] ?? [];
            $cloud_flare_urls = $decryptdata['cloud_flare_url'] ?? [];

            // Validation
            $validator = Validator::make($decryptdata, [
                'user_name' => 'required|string|max:255|unique:users,user_name',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:4',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => $validator->errors(),
                ], 200);
            }

            // Handle custom club/business type
            $clubtype_id = $customclubtype ? Clubbusines::firstOrCreate([
                'type' => "club",
                'name' => $customclubtype,
                'cate' => 'sub',
            ])->id : $clubtype;

            $businesstype_id = $custombusinesstype ? Clubbusines::firstOrCreate([
                "type" => "business",
                "name" => $custombusinesstype,
                'cate' => 'sub',
            ])->id : $businesstype;

            // Create user
            $user = User::create([
                'user_name' => $user_name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'businessurl' => $businessurl,
                'cluburl' => $cluburl,
                'clubtype' => $clubtype_id,
                'businesstype' => $businesstype_id,
                'verifytoken' => 'testuniconnact',
                'university_name' => $university_name,
                'cloud_flare_url' => json_encode($cloud_flare_urls), // Convert array to JSON
                'image' => json_encode($images) // Convert array to JSON
            ]);

            // Send notifications only if clubtype or businesstype exists
            if (!empty($clubtype_id) || !empty($businesstype_id)) {
                $existingStudents = User::where('university_name', $university_name)
                    ->where('id', '!=', $user->id)
                    ->get();

                foreach ($existingStudents as $student) {
                    $type = !empty($clubtype_id) ? "club" : "business";
                    $message = "A new $type, \"$user_name\", has been registered at $university_name. Check it out!";

                    Notification::create([
                        'sender_id' => $user->id,
                        'message' => $message,
                        'type' => $type,
                    ]);

                    Helper::sendPushNotification($student->fcm_token, "New $type at $university_name", $message);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully.',
                'data' => $user
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }

    // mCLoVnoAe4H3OApYe0KRp0zEwyoH9Y7fBy04RjUfVDa4f2nCC3jbQ4QQ9QbMlR17


    public function signin(Request $request)
    {


        $encryptedValue = $request['encryptedvalue'];
        $decryptdata = Helper::decryptData($encryptedValue);

        // return $decryptdata;


        // Extract email and password
        $email = $decryptdata['email'];
        $password = $decryptdata['password'];
        $fcm_token = $decryptdata['fcm_token'];
        // Validator to ensure required fields are provided and valid
        $validator = Validator::make($decryptdata, [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => $validator->errors(),
            ], 200); // HTTP status code 422: Unprocessable Entity
        }




        // karel@creatingwinners.com
        try {

            $user = User::whereRaw('LOWER(email) = ?', [strtolower($email)])->with('roles')->first();


            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User Not Found',
                ], 200);
            }
            $user->fcm_token = $fcm_token;
            $user->save();

            // Check if the user exists and the password is correct
            if ($user->status == '1') {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Your Are Unactive From Admin',
                    'data' => $user
                ], 200);
            }
            if ($user && Hash::check($password, $user->password)) {
                // If the user was marked as deleted, reset it upon login
                if ($user->is_deleted == 1) {
                    $user->is_deleted = 0;
                    $user->save();
                }

                return response()->json([
                    'status' => 'success',
                    'message' => 'User Login successfully.',
                    'data' => $user
                ], 200);
            }


            return response()->json([
                'status' => 'false',
                'message' => 'Invalid Details',

            ], 200);


        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error : ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }

    }



    public function emailverfiy(Request $request)
    {
        try {
            $encryptedValue = $request['encryptedvalue'];
            $decryptdata = Helper::decryptData($encryptedValue);

            $email = $decryptdata['email'];

            $user = User::where('email', $email)->first();



            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User Not Found',
                ], status: 200);
            }

            $otp = rand(100000, 999999);

            $user->otp = $otp;
            $user->save();



            Mail::to($email)->send(new OtpMail($otp));

            $data = [
                'status' => 'success',
                'otp' => $otp,
                'message' => 'OTP sent successfully!'
            ];

            return response()->json($data, 200);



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



    public function verfiyotp(Request $request)
    {


        try {
            $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);

            $email = $request['email'];
            $otp = $request['otp'];

            $user = User::where('email', $email)->first();



            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User Not Found',
                ], status: 200);
            }

            if ($user->otp == $otp) {
                $data = [
                    'status' => 'success',
                    'message' => 'OTP Verify successfully!'
                ];

            } else {
                $data = [
                    'status' => 'false',
                    'message' => 'Invalid Otp'
                ];
            }




            return response()->json($data, 200);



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


    public function updatepassword(Request $request)
    {



        try {

            $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);

            $email = $request['email'];
            $password = $request['password'];

            $user = User::where('email', $email)->first();



            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User Not Found',
                ], status: 200);
            }




            $user->password = Hash::make($password);
            $user->save();

            return response()->json([
                'status' => 'success',
                'message' => 'password update',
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


    public function logout(Request $request)
    {
        try {
            $encryptedValue = $request['encryptedvalue'];
            $requestdata = Helper::decryptData($encryptedValue);

            $email = $requestdata['email'] ?? null;

            if (!$email) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Email is required',
                ], 400);
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found',
                ], 404);
            }

            $user->fcm_token = null;
            $user->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Logout successfully',
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Logout Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'Something went wrong during logout.',
            ], 500);
        }
    }

    // app/Http/Controllers/UserController.php
    public function deleteAccountold(Request $request)
    {
        try {
            $encryptedValue = $request['encryptedvalue'];
            $decryptdata = Helper::decryptData($encryptedValue);
            // return $decryptdata;
            $user_id = $decryptdata['userid'] ?? null;

            if (!$user_id) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User ID not found in request.',
                ], 400);
            }

            $user = User::where('id', $user_id)->where('is_deleted', 0)->first();

            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found or already deleted.',
                ], 404);
            }

            // Soft-delete by setting is_deleted = 1
            $user->is_deleted = 1;
            $user->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Account deleted successfully.',
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Delete Account Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }
    }



public function deleteAccount(Request $request)
{
    try {
        $encryptedValue = $request['encryptedvalue'];
        $decryptdata = Helper::decryptData($encryptedValue);
        \Log::info('Decrypted data:', $decryptdata);

        $user_id = $decryptdata['userid'] ?? null;

        if (!$user_id) {
            return response()->json([
                'status' => 'false',
                'message' => 'User ID not found in request.',
            ], 400);
        }

        $user = User::find($user_id);

        if (!$user) {
            return response()->json([
                'status' => 'false',
                'message' => 'User not found.',
            ], 404);
        }

        // Delete messages where the user is sender or receiver
        DB::table('messages')
            ->where('sender_id', $user_id)
            ->orWhere('receiver_id', $user_id)
            ->delete();

        // Delete notifications where the user is the sender
        DB::table('notifications')
            ->where('sender_id', $user_id)
            ->delete();

        // Delete saved posts
        DB::table('saved_posts')
            ->where('user_id', $user_id)
            ->delete();

        // Delete hidden posts (if user has hidden any)
        DB::table('hidepost')
            ->where('user_id', $user_id)
            ->delete();

        // Delete hide_account entries (if user has hidden others or is hidden)
        DB::table('hideaccount')
            ->where('user_id', $user_id)
            ->delete();

        // Delete user (hard delete)
        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Account and all related data deleted successfully.',
        ], 200);

   } catch (\Exception $e) {
    \Log::error('Delete Account Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

    return response()->json([
        'status' => 'false',
        'message' => 'Error: ' . $e->getMessage(),
    ], 500);
}

}



}