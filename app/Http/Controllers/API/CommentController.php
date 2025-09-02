<?php


namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Services\FcmService;
use App\Events\CommentPosted;
use Illuminate\Support\Facades\log;
use App\Models\Comment;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Validator;
class CommentController extends Controller
{


    public function store(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $sender_id = $request['sender_id'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_id = $request['post_id'] ?? null;
        $receiver_id = $request['receiver_id'] ?? null;
        $parent_comment_id = $request['parent_comment_id'] ?? null;
        $comment = $request['comment'] ?? null;

        $user = User::find($sender_id);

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
                'message' => 'Invalid Token.'
            ], 200);
        }

        $validator = Validator::make($request, [
            'post_id' => 'required|exists:post,id',
            'sender_id' => 'required',
            'comment' => 'required|string',
        ]);
        $imageName = null;
        if (!empty($images)) {
            // Decode the base64 image data
            $imageData = base64_decode($images);

            // Generate a unique image name
            $imageName = 'image_' . time() . '.jpg'; // Use time() for uniqueness

            // Define the path to save the image
            $imagePath = public_path('media/comment_image/');

            // Make sure the directory exists
            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }

            // Save the image to the server
            file_put_contents($imagePath . $imageName, $imageData);
        }

        $comment = Comment::create([
            'sender_id' => $sender_id,
            'post_id' => $post_id,
            'comment' => $comment,
            'receiver_id' => $receiver_id,
            'parent_comment_id' => $parent_comment_id,
            'image' => $imageName,
        ]);
        $posts = Post::with('user')->find($post_id);
        $sender = User::find($sender_id);
        $postuserdata = User::find($posts->user_id);


        //   Send event to only the receiver
        //   event(new CommentPosted($comment));
        $notify_type = 'comment';
        $comment_id = $comment->id;
        $Notifications = Notification::create([
            'sender_id' => $sender_id,
            'post_id' => $post_id,
            'comment_id' => $comment_id,
            // 'message' => $sender->user_name . 'Comment on ' . $posts->user->user_name . ' ' . $posts->post_type . ' Post',
            'message' => $sender->user_name . ' commented on ' . $posts->user->user_name . "'s " . $posts->post_type . ' post.',
            'type' => $posts->post_type,
            'notify_type' => $notify_type,
        ]);

        // Get the FCM tokens of the post owner and the receiver
        $deviceTokens = User::whereNotNull('fcm_token')
            ->where('university_name', $user->university_name)
            ->where('id', '!=', $sender_id)
            ->pluck('fcm_token')
            ->toArray();

        $extraData = [
            'notification_type' => 'comment',

            // Comment Data
            'comment_id' => (string) $comment->id,
            'comment_post_id' => (string) $comment->post_id,
            'comment_sender_id' => (string) $comment->sender_id,
            'comment_text' => $comment->comment ?? '',
            'comment_receiver_id' => (string) ($comment->receiver_id ?? ''),
            'comment_parent_id' => (string) ($comment->parent_comment_id ?? ''),
            'comment_image' => $comment->image ?? '',
            'comment_created_at' => $comment->created_at->toDateTimeString(),
            // User (Sender) Data
            'user_id' => (string) $sender->id,
            'user_name' => $sender->user_name ?? '',
            'user_profile_image' => $sender->image ?? '',
            'user_cloud_flare_url' => $sender->cloud_flare_url ?? '',
            
            'post_caption' => $posts->caption ?? '',

            'post_user_id' => (string) $posts->user_id,
            'post_user_name' => $postuserdata->user_name ?? '',
            'post_user_role' => $postuserdata->role ?? '',
            'post_user_cloud_flare_url' => $postuserdata->cloud_flare_url ?? '',
          
        ];
      
        
    
        // Send push notifications
        $responses = [];
        if (!empty($deviceTokens)) {
            foreach ($deviceTokens as $token) {
                $response = sendFirebaseMessageWithCurl(
                    $token,
                    'New Comment ',
                    $Notifications->message,
                    $extraData
                );
                $responses[] = $response;
                \Log::info('FCM response for token: ' . $token, $response);
            }
        }


        return response()->json([
            'status' => 'true',
            'message' => 'Comment added',
            'comment' => $comment,
            'response' => $response,
        ], 200);
    }
    // add these for push noty

    //     $deviceTokens = User::whereNotNull('fcm_token')
//     ->where('university_name', $user->university_name)
//     ->where('id', '!=', $sender_id)
//     ->pluck('fcm_token')
//     ->toArray();

    // // Send push notifications
// $responses = [];
// if (!empty($deviceTokens)) {
//     foreach ($deviceTokens as $token) {
//         $response = sendFirebaseMessageWithCurl(
//             $token,
//             'New Comment',
//             $Notifications->message
//         );
//         $responses[] = $response;
//         \Log::info('FCM response for token: ' . $token, $response);
//     }
// }










    // public function sendNotification($deviceToken, $title, $body)
    // {
    //     Log::error("title title: " . $title);
    //     $url = 'https://fcm.googleapis.com/fcm/send';
    //     $serverKey = '406878321a61a7d3f055805e89a6d8b3c2a1acd3';

    //     $data = [
    //         "to" => 'cVn5LDcgRqK9syZ2tPZrw_:APA91bGopIVhUDiBQlXoHaI9a-dhRNDTL6HcKJJMRIaN3IjUlaVSI61Sh7smiPPNkgQ8sklagphxPV5CnZNfp4e0nwYrlxvcdP4qvZJy3nZE9a3M6vCnAs8',
    //         "notification" => [
    //             "title" => $title,
    //             "body" => $body,
    //             "sound" => "default"
    //         ],
    //         "priority" => "high"
    //     ];

    //     $headers = [
    //         'Authorization: key=' . $serverKey,
    //         'Content-Type: application/json'
    //     ];

    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_POST, true);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    //     $response = curl_exec($ch);

    //     if ($response === FALSE) {
    //         $error = curl_error($ch);
    //         curl_close($ch);
    //         Log::error("FCM Error: " . $error); // Log the error
    //         return ['success' => false, 'error' => $error];
    //     }

    //     curl_close($ch);

    //     // Log the full response for debugging
    //     Log::info("FCM Response: " . $response);  // Add this line to log the full response

    //     // Check if response is OK
    //     $decodedResponse = json_decode($response, true);
    //     if (isset($decodedResponse['failure']) && $decodedResponse['failure'] > 0) {
    //         Log::error("FCM Failure: " . $response); // Log the failure response
    //         return ['success' => false, 'error' => $response];
    //     }

    //     return ['success' => true, 'response' => $decodedResponse];

    // }
    public function getcomments123(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_id = $request['post_id'] ?? null;
        $page_request = $request['page_request'] ?? null;
        $per_page = 10; // Number of records per page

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
        // $comments = Comment::with('sender')->where('post_id', $post_id)->orderBy('created_at', 'asc')->get();

        $comments = Comment::with(['sender', 'receiver', 'replies.sender', 'replies.receiver'])
            ->where('post_id', $post_id)
            ->whereNull('parent_comment_id') // Get only main comments
            ->orderBy('created_at', 'asc');
        if ($page_request === null) {
            $getcomments = $comments->get();
        } else {
            $getcomments = $comments->skip(($page_request - 1) * $per_page)
                ->take($per_page)
                ->get();
        }

        if ($comments->isNotEmpty()) {
            return response()->json([
                'status' => 'comments get successfully',
                'message' => $getcomments
            ], 200);
        } else {
            return response()->json([
                'status' => 'false',
                'message' => 'No comments found'
            ], 200);
        }
    }
    public function getcomments13old(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];
        $requestdata = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $requestdata['userid'] ?? null;
        $verifytoken = $requestdata['verifytoken'] ?? null;
        $post_id = $requestdata['post_id'] ?? null;
        $page_request = $requestdata['page_request'] ?? null;
        $per_page = 10; // Number of records per page

        // Find user
        $user = User::where('id', $userid)->first();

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

        // Fetch comments with sender relationship
        $comments = Comment::with('sender')
            ->where('post_id', $post_id)
            ->orderBy('created_at', 'desc')
            ->paginate($per_page, ['*'], 'page', $page_request);

        if ($comments->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Comments retrieved successfully',
                'data' => $comments
            ], 200);
        } else {
            return response()->json([
                'status' => 'false',
                'message' => 'No comments found'
            ], 200);
        }
    }
    public function getcomments(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];
        $requestdata = Helper::decryptData($encryptedValue);
    
        $userid = $requestdata['userid'] ?? null;
        $verifytoken = $requestdata['verifytoken'] ?? null;
        $post_id = $requestdata['post_id'] ?? null;
        $page_request = $requestdata['page_request'] ?? 1;
        $per_page = 10;
    
        $user = User::find($userid);
        if (!$user) {
            return response()->json([
                'status' => 'false',
                'message' => 'User not found.'
            ], 200);
        }
    
        if ($user->verifytoken !== $verifytoken) {
            return response()->json([
                'status' => 'false',
                'message' => 'Invalid token.'
            ], 200);
        }
    
        $comments = Comment::with(['sender', 'replies'])
            ->where('post_id', $post_id)
            ->whereNull('parent_comment_id') // Only top-level comments
            ->orderBy('created_at', 'desc')
            ->paginate($per_page, ['*'], 'page', $page_request);
    
        if ($comments->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Comments retrieved successfully',
                'data' => $comments
            ], 200);
        } else {
            return response()->json([
                'status' => 'false',
                'message' => 'No comments found'
            ], 200);
        }
    }
    
}

