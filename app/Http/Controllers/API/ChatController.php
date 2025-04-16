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
        $receiver_id = $decryptedData['receiver_id'] ?? null;
        $messageText = $decryptedData['message'] ?? null;
        $cloud_flare_urls = $decryptedData['cloud_flare_url'] ?? null;
        $images = $decryptedData['image'] ?? null;

        // Find sender user
        $user = User::find($sender_id);
        if (!$user) {
            return response()->json(['status' => 'false', 'message' => 'User not found.'], 404);
        }

        // Validate verifytoken
        if ($user->verifytoken !== $verifytoken) {
            return response()->json(['status' => 'false', 'message' => 'Invalid token.'], 401);
        }

        // Save message to DB with JSON conversion
        $message = Message::create([
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $messageText,
            'cloud_flare_url' => $cloud_flare_urls, // Convert array to JSON
            'image' => $images, // Convert array to JSON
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
                'image' => $message->image, // Convert JSON back to array
                'cloud_flare_url' => $message->cloud_flare_url, // Convert JSON back to array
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
    
        // Fetch last message per user (either sent or received)
        $messages = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($user) {
                return ($message->sender_id == $user->id) ? $message->receiver_id : $message->sender_id;
            });
    
        if ($messages->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No messages found'
            ], 200);
        }
    
        // Collect user IDs and fetch user details
        $userIds = array_keys($messages->toArray());
        $oppositeUsers = User::whereIn('id', $userIds)->get()->keyBy('id');
    
        // Construct chat list response with full user details and last message
        $chatList = [];
        foreach ($messages as $oppositeUserId => $userMessages) {
            $lastMessage = $userMessages->first(); // Get the latest message
    
            if (isset($oppositeUsers[$oppositeUserId])) {
                $userData = $oppositeUsers[$oppositeUserId]->toArray();
                $userData['last_message_time'] = $lastMessage->created_at;
                $userData['last_message_sender'] = $lastMessage->sender_id; // Who sent the last message
    
                // Log message details
                Log::info('Processing Message:', [
                    'message' => $lastMessage->message,
                    'image' => $lastMessage->image
                ]);
    
                // Check if the last message is text or an image
                if (!empty($lastMessage->image)) {
                    $userData['last_message'] = [
                        'type' => 'image',
                        'url' => url('uploads/chat/' . $lastMessage->image) // Ensure correct image path
                    ];
                } else {
                    $userData['last_message'] = [
                        'type' => 'text',
                        'content' => $lastMessage->message
                    ];
                }
    
                $chatList[] = $userData;
            }
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Chat list retrieved successfully.',
            'data' => $chatList
        ], 200);
    }
    
}