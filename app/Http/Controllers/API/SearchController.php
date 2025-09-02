<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Post;
use App\Models\Postimages;
use App\Models\Hideaccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
class SearchController extends Controller
{
    public function searchuser(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);
        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $username = $request['username'] ?? null;


        $validator = Validator::make($request,  [
            'username' => 'required|string',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => $validator->errors(),
            ], 200);
        }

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
            $hiddenaccount = Hideaccount::where('user_id', $userid)->pluck('account_id'); // Get list of hidden post IDs

            $users = User::where('user_name', 'like', $username . '%')->whereNotIn('id', $hiddenaccount)->get();

            if ($users->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'User Find successfully.',
                    'data' => $users,
                ], 200);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Not have any user',
            ], 200);
        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching user: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }



    public function filterpost(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $user_id = $request['user_id'] ?? null;


        $validator = Validator::make($request,  [
            'user_id' => 'required|string',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => $validator->errors(),
            ], 200);
        }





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


            $Posts = Post::with('postimages')->where('is_deleted', 0)->where('user_id', $user_id)->get();

            if ($Posts->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Post Find successfully.',
                    'data' => $Posts,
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



    public function getUserPostsByRole(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];
        $requestData = Helper::decryptData($encryptedValue);
    //  return $requestData;
        // Extract necessary data
        $userid = $requestData['userid'] ?? null;
        $verifytoken = $requestData['verifytoken'] ?? null;
        $role = $requestData['role'] ?? null;
        $page_request = $requestData['page_request'] ?? null;
        $per_page = 10; // Number of records per page

        $validator = Validator::make($requestData, [
            'userid' => 'required|string',
            'verifytoken' => 'required|string',
            'role' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => $validator->errors(),
            ], 200);
        }
    
        try {
            $user = User::where('id', $userid)
            ->where('verifytoken', $verifytoken)
            ->first(); // Fetch user record
        
        if (!$user) {
            return response()->json([
                'status' => 'false',
                'message' => 'Invalid user credentials.',
            ], 200);
        }
        
        // Fetch all users with the same university_name
        $users = User::where('role', $role)
            ->where('university_name', $user->university_name) // Use $user->university_name
            ->get();
        
      
        
    
            if ($users->isEmpty()) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'No users found with the given role.',
                ], 200);
            }
    
            // Get user IDs for fetching posts
            $userIds = $users->pluck('id');
    
            // Fetch all posts for users with the given role
            $posts = Post::with([
        'postimages', 
        'user',
        'comments.sender',    // Load comments with sender
        'comments.receiver',  // Load comments with receiver
        'comments.replies'   // Load replies for each comment
    ])->where('is_deleted', 0)->whereIn('user_id', $userIds)->orderBy('created_at', 'desc');
            if ($page_request === null) {
                $post = $posts->get();
            } else {
                $post = $posts->skip(($page_request - 1) * $per_page)
                    ->take($per_page)
                    ->get();
            }
    
            return response()->json([
                'status' => 'success',
                'message' => 'Data retrieved successfully.',
                'posts' => $post   // Return all post data
            ], 200);
    
        } catch (Exception $e) {
            Log::error('Error fetching users and posts: ' . $e->getMessage());
    
            return response()->json([
                'status' => 'success',
                'message' => 'Data retrieved successfully.',
                'posts' => $post   // Return all post data with images and user info
            ], 200);
        }
    }
    public function getUserPostsByRoleold(Request $request)
    {
        // Extract necessary data
        // $userid = $request['userid'] ?? null;
        // $verifytoken = $request['verifytoken'] ?? null;
        $role = $request['role'] ?? null;
        $page_request = $request['page_request'] ?? null;
        $per_page = 10; // Number of records per page
// return $request;
        // Fetch all users with the specified role
        $users = User::where('role', $role)->get(); // Get all user data
    
        if ($users->isEmpty()) {
            return response()->json([
                'status' => 'false',
                'message' => 'No users found with the given role.',
            ], 200);
        }
    
        // Get user IDs for fetching posts
        $userIds = $users->pluck('id');
    
        // Fetch all posts for users with the given role, including related images and user info
        $posts = Post::with(['postimages', 'user'])->where('is_deleted', 0)->whereIn('user_id', $userIds)->orderBy('created_at', 'desc');
        if ($page_request === null) {
            $post = $posts->get();
        } else {
            $post = $posts->skip(($page_request - 1) * $per_page)
                ->take($per_page)
                ->get();
        }
    
        return response()->json([
            'status' => 'success',
            'message' => 'Data retrieved successfully.',
            'posts' => $post   // Return all post data with images and user info
        ], 200);
    }
    


}


