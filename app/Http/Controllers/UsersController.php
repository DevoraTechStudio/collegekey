<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class UsersController extends Controller
{
    public function index()
    {
        // Get all users
        $users = User::with('roles')->get();

// return $users;
        // Pass users data to the view
        return view('users.index', compact('users'));
    }


    public function creat()
    {
        $roles = role::all();
        return view('users.creat', compact('roles'));
    }

    public function disable_user($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->status = '1'; // Or whatever logic you have
            $user->save();
            return response()->json(['success' => true, 'message' => 'User disabled successfully']);
        }
        return response()->json(['success' => false, 'message' => 'User not found']);
    }
    
    public function store(Request $request)
    {
        // return $request;
        $validator = Validator::make($request->all(), [
            'user_name' => 'required|string|max:255|unique:users,user_name',
            'email' => 'required|email|unique:users,email|max:255',  // Ensure email is unique
        ]);
    
        // If validation fails, return back with errors
        if ($validator->fails()) {
            // Get the first error from email or user_name field
            $toastMessage = '';
            $toastType = 'bg-danger';
    
            // Check if email field has validation error
            if ($validator->errors()->has('email')) {
                $toastMessage = __('The email has already been taken.');
            }
            // Check if user_name field has validation error
            elseif ($validator->errors()->has('user_name')) {
                $toastMessage = __('The username has already been taken.');
            }
            // General error message
            else {
                $toastMessage = __('An error occurred while creating the user.');
            }
    
            // Redirect back with the toast message
            return redirect()->route('users.index')
                ->with('toastMessage', $toastMessage)
                ->with('toastclass', $toastType);
        }
    
        try {
            // Create a new user
        

            User::create([
                'user_name' => $request->user_name,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Hash password securely
                'role' => $request->role,
            ]);
    
            return redirect()->route('users.index')
                ->with('toastMessage', __('User created successfully'))
                ->with('toastclass', 'bg-success');
            } catch (\Exception $e) {
            // Catch the duplicate entry error
            if ($e->getCode() == 23000) {
                return redirect()->back()->with('toastMessage', __('Username must be unique'))->with('toastclass', 'bg-danger');
            }

            // Handle other exceptions
            return redirect()->back()->with('toastMessage', __('An error occurred, please try again.'))->with('toastclass', 'bg-danger');
        }
    }


    public function destroy($id)
    
        {
            try {
                // Find the user by ID
                $user = User::findOrFail($id);
        
                // Check if the user exists, then delete it
                if ($user) {
                    // Delete the user record
                    $user->delete();
        
                    // Set toast message and type for success
                    $toastMessage = __('User deleted successfully');
                    $toastType = 'bg-danger';
        
                    // Return response with success message
                    return response()->json([
                        'toastMessage' => $toastMessage,
                        'toastclass' => $toastType
                    ]);
                }
        
            } catch (\Exception $e) {
                // Log the error if something goes wrong
                \Log::error('Error deleting user: ' . $e->getMessage());
        
                // Set error message
                $errorMessage = $e->getMessage();
        
                // Return response with error message
                return response()->json([
                    'toastMessage' => __('An error occurred while deleting the user.'),
                    'toastclass' => 'bg-danger'
                ]);
            }
        }
    


    public function edit($id)
    {
        $roles = role::all();
        $users = User::find($id); // Fetch the user from the database
        // Pass users data to the view
        return view('users.edit', compact('users','roles'));

    }

    public function update(Request $request, $id)
    {
        try {
            // Validate the incoming request data
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|unique:users,email,' . $id, // Ensure email is unique but allows the current user to retain their email
                'user_name' => 'required|string|max:255|unique:users,user_name,' . $id, // Ensure user_name is unique but allows the current user to retain their username
            ]);

            if ($validator->fails()) {
                // Get the first error from email or user_name field
                $toastMessage = '';
                $toastType = 'bg-danger';
        
                // Check if email field has validation error
                if ($validator->errors()->has('email')) {
                    $toastMessage = __('The email has already been taken.');
                }
                // Check if user_name field has validation error
                elseif ($validator->errors()->has('user_name')) {
                    $toastMessage = __('The username has already been taken.');
                }
                // General error message
                else {
                    $toastMessage = __('An error occurred while creating the user.');
                }
        
                // Redirect back with the toast message
                return redirect()->route('users.index')
                    ->with('toastMessage', $toastMessage)
                    ->with('toastclass', $toastType);
            }
            // Find the user by ID
            $user = User::findOrFail($id);

            // Update the user information
            $user->first_name = $request->input('first_name');
            $user->last_name = $request->input('last_name');
            $user->email = $request->input('email');
            $user->user_name = $request->input('user_name');
            $user->contact = $request->input('contact');
            $user->role = $request->input('role');



            // Save the updated user information
            $user->save();

               // Redirect back with success message
               $toastMessage = __('User updated successfully!');
               $toastType = 'bg-success';
       
               return redirect()->route('users.index')->with('toastMessage', $toastMessage)->with('toastclass', $toastType);
       
           } catch (\Illuminate\Validation\ValidationException $e) {
               // Handle validation errors for unique fields
               $errors = $e->errors();
       
               // Check if username or email was the problem
               $toastMessage = '';
               $toastType = 'bg-danger';
       
               if (isset($errors['email'])) {
                   $toastMessage = __('The email has already been taken.');
               } elseif (isset($errors['user_name'])) {
                   $toastMessage = __('The username has already been taken.');
               } else {
                   $toastMessage = __('An error occurred while updating the user.');
               }
       
               return redirect()->route('users.index')
                   ->with('toastMessage', $toastMessage)
                   ->with('toastclass', $toastType);
           }
              
    }
}