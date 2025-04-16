<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Post;
use App\Models\Postimages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class PostController extends Controller
{
    public function index()
    {
        $post = Post::with('postimages')->latest('created_at')->get();

// return $post;
        // Pass role data to the view
        return view('post.index', compact('post'));
    }
    

    public function creat()
    {
        return view('post.creat');
    }


    public function store(Request $request)
    {


        // return $request;
        // exit;
        $images = $request->input('postimges');
        try {
            $validator = Validator::make($request->all(), [
                'caption' => ['required', 'regex:/^[a-zA-Z0-9\s\.,!?]*$/'], // Allow letters, numbers, spaces, and basic punctuation
            ], [
                'caption.regex' => 'The caption can only contain letters, numbers, spaces, and basic punctuation (.,!?).',
            ]);

            // Check if validation fails
            if ($validator->fails()) {
                // Redirect back with validation errors and a toast message
                return redirect()->back()
                    ->withErrors($validator) // Pass validation errors
                    ->withInput() // Retain old input
                    ->with('toastMessage', __('Caption contains invalid characters.'))->with('toastclass', 'bg-danger');
            }


            $post = Post::create([
                'caption' => $request->caption,
                'user_id' => $request->user_id,
            ]);

       

            // Process each uploaded image
            if ($request->hasFile('postimges'))  {
                $imagesss = $request->file('postimges');
                foreach ($request->file('postimges') as $key => $image) {

                    $imageName = $key . '_' . time() . '.' . $image->getClientOriginalExtension();

                    $imagePath = public_path('media/post_image/');

                    if (!file_exists($imagePath)) {
                        mkdir($imagePath, 0777, true);
                    }
           

                    $image->move($imagePath, $imageName);

                    // $largeThumbnail = Image::make($imagePath . $imageName)->fit(250, 150);
                    $largeThumbnailName = $imageName;

                    $Postimagess = new Postimages();
                    $Postimagess->post_id = $post->id;
                    $Postimagess->images = $largeThumbnailName;
                    $Postimagess->save();



                }
            }

            return redirect()->route('post.index')->with('toastMessage', __('Post Creted successfully'))->with('toastclass', 'bg-success');
        } catch (\Exception $e) {

            // Handle other exceptions
            return redirect()->back()->with('toastMessage', __('An error occurred, please try again.'))->with('toastclass', 'bg-danger');
        }
    }


    public function destroy($id)
    {


        try {
            // Find the user by ID
            $posts = Post::findOrFail($id);

            // Check if the posts exists, then delete it
            if ($posts) {
                // Delete the posts record
                $posts->delete();

                $deletpostimages = Postimages::where('post_id', $id)->delete();



                // Set toast message and type for success
                $toastMessage = __('Post deleted successfully');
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



    public function postimgdelete($id)
    {

        try {
            // Find the user by ID
            $Postimagess = Postimages::findOrFail($id);

            // Check if the Postimagess exists, then delete it
            if ($Postimagess) {
                // Delete the Postimagess record
                $Postimagess->delete();



                // Set toast message and type for success
                $toastMessage = __('Image deleted successfully');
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
        $post = Post::with('postimages')->find($id);

        // Pass role data to the view
        return view('post.edit', compact('post'));

    }

    public function update(Request $request, $id)
    {


         // exit;
         $images = $request->input('postimges');
         try {
             $validator = Validator::make($request->all(), [
                 'caption' => ['required', 'regex:/^[a-zA-Z0-9\s\.,!?]*$/'], // Allow letters, numbers, spaces, and basic punctuation
             ], [
                 'caption.regex' => 'The caption can only contain letters, numbers, spaces, and basic punctuation (.,!?).',
             ]);
 
             // Check if validation fails
             if ($validator->fails()) {
                 // Redirect back with validation errors and a toast message
                 return redirect()->back()
                     ->withErrors($validator) // Pass validation errors
                     ->withInput() // Retain old input
                     ->with('toastMessage', __('Caption contains invalid characters.'))->with('toastclass', 'bg-danger');
             }
 
             $Posts = Post::findOrFail($id);
             $Posts->caption = $request->input('caption');
             $Posts->user_id = $request->input('user_id');
 
        $Posts->save();
 
             // Process each uploaded image
             if ($request->hasFile('postimges'))  {
                 $imagesss = $request->file('postimges');
                 foreach ($request->file('postimges') as $key => $image) {
 
                     $imageName = $key . '_' . time() . '.' . $image->getClientOriginalExtension();
 
                     $imagePath = public_path('media/post_image/');
 
                     if (!file_exists($imagePath)) {
                         mkdir($imagePath, 0777, true);
                     }
            
 
                     $image->move($imagePath, $imageName);
 
                     // $largeThumbnail = Image::make($imagePath . $imageName)->fit(250, 150);
                     $largeThumbnailName = $imageName;
 
                     $Postimagess = new Postimages();
                     $Postimagess->post_id = $Posts->id;
                     $Postimagess->images = $largeThumbnailName;
                     $Postimagess->save();
 
 
 
                 }
             }
 
             return redirect()->route('post.index')->with('toastMessage', __('Post Creted successfully'))->with('toastclass', 'bg-success');
         } catch (\Exception $e) {
 
             // Handle other exceptions
             return redirect()->back()->with('toastMessage', __('An error occurred, please try again.'))->with('toastclass', 'bg-danger');
         }

    }
}