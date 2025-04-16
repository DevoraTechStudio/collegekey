<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class RoleController extends Controller
{
    public function index()
    {
        // Get all users
        $role = Role::all();

        // Pass role data to the view
        return view('role.index', compact('role'));
    }


    public function creat()
    {
        return view('role.creat');
    }


    public function store(Request $request)
    {
   
    
        try {
            // Create a new user
            $user = Role::create([
                'type' => $request->type,
            ]);
            return redirect()->route('role.index')->with('toastMessage', __('Role Creted successfully'))->with('toastclass', 'bg-success');
        } catch (\Exception $e) {
   
            // Handle other exceptions
            return redirect()->back()->with('toastMessage', __('An error occurred, please try again.'))->with('toastclass', 'bg-danger');
        }
    }


    public function destroy($id)
    
        {
            try {
                // Find the user by ID
                $roles = Role::findOrFail($id);
        
                // Check if the roles exists, then delete it
                if ($roles) {
                    // Delete the roles record
                    $roles->delete();
        
                    // Set toast message and type for success
                    $toastMessage = __('Role deleted successfully');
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
        // Get all users
        $role = Role::find($id); // Fetch the user from the database
        // Pass role data to the view
        return view('role.edit', compact('role'));

    }

    public function update(Request $request, $id)
    {
        try {
           
            // Find the user by ID
            $roles = Role::findOrFail($id);

            // Update the user information
            $roles->type = $request->input('type');



            // Save the updated user information
            $roles->save();

               // Redirect back with success message
               $toastMessage = __('Role updated successfully!');
               $toastType = 'bg-success';
       
               return redirect()->route('role.index')->with('toastMessage', $toastMessage)->with('toastclass', $toastType);
       
           } catch (\Illuminate\Validation\ValidationException $e) {
               // Handle validation errors for unique fields
               $errors = $e->errors();
       
               // Check if username or email was the problem
               $toastMessage = '';
               $toastType = 'bg-danger';
       
            
                   $toastMessage = __('An error occurred while updating the user.');
     
       
               return redirect()->route('role.index')
                   ->with('toastMessage', $toastMessage)
                   ->with('toastclass', $toastType);
           }
              
    }
}