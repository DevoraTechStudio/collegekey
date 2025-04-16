<?php

namespace App\Http\Controllers;

use App\Models\Clubbusines;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class TypeController extends Controller
{
    public function index()
    {
        // Get all users with type 'club' and 'business'
        $club = Clubbusines::where('type', 'club')->get();
        $busines = Clubbusines::where('type', 'business')->get();
    
        // Pass data to the view
        return view('type.index', compact('club', 'busines'));  
    }
    


    public function creat()
    {
        return view('type.creat');
    }


    public function store(Request $request)
    {
    
    
        try {
            // Create a new user
            $clubbusiness = new Clubbusines();
            $clubbusiness->type = $request->type;
            $clubbusiness->name = $request->typename;
            $clubbusiness->cate = "main";
            $clubbusiness->save();
            
            
            return redirect()->route('type.index')->with('toastMessage', __('type Creted successfully'))->with('toastclass', 'bg-success');
        } catch (\Exception $e) {
            return redirect()->back()->with('toastMessage', __('An error occurred, please try again.'))->with('toastclass', 'bg-danger');
        }
        
    }
    


    public function destroy($id)
    
        {
            try {
                // Find the user by ID
                $type = Clubbusines::findOrFail($id);
        
                // Check if the type exists, then delete it
                if ($type) {
                    // Delete the type record
                    $type->delete();
        
                    // Set toast message and type for success
                    $toastMessage = __(' deleted successfully');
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
        $type = Clubbusines::find($id); // Fetch the user from the database
        // Pass role data to the view
        return view('type.edit', compact('type'));

    }

    public function update(Request $request, $id)
    {
        try {
           
            // Find the user by ID
            $clubandbusiness = Clubbusines::findOrFail($id);

            // Update the user information
            $clubandbusiness->type = $request->input('type');
            $clubandbusiness->name = $request->input('typename');



            // Save the updated user information
            $clubandbusiness->save();

               // Redirect back with success message
               $toastMessage = __('updated successfully!');
               $toastType = 'bg-success';
       
               return redirect()->route('type.index')->with('toastMessage', $toastMessage)->with('toastclass', $toastType);
       
           } catch (\Illuminate\Validation\ValidationException $e) {
               // Handle validation errors for unique fields
               $errors = $e->errors();
       
               // Check if username or email was the problem
               $toastMessage = '';
               $toastType = 'bg-danger';
       
            
                   $toastMessage = __('An error occurred while updating the user.');
     
       
               return redirect()->route('type.index')
                   ->with('toastMessage', $toastMessage)
                   ->with('toastclass', $toastType);
           }
              
    }
}