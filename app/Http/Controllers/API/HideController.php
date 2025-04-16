<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Post;
use App\Models\SavedPost;
use App\Models\Postimages;
use App\Models\Notification;
use App\Models\Hidepost;
use App\Models\Hideaccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
// use App\Facades\Helper;
class HideController extends Controller
{





    public function hidepost(Request $request)
    {


        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_id = $request['post_id'] ?? null;
        $repot = $request['report'] ?? null;

        try {


            // Find the user by userid 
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
            // If the token is valid, fetch the roles

            if ($repot) {
                $hideposts = HidePost::create([
                    'post_id' => $post_id,
                    'user_id' => $userid,
                    'repot' => 1,
                ]);
            } else {

                $hideposts = HidePost::create([
                    'post_id' => $post_id,
                    'user_id' => $userid,
                ]);
            }
            if ($hideposts) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Post Hide successfully.',

                ], 200);
            }
            return response()->json([
                'status' => 'success',
                'message' => 'Not have any Post',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching post: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }




    public function hideaccount(Request $request)
    {


        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $account_id = $request['account_id'] ?? null;

        try {


            // Find the user by userid 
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
            // If the token is valid, fetch the roles


            $hideaccount = Hideaccount::create([
                'account_id' => $account_id,
                'user_id' => $userid,
            ]);

            if ($hideaccount) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Account Hide successfully.',

                ], 200);
            }


        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching post: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }


    public function showhideaccount(Request $request)
    {
        try {
            // Decrypt the request data
            $encryptedValue = $request->input('encryptedvalue');
            $decryptedData = Helper::decryptData($encryptedValue);
    
            // Extract necessary data
            $userid = $decryptedData['userid'] ?? null;
            $verifytoken = $decryptedData['verifytoken'] ?? null;
            $page_request = $decryptedData['page_request'] ?? null;
            $per_page = 10; // Number of records per page
    
            // Validate required fields
            if (!$userid || !$verifytoken) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid request parameters.'
                ], 400);
            }
    
            // Find user
            $user = User::find($userid);
    
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found.'
                ], 404);
            }
    
            // Validate token
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid token.'
                ], 401);
            }
    
            // Fetch hidden accounts
            $query = Hideaccount::with('user')->where('user_id', $userid);
    
            $hideac = $page_request ? 
                $query->skip(($page_request - 1) * $per_page)->take($per_page)->get() : 
                $query->get();
    
            // Check if results exist
            if ($hideac->isNotEmpty()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Hide Account fetched successfully.',
                    'data' => $hideac,
                ], 200);
            }
    
            return response()->json([
                'status' => false,
                'message' => 'No hidden accounts found.',
            ], 200);
    
        } catch (\Throwable $e) {
            Log::error('Error fetching hidden accounts: ' . $e->getMessage());
    
            return response()->json([
                'status' => false,
                'message' => 'An error occurred. Please try again later.'
            ], 500);
        }
    }
    
    public function showhideaccount1(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
   
        $page_request = $request['page_request'] ?? null;
        $per_page = 10; // Number of records per page
        try {


            // Find the user by userid 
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
            // If the token is valid, fetch the roles

            $showhideaccount = Hideaccount::with('user')
            ->where('user_id', $userid);

            if ($page_request === null) {
                $hideac = $showhideaccount->get();
            } else {
                $hideac = $showhideaccount->skip(($page_request - 1) * $per_page)
                    ->take($per_page)
                    ->get();
            }
        
        if ($showhideaccount->isNotEmpty()) {
            return response()->json([
                'status' => true,
                'message' => 'Hide Account fetched successfully.',
                'data' => $hideac,
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'No hidden accounts found.',
        
            ], 200);
        }
        


        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching post: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }



    
    public function undo(Request $request)
    {


        $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $account_id = $request['account_id'] ?? null;
        $post_id = $request['post_id'] ?? null;
        $undo_type = $request['undo_type'] ?? null;

        try {


            // Find the user by userid 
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
            // If the token is valid, fetch the roles

if($undo_type == 'account'){
    $undo = Hideaccount::where('user_id', $userid)->where('account_id', $account_id)->delete();
}else{
    $undo = Hidepost::where('user_id', $userid)->where('post_id', $post_id)->delete();
}
           
        

            return response()->json([
                'status' => true,
                'message' => 'redo Sucessfully',
              
            ]);
           


        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching post: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
}