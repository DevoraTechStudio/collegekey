<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
class UserrolesController extends Controller
{
    public function index(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;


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


            $roles = Role::all();



            if ($roles->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Roles fetched successfully.',
                    'data' => $roles,
                ], 200);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Not have any Roles',
            ], 200);




        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error fetching roles: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
}