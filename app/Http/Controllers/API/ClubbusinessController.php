<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Clubbusines;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
class ClubbusinessController extends Controller
{



    public function clubbusinesstype(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        $type = $request['type'] ?? null;
        $all = $request['all'] ?? null;

        try {


            // Find the user by userid

            // If the token is valid, fetch the roles


            // If 'post_type' exists, filter posts by this type

            if($all == 1){
                $categories = [
                    'main' => Clubbusines::where('type', $type)->get()
                ];
            }else{
                $categories = [
                    'main' => Clubbusines::where('type', $type)
                            ->whereHas('posts')
                            ->get()
                ];
            }


            return response()->json([
                'status' => 'success',
                'message' => 'type Find successfully.',
                'data' => $categories,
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


    public function searchpostontype(Request $request)
{
    $encryptedValue = $request['encryptedvalue'] ?? null;

    if (!$encryptedValue) {
        return response()->json(['error' => 'Missing encrypted data'], 400);
    }

    // Decrypt data safely
    $requestData = Helper::decryptData($encryptedValue);

    if (!$requestData || !is_array($requestData)) {
        return response()->json(['error' => 'Invalid encrypted data'], 400);
    }

    // Extract necessary data
    $userid = $requestData['userid'] ?? null;
    $verifytoken = $requestData['verifytoken'] ?? null;
    $typename = $requestData['typename'] ?? '';
    $post_type = $requestData['post_type'] ?? null;
    $page_request = $requestData['page_request'] ?? null; // Can be null
    $per_page = 10; // Number of records per page

    try {
        // Find the user
        $user = User::find($userid);
        if (!$user) {
            return response()->json(['status' => 'false', 'message' => 'User not found.'], 200);
        }

        // Check token validity (Ensure you're checking the correct column)
        if ($user->verifytoken !== $verifytoken) {
            return response()->json(['status' => 'false', 'message' => 'Invalid token.'], 200);
        }

        // Ensure filtering by university_name
        $universityName = $user->university_name;

        // Fetch users based on the name filter and university_name
        $users = User::where('user_name', 'like', $typename . '%')
            ->where('university_name', $universityName) // Filter by user's university name
            ->pluck('id')->toArray();

        // Fetch club/business types based on post type
        $types = Clubbusines::where('type', $post_type)
            ->where('name', 'like', $typename . '%')
            ->pluck('id')->toArray();

        // Fetch user IDs based on clubtype or businesstype and university_name
        $userIds = User::whereIn('clubtype', $types)
            ->where('university_name', $universityName) // Ensure university_name filter
            ->orWhereIn('businesstype', $types)
            ->where('university_name', $universityName) // Ensure university_name filter
            ->pluck('id')->toArray();

        // Merge user IDs and remove duplicates
        $allUserIds = array_unique(array_merge($users, $userIds));

        // If no users found, return early
        if (empty($allUserIds)) {
            return response()->json([
                'status' => 'success',
                'message' => 'No posts found.',
                'data' => []
            ], 200);
        }

        // Fetch posts created by those users, filtering by university_name
        $postsQuery = Post::with([
        'postimages', 
        'user',
        'comments.sender',    // Load comments with sender
        'comments.receiver',  // Load comments with receiver
        'comments.replies'   // Load replies for each comment
    ])
        ->where('is_deleted', 0)
            ->whereIn('user_id', $allUserIds)
            ->whereHas('user', function ($query) use ($universityName) {
                $query->where('university_name', $universityName); // Ensure university_name filter
            })
            ->orderBy('created_at', 'desc');

        // Check if page_request is null -> Fetch all data
        if ($page_request === null) {
            $posts = $postsQuery->get();
        } else {
            $posts = $postsQuery->paginate($per_page, ['*'], 'page', $page_request);
        }

        Log::info('Posts data: ', ['posts' => $posts]);

        if ($posts->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Posts found successfully.',
                'data' => $posts,
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'No posts available.',
            'data' => []
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error fetching post: ' . $e->getMessage());

        return response()->json([
            'status' => 'false',
            'message' => 'An error occurred. Please try again later.'
        ], 500);
    }
}

    public function searchpostontypenot(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'] ?? null;

        if (!$encryptedValue) {
            return response()->json(['error' => 'Missing encrypted data'], 400);
        }

        // Decrypt data safely
        $requestData = Helper::decryptData($encryptedValue);

        if (!$requestData || !is_array($requestData)) {
            return response()->json(['error' => 'Invalid encrypted data'], 400);
        }

        // Extract necessary data
        $userid = $requestData['userid'] ?? null;
        $verifytoken = $requestData['verifytoken'] ?? null;
        $typename = $requestData['typename'] ?? '';
        $post_type = $requestData['post_type'] ?? null;
        $page_request = $requestData['page_request'] ?? null; // Can be null
        $per_page = 10; // Number of records per page

        try {
            // Find the user
            $user = User::find($userid);
            if (!$user) {
                return response()->json(['status' => 'false', 'message' => 'User not found.'], 200);
            }

            // Check token validity (Ensure you're checking the correct column)
            if ($user->verifytoken !== $verifytoken) {
                return response()->json(['status' => 'false', 'message' => 'Invalid token.'], 200);
            }

            // Fetch users based on the name filter
            $users = User::where('user_name', 'like', $typename . '%')->where('university_name', $user->university_name)->pluck('id')->toArray();

            // Fetch club/business types based on post type
            $types = Clubbusines::where('type', $post_type)
                ->where('name', 'like', $typename . '%')
                ->pluck('id')->toArray();

            // Fetch user IDs based on clubtype or businesstype
            $userIds = User::whereIn('clubtype', $types)
                ->where('university_name', $user->university_name)
                ->orWhereIn('businesstype', $types)
                ->pluck('id')->toArray();

            // Merge user IDs and remove duplicates
            $allUserIds = array_unique(array_merge($users, $userIds));

            // If no users found, return early
            if (empty($allUserIds)) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'No posts found.',
                    'data' => []
                ], 200);
            }

            // Fetch posts created by those users
            $postsQuery = Post::with(['postimages', 'user'])
            ->where('is_deleted', 0)
                ->whereIn('user_id', $allUserIds)
                ->orderBy('created_at', 'desc');

            // Check if page_request is null -> Fetch all data
            if ($page_request === null) {
                $posts = $postsQuery->get();
            } else {
                $posts = $postsQuery->paginate($per_page, ['*'], 'page', $page_request);
            }

            Log::info('Posts data: ', ['posts' => $posts]);

            if ($posts->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Posts found successfully.',
                    'data' => $posts,
                ], 200);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'No posts available.',
                'data' => []
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching post: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 500);
        }
    }



    public function searchpostontypeold(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'] ?? null;

        if (!$encryptedValue) {
            return response()->json(['error' => 'Missing encrypted data'], 400);
        }

        // Decrypt data safely
        $requestdata = Helper::decryptData($encryptedValue);

        if (!$requestdata || !is_array($requestdata)) {
            return response()->json(['error' => 'Invalid encrypted data'], 400);
        }

        // Extract necessary data from decrypted data
        $userid = $requestdata['userid'] ?? null;
        $verifytoken = $requestdata['verifytoken'] ?? null;
        $typename = $requestdata['typename'] ?? '';
        $post_type = $requestdata['post_type'] ?? null;


        // Log::info('Requested data: ' . json_encode($request));
        // [2025-03-20 12:48:55] local.INFO: Requested data: {"userid":"93","verifytoken":"testuniconnact","posttype":"business","typename":"Rr"}  


        // return $requestdata;
        try {


            // Find the user by userid
            $user = User::find($userid);
            // return $user;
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

            //         $users = User::where('user_name', 'like', $typename . '%')->get();



            //         // If the token is valid, fetch the roles
            //         $types = Clubbusines::where('type', $post_type)
            //         ->where('name', 'like', $typename . '%')
            //         ->pluck('id')->toArray();

            //         $users = User::whereIn('clubtype', $types)
            //             ->orWhereIn('businesstype', $types)
            //             ->pluck('id')->toArray();  // Get only the user IDs



            //         // Fetch posts created by those users
            //         $posts = Post::with(['postimages', 'user'])
            // ->whereIn('user_id', $users->pluck('id')) // Extract user IDs from the collection
            // ->orderBy('created_at', 'desc')
            // ->get();
// Fetch users based on the name filter

            $users = User::where('user_name', 'like', $typename . '%')->pluck('id')->toArray();

            // Fetch club/business types based on the post type
            $types = Clubbusines::where('type', $post_type)
                ->where('name', 'like', $typename . '%')
                ->pluck('id')->toArray();

            // Fetch user IDs based on clubtype or businesstype
            $userIds = User::whereIn('clubtype', $types)
                ->orWhereIn('businesstype', $types)
                ->pluck('id')->toArray();

            // Merge user IDs from both queries
            $allUserIds = array_merge($users, $userIds);

            // Fetch posts created by those users
            $posts = Post::with(['postimages', 'user'])
            ->where('is_deleted', 0)
                ->whereIn('user_id', $allUserIds) // Use merged user IDs
                ->orderBy('created_at', 'desc')
                ->get();

            Log::info('posts data: ' . json_encode($posts));

            // Check if posts exist
            if ($posts->isNotEmpty()) {
                Log::info('No posts data found for user');

                return response()->json([
                    'status' => 'success',
                    'message' => 'Type found successfully.',
                    'data' => $posts,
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




    public function searchpostontypetest(Request $request)
    {

        $typename = $request['typename'] ?? ''; // Use an empty string instead of null
        $users = User::where('user_name', 'like', $typename . '%')->get();

        // return $users;
// Fetch posts created by those users
        $posts = Post::with(['postimages', 'user'])
        ->where('is_deleted', 0)
            ->whereIn('user_id', $users->pluck('id')) // Extract user IDs from the collection
            ->orderBy('created_at', 'desc')
            ->get();


        // Check if posts exist
        if ($posts->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Type found successfully.',
                'data' => $posts,
            ], 200);
        }


        return response()->json([
            'status' => 'success',
            'message' => 'Not have any Post',
        ], 200);



        // Return a generic error response

    }
}
