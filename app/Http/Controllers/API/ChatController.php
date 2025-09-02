<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageSent;
use App\Events\MessageRead;
use App\Events\MessageFetch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\log;
use App\Models\User;
use App\Models\Userschatgroup;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
class ChatController extends Controller
{
    public function sendmessage_old(Request $request)
    {

        // $encryptedValue = $request['encryptedvalue'];
        // $request = Helper::decryptData($encryptedValue);

        // return $request;
        // Extract necessary data from the decrypted data
        $sender_id = $request['sender_id'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $receiver_id = $request['receiver_id'] ?? null;
        $message = $request['message'] ?? null;
        $images = $request['images'] ?? [];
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
                'message' => 'Invalid token.'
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
            $imagePath = public_path('media/message_image/');

            // Make sure the directory exists
            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }
            $imagePaths = public_path('media/message_image/' . $imageName);
            // Save the image to the server
            file_put_contents($imagePath . $imageName, $imageData);
            $cloud_flare_url = CurlController::UploadCloudImage($imagePaths);
        }
        // Store message in the database
        $message = Message::create([
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $message,
            'image' => $imageName,
            'cloud_flare_url' => $cloud_flare_url,
            'is_read' => 0,
        ]);

        // Send event to only the receiver
        // event(new MessageSent($message));
        $receiverstudent = User::find($receiver_id);
        $notificationMessage = "You have a new message from " . $message->sender->user_name . "";

        if (!empty($student->fcm_token)) {
            Helper::sendPushNotification($receiverstudent->fcm_token, "New Message", $notificationMessage);
        }
        return response()->json([
            'status' => true,
            'message' => 'Message sent successfully.',
            'data' => $message
        ], 200);
    }



    public function sendmessage1(Request $request)
    {

       
         try {
            // Decrypt request
            $encryptedValue = $request['encryptedvalue'];
            $decryptedData = Helper::decryptData($encryptedValue);

            // // Ensure decryption worked
            if (!is_array($decryptedData)) {
                return response()->json(['status' => 'false', 'message' => 'Invalid decryption.'], 400);
            }

            Log::info('Decrypted Data:', $decryptedData);
          
            // Extract necessary data
            $sender_id = $decryptedData['sender_id'] ?? null;
            $verifytoken = $decryptedData['verifytoken'] ?? null;
            $receiver_id = $decryptedData['receiver_id'] ?? null;
            $messageText = $decryptedData['message'] ?? null;
            $cloud_flare_urls = $decryptedData['cloud_flare_url'] ?? [];
            $images = $decryptedData['images'] ?? [];

            // Find sender user
            $user = User::find($sender_id);
            if (!$user) {
                return response()->json(['status' => 'false', 'message' => 'User not found.'], 404);
            }

            // Validate verifytoken
            if ($user->verifytoken !== $verifytoken) {
                return response()->json(['status' => 'false', 'message' => 'Invalid token.'], 401);
            }

            // Save message to DB with image names from API
            // Save message to DB with image name and URL directly as strings
            $message = Message::create([
                'sender_id' => $sender_id,
                'receiver_id' => $receiver_id,
                'message' => $messageText,
                'cloud_flare_url' => $cloud_flare_urls, // Store URL directly
                'image' => $images, // Store image name directly
                'is_read' => 0,
            ]);


            Log::info('Message Saved:', ['message' => $message]);

            // Notify receiver
            $receiver = User::find($receiver_id);
            if ($receiver && !empty($receiver->fcm_token)) {
                $notificationMessage = "You have a new message from " . $user->user_name . ".";
                Helper::sendPushNotification($receiver->fcm_token, "New Message", $notificationMessage);
            }

            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully.',
                'data' => [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'receiver_id' => $message->receiver_id,
                    'message' => $message->message,
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at,
                    'updated_at' => $message->updated_at,
                    'image' => $message->images, // No need for json_decode
                    'cloud_flare_url' => $message->cloud_flare_urls // No need for json_decode
                ]
            ], 200);
            
        } catch (Exception $e) {
            Log::error('Error sending message: ' . $e->getMessage());
            return response()->json(['status' => 'false', 'message' => 'An error occurred. Please try again later.'], 500);
        }
    }



    public function sendmessage(Request $request)
    {
        try {
            // Decrypt request
            $encryptedValue = $request['encryptedvalue'];
            $decryptedData = Helper::decryptData($encryptedValue);
    
            // Ensure decryption worked
            if (!$decryptedData || !is_array($decryptedData)) {
                return response()->json(['status' => 'false', 'message' => 'Invalid request data.'], 400);
            }
            
            // Extract necessary data
            $sender_id = $decryptedData['sender_id'] ?? null;
            $verifytoken = $decryptedData['verifytoken'] ?? null;
            $receiver_id = $decryptedData['receiver_id'] ?? 0;
            $group_id = $decryptedData['group_id'] ?? null;
            $messageText = $decryptedData['message'] ?? null;
            $cloud_flare_urls = $decryptedData['cloud_flare_url'] ?? null;
            $images = $decryptedData['image'] ?? null;
            $note = $decryptedData['note'] ?? null;
            $add_money = $decryptedData['add_money'] ?? null;
    

            $isGroupMessage = !empty($decryptedData['group_id']);

            $receiver_id = $isGroupMessage ? null : $decryptedData['receiver_id'];
            $group_id    = $isGroupMessage ? $decryptedData['group_id'] : null;
            // Find sender user
            $user = User::find($sender_id);
            if (!$user) {
                return response()->json(['status' => 'false', 'message' => 'User not found.'], 404);
            }
    
            // Validate verifytoken
            if ($user->verifytoken !== $verifytoken) {
                return response()->json(['status' => 'false', 'message' => 'Invalid token.'], 401);
            }
    
            // Save message to DB
            $message = Message::create([
                'sender_id' => $sender_id,
                'receiver_id' => $receiver_id,
                'group_id' => $group_id,
                'message' => $messageText,
                'cloud_flare_url' => $cloud_flare_urls,
                'note' => $note,
                'add_money' => $add_money,
                'image' => $images,
                'is_read' => 0,
            ]);
           
            Log::info('Message Saved:', ['message' => $message]);
    

            $extraData = [
                'notification_type' => 'message',
                'user_id' => (string) $user->id,
                'user_name' => $user->user_name ?? '',
                'user_profile_image' => $user->image ?? '',
                'user_cloud_flare_url' => $user->cloud_flare_url ?? '',
                'receiver_id' => (string) $receiver_id,
                'group_id' => (string) $group_id,
                'sender_id' => (string) $sender_id
            ];
            


            // Notify receiver
            $receiver = User::find($receiver_id);
            if ($receiver && !empty($receiver->fcm_token)) {
                $notificationMessage = "You have a new message from " . $user->user_name . ".";
                $response = sendFirebaseMessageWithCurl(
                    $receiver->fcm_token,
                    "New Message",
                    $notificationMessage,
                    $extraData
                );
                Log::info('FCM response for token: ' . $receiver->fcm_token, $response);
            }
    
            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully.',
                'data' => [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'receiver_id' => $message->receiver_id,
                    'message' => $message->message,
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at,
                    'updated_at' => $message->updated_at,
                    'image' => $message->image,
                    'cloud_flare_url' => $message->cloud_flare_url,
                ]
            ], 200);
    
        } catch (Exception $e) {
            Log::error('Error sending message: ' . $e->getMessage());
            return response()->json(['status' => 'false', 'message' => 'An error occurred. Please try again later.'], 500);
        }
    }
    
    public function messagefetch(Request $request)
    {


        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $sender_id = $request['sender_id'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $receiver_id = $request['receiver_id'] ?? null;
        $group_id = $request['group_id'] ?? null;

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
                'message' => 'Invalid token.'
            ], 200);
        }

        $messages = Message::with(['sender', 'receiver'])->whereIn('sender_id', [$sender_id, $receiver_id])
            ->whereIn('receiver_id', [$sender_id, $receiver_id])
            ->orderBy('created_at', 'asc')
            ->get();

            if($group_id != ''){
                $messages = Message::where('group_id', $group_id)->orderBy('created_at', 'asc')->get();
            }
        // event(new MessageFetch($messages, $receiver_id));
        if ($messages->isNotEmpty()) {
            return response()->json([
                'status' => true,
                'message' => 'Message get successfully',
                'data' => $messages
            ], 200);
        } else {
            return response()->json([
                'status' => 'false',
                'message' => 'No messages found'
            ], 200);
        }
    }


    public function messageread(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);
        // Extract necessary data from the decrypted data
        $sender_id = $request['sender_id'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $receiver_id = $request['receiver_id'] ?? null;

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
                'message' => 'Invalid token.'
            ], 200);
        }

        $messages = Message::where('sender_id', $sender_id)
            ->where('receiver_id', $receiver_id)
            ->where('is_read', '0')
            ->get(); // Get all unread messages

        if ($messages->isNotEmpty()) {
            Message::where('sender_id', $sender_id)
                ->where('receiver_id', $receiver_id)
                ->where('is_read', '0')
                ->update(['is_read' => '1']); // Bulk update

            // foreach ($messages as $message) {
            //     event(new MessageRead($message)); // Fire event for each updated message
            // }

            return response()->json([
                'status' => true,
                'message' => 'Message marked as read'
            ], 200);
        }

        return response()->json(['success' => false, 'message' => 'Message not found'], 200);
    }








    public function chatlistold(Request $request)
    {
        // Decrypt request
        // $encryptedValue = $request['encryptedvalue'];
        // $requestData = Helper::decryptData($encryptedValue);
    
        // Extract necessary data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
    
        // Find user
        $user = User::find($userid);
        if (!$user) {
            return response()->json([
                'status' => 'false',
                'message' => 'User not found.'
            ], 200);
        }
    
        // Validate verifytoken
        if ($user->verifytoken !== $verifytoken) {
            return response()->json([
                'status' => 'false',
                'message' => 'Invalid token.'
            ], 200);
        }
    
        // Fetch all messages where the user is either sender or receiver
        $messages = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
    
        if ($messages->isEmpty()) {
            return response()->json([
                'status' => 'false',
                'message' => 'No messages found'
            ], 200);
        }
    
        // Process messages to get opposite user info
        $chatList = [];
        foreach ($messages as $message) {
            $oppositeUserId = ($message->sender_id == $user->id) ? $message->receiver_id : $message->sender_id;
            $oppositeUser = User::find($oppositeUserId);
    
            if ($oppositeUser) {
                $chatList[$oppositeUserId] = [$oppositeUser];
            }
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Chat list retrieved successfully.',
            'data' => $chatList
        ], 200);
    }


    public function chatlist(Request $request)
    {
        // Decrypt request
        $encryptedValue = $request['encryptedvalue'];
        $requestData = Helper::decryptData($encryptedValue);
    
        // Extract necessary data
        $userid = $requestData['userid'] ?? null;
        $verifytoken = $requestData['verifytoken'] ?? null;
    
        // Find user
        $user = User::find($userid);
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 200);
        }
    
        // Validate verifytoken
        if ($user->verifytoken !== $verifytoken) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid token.'
            ], 200);
        }
        //Fetch Groups ID from all groups in which this user ID is exist
        // $groups = Userschatgroup::whereRaw('FIND_IN_SET(?, users)', [$user->id])->get();
        $groupIds = Userschatgroup::whereRaw('FIND_IN_SET(?, users)', [$user->id])
              ->pluck('id')
              ->toArray();

        // Fetch last message per user (either sent or received)
        // $messages = Message::where('sender_id', $user->id)
        //     ->orWhere('receiver_id', $user->id)
        //     ->orWhereIn('group_id', $groupIds)
        //     ->orderBy('created_at', 'desc')
        //     ->get()
        //     ->groupBy(function ($message) use ($user) {
        //         return ($message->sender_id == $user->id) ? $message->receiver_id : $message->sender_id;
        //     });
    
        // if ($messages->isEmpty()) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'No messages found'
        //     ], 200);
        // }
        
        // // print_r($messages);
        // // Collect user IDs and fetch user details
        // $userIds = array_keys($messages->toArray());
        // $oppositeUsers = User::whereIn('id', $userIds)->get()->keyBy('id');
    
        // // Construct chat list response with full user details and last message
        // $chatList = [];
        // foreach ($messages as $oppositeUserId => $userMessages) {
        //     $lastMessage = $userMessages->first(); // Get the latest message
    
        //     if (isset($oppositeUsers[$oppositeUserId])) {
        //         $userData = $oppositeUsers[$oppositeUserId]->toArray();
        //         $userData['last_message_time'] = $lastMessage->created_at;
        //         $userData['last_message_sender'] = $lastMessage->sender_id; // Who sent the last message
    
        //         // Log message details
        //         Log::info('Processing Message:', [
        //             'message' => $lastMessage->message,
        //             'image' => $lastMessage->image
        //         ]);
    
        //         // Check if the last message is text or an image
        //         if (!empty($lastMessage->image)) {
        //             $userData['last_message'] = [
        //                 'type' => 'image',
        //                 'url' => url('uploads/chat/' . $lastMessage->image) // Ensure correct image path
        //             ];
        //         } else {
        //             $userData['last_message'] = [
        //                 'type' => 'text',
        //                 'content' => $lastMessage->message
        //             ];
        //         }
    
        //         $chatList[] = $userData;
        //     }
        // }


        //New Code from 28072025(sanjay)
        $messages = Message::where(function ($query) use ($user) {
            $query->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
        })
        ->orWhereIn('group_id', $groupIds)
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function ($message) use ($user) {
            // Group by group_id if it's a group message
            if ($message->group_id) {
                return 'group_' . $message->group_id;
            } else {
                return 'user_' . (
                    $message->sender_id == $user->id
                        ? $message->receiver_id
                        : $message->sender_id
                );
            }
        });

        // 3. Return if no messages found
        if ($messages->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No messages found'
        ], 200);
        }

        // 4. Separate user and group IDs from grouped keys
        $userIds = [];
        $groupIdsFromMessages = [];

        foreach ($messages->keys() as $key) {
        if (str_starts_with($key, 'user_')) {
            $userIds[] = str_replace('user_', '', $key);
        } elseif (str_starts_with($key, 'group_')) {
            $groupIdsFromMessages[] = str_replace('group_', '', $key);
        }
        }

        // 5. Fetch related users and group data
        $oppositeUsers = User::whereIn('id', $userIds)->get()->keyBy('id');
        $chatGroups = Userschatgroup::whereIn('id', $groupIdsFromMessages)->where('is_deleted', '0')->get()->keyBy('id');

        // 6. Build chat list
        $chatList = [];

        foreach ($messages as $key => $userMessages) {
        $lastMessage = $userMessages->first(); // Most recent due to ordering

        if (str_starts_with($key, 'user_')) {
            $oppositeUserId = str_replace('user_', '', $key);

            if (!isset($oppositeUsers[$oppositeUserId])) {
                continue;
            }

            $userData = $oppositeUsers[$oppositeUserId]->toArray();
            $userData['type'] = 'user';
            $userData['last_message_time'] = $lastMessage->created_at;
            $userData['last_message_sender'] = $lastMessage->sender_id;

        } elseif (str_starts_with($key, 'group_')) {
            $groupId = str_replace('group_', '', $key);

            if (!isset($chatGroups[$groupId])) {
                continue;
            }

            $group = $chatGroups[$groupId];
            $userData = [
                'id' => $group->id,
                'name' => $group->group_name ?? 'Group Chat',
                'type' => 'group',
                'last_message_time' => $lastMessage->created_at,
                'last_message_sender' => $lastMessage->sender_id,
            ];
        } else {
            continue; // skip unknown group types
        }

        // Attach last message content
        if (!empty($lastMessage->image)) {
            $userData['last_message'] = [
                'type' => 'image',
                'url' => url('uploads/chat/' . $lastMessage->image),
            ];
        } else {
            $userData['last_message'] = [
                'type' => 'text',
                'content' => $lastMessage->message,
            ];
        }

            $chatList[] = $userData;
        }

        // 7. Optional: Sort chat list by latest message time
        usort($chatList, function ($a, $b) {
            return strtotime($b['last_message_time']) - strtotime($a['last_message_time']);
        });
    
        return response()->json([
            'status' => true,
            'message' => 'Chat list retrieved successfully.',
            'data' => $chatList
        ], 200);
    }

    //Get Users
     public function getusers(Request $request)
    {



        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        // $post_type = $request['post_type'] ?? null;
        // $user_role = $request['user_role'] ?? null;
        // $page_request = $request['page_request'] ?? null;
        // $per_page = 10; // Number of records per page
        try {


            // Find the user by userid
            $user = User::find($userid);

            $university = $user->university_name;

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


            $users = User::where('is_deleted', 0)->where('university_name', $university)->where('id','!=',$userid)->orderBy('created_at', 'desc')->get();

            // $posts = $postQuery->get(); 

            // Apply pagination

            // Return response
            if ($users->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Users found successfully.',
                    'data' => $users,
                    
                ], 200);
            }
            // ngrok http http://127.0.0.1:8000/
            return response()->json([
                'status' => 'false',
                'message' => 'No Users found.',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching Users: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
    
     //Create User Chat Group
     public function creategroup(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $group_name = $request['group_name'] ?? null;
        $users = $request['users'] ?? [];
        $admins = $request['admins'] ?? [];
        $created_by = $userid ?? '';
        $image_url = $request['image_url'] ?? null;
      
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
            
            $users_string = implode(',', $users);
            $admins_string = implode(',', $admins);


            $creategroup = Userschatgroup::create([
                'group_name' => $group_name,
                'users' => $users_string,
                'admins' => $admins_string,
                'created_by' => $created_by,
                'image_url' => $image_url,
            ]);
            // print_r($creategroup->id);
            //Send Blank Messsage In a Group
            $message = Message::create([
                'sender_id' => $userid,
                'receiver_id' => null,
                'group_id' => $creategroup->id,
                'message' => '',
                'cloud_flare_url' => '',
                'image' => '',
                'is_read' => 1,
            ]);

            // Return response
            if ($creategroup) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Group Created Successfully.',
                    'data' => $creategroup,
                    
                ], 200);
            }
            // ngrok http http://127.0.0.1:8000/
            return response()->json([
                'status' => 'false',
                'message' => 'No Users found.',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching Users: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }





    //Get User Chat Group
    public function getgroup(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $group_id = $request['group_id'] ?? null;
        
      
        try {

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
           
            $group_details = Userschatgroup::where('id', $group_id)->where('is_deleted', '0')->first();
            
            if ($group_details) {
                
                $userIds = explode(',', $group_details->users);
                $adminIds = explode(',', $group_details->admins);
                $userDetails = User::whereIn('id', $userIds)->get();
                $adminDetails = User::whereIn('id', $adminIds)->get();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Group details with users and admins.',
                    'group' => $group_details,
                    'users' => $userDetails,
                    'admins' => $adminDetails,
                    
                ], 200);
                
            } 

            
              
            
            // ngrok http http://127.0.0.1:8000/
            return response()->json([
                'status' => 'false',
                'message' => 'Group not found.',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching Users: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }

    //Edit Group
    public function editgroup(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);
print_r($request);
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $group_name = $request['group_name'] ?? null;
        $users = $request['users'] ?? [];
        $group_id = $request['group_id'] ?? [];
        $admins = $request['admins'] ?? [];
        $created_by = $userid ?? '';
        $image_url = $request['image_url'] ?? null;
        // $user_role = $request['user_role'] ?? null;
        // $page_request = $request['page_request'] ?? null;
        // $per_page = 10; // Number of records per page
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

            $Userschatgroup = Userschatgroup::find($group_id);

            if (!$Userschatgroup) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Group not found.'
                ], 200);
            }
            $users_string = implode(',', $users);
            $admins_string = implode(',', $admins);

            $Userschatgroup->group_name = $group_name;
            $Userschatgroup->users = $users_string;
            $Userschatgroup->admins = $admins_string;
            $Userschatgroup->image_url = $image_url;
            $Userschatgroup->save();

            // $posts = $postQuery->get(); 

            // Apply pagination


           

           
            // Return response
           // if ($Userschatgroup->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Group Updated Successfully.',
                    'data' => $creategroup,
                    
                ], 200);
           // }
            // ngrok http http://127.0.0.1:8000/
            return response()->json([
                'status' => 'false',
                'message' => 'No Users found.',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching Users: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }

    //Create User Chat Group
    public function deletegroup(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $group_name = $request['group_name'] ?? null;
        $users = $request['users'] ?? [];
        $group_id = $request['group_id'] ?? [];
        $admins = $request['admins'] ?? [];
        $created_by = $userid ?? '';
        // $user_role = $request['user_role'] ?? null;
        // $page_request = $request['page_request'] ?? null;
        // $per_page = 10; // Number of records per page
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

            $Userschatgroup = Userschatgroup::find($group_id);

            if (!$Userschatgroup) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Group not found.'
                ], 200);
            }

            $Userschatgroup->is_deleted = 1;
            $Userschatgroup->save();

            // Return response
          
                return response()->json([
                    'status' => 'success',
                    'message' => 'Group Deleted Successfully.',
                   
                    
                ], 200);
            
            // ngrok http http://127.0.0.1:8000/
            return response()->json([
                'status' => 'false',
                'message' => 'No Users found.',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching Users: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }//Delete Group

    //Exit Group
    public function exitgroup(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $group_id = $request['group_id'] ?? [];

        $exit_userid = $request['exit_userid'] ?? null;
        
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

            $Userschatgroup = Userschatgroup::find($group_id);

            if (!$Userschatgroup) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Group not found.'
                ], 200);
            }

            $db_users_string = $Userschatgroup->users;
            $db_admins_string = $Userschatgroup->admins;

            if ($exit_userid !== null) {
                // Convert to arrays
                $users_array = array_map('trim', explode(',', $Userschatgroup->users));
                $admins_array = array_map('trim', explode(',', $Userschatgroup->admins));
            
                // Remove exit_userid from both arrays
                $users_array = array_filter($users_array, function($id) use ($exit_userid) {
                    return $id != $exit_userid;
                });
            
                $admins_array = array_filter($admins_array, function($id) use ($exit_userid) {
                    return $id != $exit_userid;
                });
                //print_r($users_array);
                //exit;
                // If needed, reindex the arrays
                $users_array = array_values($users_array);
                $admins_array = array_values($admins_array);

                $users_string = implode(',', $users_array);
                $admins_string = implode(',', $admins_array);

                $Userschatgroup->users = $users_string;
                $Userschatgroup->admins = $admins_string;
                $Userschatgroup->save();
              
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Group Updated Successfully.',
                      
                        
                    ], 200);
                
            }

            // ngrok http http://127.0.0.1:8000/
            return response()->json([
                'status' => 'false',
                'message' => 'No Users found.',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching Users: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }//Exit Group


}