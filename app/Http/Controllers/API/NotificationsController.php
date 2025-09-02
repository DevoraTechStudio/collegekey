<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\SavedPost;
use App\Models\Postimages;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
class NotificationsController extends Controller
{
    public function notificationsold(Request $request)
    {


        $encryptedValue = $request['encryptedvalue'];
        $requestdata = Helper::decryptData($encryptedValue);
        // return $requestdata;
        // Extract necessary data from the decrypted data
        $userid = $requestdata['userid'] ?? null;
        $verifytoken = $requestdata['verifytoken'] ?? null;
        $notification_type = $requestdata['notification_type'] ?? null;
        $page_request = $requestdata['page_request'] ?? null;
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



            // Assuming: $userid, $notification_type, $page_request, $per_page are defined

            if ($notification_type) {
                // Filter by notification type and exclude sender's own notifications
                $Notifications = Notification::with(['user', 'post.postimages', 'comment'])
                    ->where('type', $notification_type)
                    ->where('sender_id', '!=', $userid)
                    ->orderBy('created_at', 'desc');

                if ($page_request === null) {
                    $getNotifications = $Notifications->get();
                } else {
                    $getNotifications = $Notifications
                        ->skip(($page_request - 1) * $per_page)
                        ->take($per_page)
                        ->get();
                }
            } else {
                // No notification type filter, just exclude sender's own notifications
                $Notifications = Notification::with(['user', 'post.postimages', 'comment'])
                    ->where('sender_id', '!=', $userid)
                    ->orderBy('created_at', 'desc');

                if ($page_request === null) {
                    $getNotifications = $Notifications->get();
                } else {
                    $getNotifications = $Notifications
                        ->skip(($page_request - 1) * $per_page)
                        ->take($per_page)
                        ->get();
                }
            }



            if ($getNotifications->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Notifications Find successfully.',
                    'data' => $getNotifications,
                ], 200);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Not have any Notifications',
            ], 200);

        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching Notifications: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }


    public function notifications(Request $request)
{
    $encryptedValue = $request['encryptedvalue'];
    $requestdata = Helper::decryptData($encryptedValue);

    $userid = $requestdata['userid'] ?? null;
    $verifytoken = $requestdata['verifytoken'] ?? null;
    $notification_type = $requestdata['notification_type'] ?? null;
    $page_request = $requestdata['page_request'] ?? null;
    $per_page = 10;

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

        // User's university
        $userUniversity = $user->university_name;

        if ($notification_type) {
            $Notifications = Notification::with(['user', 'post.postimages', 'comment.post.user'])
                ->where('type', $notification_type)
                ->where('sender_id', '!=', $userid)
                ->whereHas('user', function ($query) use ($userUniversity) {
                    $query->where('university_name', $userUniversity);
                })
                ->orderBy('created_at', 'desc');
        } else {
            $Notifications = Notification::with(['user', 'post.postimages', 'comment.post.user']) // <-- fixed here
                ->where('sender_id', '!=', $userid)
                ->whereHas('user', function ($query) use ($userUniversity) {
                    $query->where('university_name', $userUniversity);
                })
                ->orderBy('created_at', 'desc');
        }
        

        if ($page_request === null) {
            $getNotifications = $Notifications->get();
        } else {
            $getNotifications = $Notifications
                ->skip(($page_request - 1) * $per_page)
                ->take($per_page)
                ->get();
        }

        if ($getNotifications->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Notifications found successfully.',
                'data' => $getNotifications,
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'No notifications found.',
        ], 200);

    } catch (Exception $e) {
        Log::error('Error fetching Notifications: ' . $e->getMessage());

        return response()->json([
            'status' => 'false',
            'message' => 'An error occurred. Please try again later.'
        ], 200);
    }
}



public function unreadNotifications(Request $request)
{
    $encryptedValue = $request['encryptedvalue'];
    $requestdata = Helper::decryptData($encryptedValue);

    $userid = $requestdata['userid'] ?? null;
    $verifytoken = $requestdata['verifytoken'] ?? null;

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

        $unreadNotifications = Notification::where('sender_id', $userid)
            ->where('is_read', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($unreadNotifications->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Unread notifications found.',
                'data' => $unreadNotifications
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'No unread notifications.'
        ], 200);

    } catch (Exception $e) {
        Log::error('Error fetching unread notifications: ' . $e->getMessage());

        return response()->json([
            'status' => 'false',
            'message' => 'An error occurred. Please try again later.'
        ], 200);
    }
}

public function markNotificationsAsRead(Request $request)
{
    $encryptedValue = $request['encryptedvalue'];
    $requestdata = Helper::decryptData($encryptedValue);

    $userid = $requestdata['userid'] ?? null;
    $verifytoken = $requestdata['verifytoken'] ?? null;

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

        // Update all unread notifications for the user
        $updated = Notification::where('sender_id', $userid)
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        return response()->json([
            'status' => 'success',
            'message' => $updated > 0 
                ? 'Notifications marked as read.' 
                : 'No unread notifications to update.'
        ], 200);

    } catch (Exception $e) {
        Log::error('Error updating notifications: ' . $e->getMessage());

        return response()->json([
            'status' => 'false',
            'message' => 'An error occurred. Please try again later.'
        ], 200);
    }
}



}