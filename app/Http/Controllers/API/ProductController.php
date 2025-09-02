<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Http\Controllers\API\CurlController;
use App\Models\Role;
use App\Models\User;
use App\Models\Post;
use App\Models\SavedPost;
use App\Models\Postimages;
use App\Models\Notification;
use App\Models\Hidepost;
use App\Models\Hideaccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\log;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\Helper;
use App\Models\Productimages;
use App\Models\Productcat;
use App\Models\Product;
// use App\Facades\Helper;
class ProductController extends Controller
{


    public function addproductcat(Request $request)
    {
        
        try {
            $encryptedValue = $request->input('encryptedvalue');

            
            $decryptedRequest = Helper::decryptData($encryptedValue);
            //print_r($decryptedRequest);
           //Log::info('Decrypted Request:', $decryptedRequest);
    
            $userid = $decryptedRequest['userid'] ?? null;
            $verifytoken = $decryptedRequest['verifytoken'] ?? null;
            $cat_name = $decryptedRequest['cat_name'] ?? null;
          

    
            if (!$userid || !$verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User ID or verify token is missing.',
                ], 400);
            }
    
            $user = User::find($userid);
            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.',
                ], 404);
            }
    
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.',
                ], 403);
            }
    
            $product = new Productcat();
                        $product->user_id = $userid;
                        $product->cat_name = $cat_name;
                        $product->save();
    
            return response()->json([
                'status' => 'success',
                'message' => 'Product created.',
            ], 201);
    
        } catch (\Exception $e) {
            Log::error('Error creating product:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
    
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.',
            ], 500);
        }
    }

    




    public function showsaveproductcat(Request $request)
    {

        // $encryptedValue = $request->input('value'); // Encrypted email and password
        $encryptedValue = $request['encryptedvalue'];
        //print_r($encryptedValue);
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


            // If 'post_type' exists, filter posts by this type

            $product_cat = Productcat::where('user_id', $userid)->where('is_deleted', '0')->get();
            //print_r($product_cat);
            if ($product_cat->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'savePost Find successfully.',
                    'data' => $product_cat,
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

    public function addproduct(Request $request)
    {
        try {
            // Decrypt the request payload
            $encryptedValue = $request->input('encryptedvalue');
            $decryptedRequest = Helper::decryptData($encryptedValue);

            // Log the decrypted request
            Log::info('Decrypted Request:', $decryptedRequest);

            // Extract necessary data
            $userid = $decryptedRequest['userid'] ?? null;
            $verifytoken = $decryptedRequest['verifytoken'] ?? null;
            $price = $decryptedRequest['price'] ?? null;
            $pro_cat_id = $decryptedRequest['pro_cat_id'] ?? null;
            $description = $decryptedRequest['description'] ?? null;
            $images = $decryptedRequest['images'] ?? [];
            $cloud_flare_urls = $decryptedRequest['images_url'] ?? [];
            $thumbnail = $decryptedRequest['thumbnail'] ?? [];
            $prod_id = $decryptedRequest['product_id'] ?? null;

            // Validate required fields
            if (!$userid || !$verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User ID or verify token is missing.',
                ], 400);
            }

            // Find user
            $user = User::find($userid);

            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.',
                ], 404);
            }

            // Validate verify token
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.',
                ], 403);
            }

            // Create the product
            if($prod_id == ''){
                $product_add = new Product();
            }
            else{
                $product_add = Product::findOrFail($prod_id);
            }

            $product_add->pro_cat_id = $pro_cat_id;
            $product_add->price = $price;
            $product_add->user_id = $userid;
            $product_add->description = $description;
            $product_add->save();

            // Log post creation
            Log::info('Product created successfully:', ['product_id' => $product_add->id]);

            // Save images
            foreach ($images as $key => $imageName) {
                $Postimage = new Productimages();
                $Postimage->product_id = $product_add->id;
                $Postimage->images = $imageName; // Store image name
                $Postimage->cloud_flare_url = $cloud_flare_urls[$key] ?? null;
                $Postimage->thumbnail = $thumbnail[$key] ?? null; // Handle missing URLs
                $Postimage->save();
            }

            // Notify users who saved the post creator
           /* $savedPostUsers = SavedPost::where('post_user_id', $userid)->pluck('user_id');

            if ($savedPostUsers->isNotEmpty()) {
                foreach ($savedPostUsers as $savedUserId) {
                    $student = User::find($savedUserId);

                    if ($student) {
                        $message = "{$student->user_name} created a new post! Check it out!";
                        $notify_type = 'new_post';
                        $type = !empty($images) ? "media" : "discussion";
                        $post_id = $post->id;
                        Notification::create([
                            'sender_id' => $userid,
                            'post_id' => $post_id,
                            'message' => $message,
                            'type' => $type,
                            'notify_type' => $notify_type,
                        ]);

                        // Send push notification
                        Helper::sendPushNotification($student->fcm_token, "New Post", $message);
                    }
                }
            }
*/

            return response()->json([
                'status' => 'success',
                'message' => 'Product created successfully.',
            ], 201);

        } catch (Exception $e) {
            // Log the error with more context
            Log::error('Error creating post:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.',
            ], 500);
        }
    }



    public function showproduct(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];

        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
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


            //$product_list = Product::where('user_id', $userid)->where('is_deleted', '0')->get();

     /*   $raw = DB::table('product')
            ->join('product_images', 'product.id', '=', 'product_images.product_id')
            ->where('product.user_id', $userid)
            ->where('product.is_deleted', '0')
            ->select('product.*', 'product_images.cloud_flare_url', 'product_images.thumbnail', 'product_images.images')
            ->get();



            $product_list = [];

            foreach ($raw as $row) {
                $pid = $row->id;
            
                if (!isset($product_list[$pid])) {

                    $product_list[$pid] = [
                        'id' => $pid,
                        'description' => $row->description,
                        'pro_cat_id' => $row->pro_cat_id,
                        'price' => $row->price,
                        'images' => []
                    ];
                }
                $product_list[$pid]['images'][] = [
                    'cloud_flare_url' => $row->cloud_flare_url,
                    'thumbnail' => $row->thumbnail,
                    'images' => $row->images
                ];
            }

            $product_list = array_values($product_list); */
            
            
            $product_list = Product::with(['images', 'user'])
                    ->where('user_id', $userid)
                    ->where('is_deleted', 0)
                    ->get();

            if ($product_list != '') {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Product Find successfully.',
                    'data' => $product_list,
                ], 200);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Not have any Post',
            ], 200);

        } catch (Exception $e) {

            Log::error('Error fetching post: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }

    public function deleteproduct(Request $request)
    {

        $encryptedValue = $request['encryptedvalue'];

        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $product_id = $request['product_id'] ?? null;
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


            
            $product_list = Product::findOrFail($product_id);
            $product_list->is_deleted = 1; 
            $product_list->save();

 
                return response()->json([
                    'status' => 'success',
                    'message' => 'Product Deleted successfully.',
                ], 200);

        } catch (Exception $e) {
            Log::error('Error fetching post: ' . $e->getMessage());

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }








    public function saveproductcat(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];

        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
            try {
                $product_list = Product::with('images')
                    ->where('user_id', $userid)
                    ->where('is_deleted', 0)
                    ->get();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Product Find successfully.',
                        'data' => $product_list,
                    ], 200);
            } catch (\Exception $e) {
                dd($e->getMessage());
            }
       
    }
















    public function addpost_old(Request $request)
    {
        try {
            $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);
            // return response()->json([
            //     'message' => 'decrpt',
            //     'data' => $request,
            // ], 200);

            // Extract necessary data from decrypted response
            $userid = $request['userid'] ?? null;
            $verifytoken = $request['verifytoken'] ?? null;
            $caption = $request['caption'] ?? null;
            $post_type = $request['post_type'] ?? null;
            $url = $request['url'] ?? null;
            $images = $request['images'] ?? []; // Ensure images exist

            // Find user by `userid`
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

            // Create a new post
            $posts = Post::create([
                'caption' => $caption,
                'user_id' => $userid,
                'url' => $url,
                'post_type' => $post_type,
            ]);

            // Fetch users who saved this post creator
            $savedPostUsers = SavedPost::where('post_user_id', $userid)->get();

            if ($savedPostUsers->isNotEmpty()) {
                foreach ($savedPostUsers as $savedPost) {
                    $student = User::find($savedPost->user_id); // Get the actual user

                    if ($student) {
                        $message = "{$student->user_name} created a new post! Check it out!";

                        Notification::create([
                            'sender_id' => $userid,
                            'message' => $message,
                        ]);

                        // Send push notification
                        Helper::sendPushNotification($student->fcm_token, "New Post", $message);
                    }
                }
            }

            // Process each uploaded image
            if (!empty($images)) {
                foreach ($images as $key => $imageBase64) {
                    if (preg_match('/^data:(image|video)\/(\w+);base64,/', $imageBase64, $matches)) {
                        $fileType = $matches[1]; // 'image' or 'video'
                        $extension = $matches[2]; // jpg, png, mp4, etc.


                        $imageData = substr($imageBase64, strpos($imageBase64, ',') + 1);
                        $imageData = base64_decode($imageData);

                        if ($imageData === false) {

                            return response()->json([
                                'status' => 'false',
                                'message' => 'Invalid Decoding.'
                            ], 200);

                        }

                        // Get extension and generate unique filename
                        $imageName = $fileType . $key . '_' . time() . '.' . $extension;
                        $imagePath = public_path('media/post_image/' . $imageName);
                        $imagePaths = public_path('media/post_image/');

                        // Save image to server
                        file_put_contents($imagePaths . $imageName, $imageData);
                        if ($fileType == 'image') {
                            $cloud_flare_url = CurlController::UploadCloudImage($imagePath);
                        } elseif ($fileType == 'video') {
                            $cloud_flare_url = CurlController::UploadVideoAPI($imagePath);
                        } else {
                            $cloud_flare_url = null; // Handle unknown file types
                        }

                        // Save image to the database
                        $Postimagess = new Postimages();
                        $Postimagess->post_id = $posts->id;
                        $Postimagess->images = $imageName; // Save the filename
                        $Postimagess->cloud_flare_url = $cloud_flare_url; // Save the filename
                        $Postimagess->save();
                    }
                }
            }


            return response()->json([
                'status' => 'success',
                'message' => 'Post created successfully.',
                'data' => $posts
            ], 200);
        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error creating post: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }




    public function addpostnewoflocal(Request $request)
    {
        try {
            // Decrypt the request payload
            $encryptedValue = $request->input('encryptedvalue');
            $decryptedRequest = Helper::decryptData($encryptedValue);

            // Log the decrypted request
            Log::info('Decrypted Request:', $decryptedRequest);

            // Extract necessary data
            $userid = $decryptedRequest['userid'] ?? null;
            $verifytoken = $decryptedRequest['verifytoken'] ?? null;
            $caption = $decryptedRequest['caption'] ?? null;
            $post_type = $decryptedRequest['post_type'] ?? null;
            $url = $decryptedRequest['url'] ?? null;
            $images = $decryptedRequest['images'] ?? [];
            $cloud_flare_urls = $decryptedRequest['images_url'] ?? [];
            $thumbnail = $decryptedRequest['thumbnail'] ?? [];

            // Validate required fields
            if (!$userid || !$verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User ID or verify token is missing.',
                ], 400);
            }

            // Find user
            $user = User::find($userid);

            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.',
                ], 404);
            }

            // Validate verify token
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.',
                ], 403);
            }

            // Create the post
            $post = Post::create([
                'caption' => $caption,
                'user_id' => $userid,
                'url' => $url,
                'post_type' => $post_type,
            ]);

            // Log post creation
            Log::info('Post created successfully:', ['post_id' => $post->id]);

            // Save images
            foreach ($images as $key => $imageName) {
                $Postimage = new Postimages();
                $Postimage->post_id = $post->id;
                $Postimage->images = $imageName; // Store image name
                $Postimage->cloud_flare_url = $cloud_flare_urls[$key] ?? null;
                $Postimage->thumbnail = $thumbnail[$key] ?? null; // Handle missing URLs
                $Postimage->save();


            }

            // Notify users who saved the post creator
            $savedPostUsers = SavedPost::where('post_user_id', $userid)->pluck('user_id');

            if ($savedPostUsers->isNotEmpty()) {
                foreach ($savedPostUsers as $savedUserId) {
                    $student = User::find($savedUserId);

                    if ($student) {
                        $message = "{$student->user_name} created a new post! Check it out!";
                        $notify_type = 'new_post';
                        $type = !empty($images) ? "media" : "discussion";
                        $post_id = $post->id;
                        Notification::create([
                            'sender_id' => $userid,
                            'post_id' => $post_id,
                            'message' => $message,
                            'type' => $type,
                            'notify_type' => $notify_type,
                        ]);

                        // Send push notification
                        Helper::sendPushNotification($student->fcm_token, "New Post", $message);
                    }
                }
            }


            return response()->json([
                'status' => 'success',
                'message' => 'Post created successfully.',
                'data' => $post,
            ], 201);

        } catch (Exception $e) {
            // Log the error with more context
            Log::error('Error creating post:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.',
            ], 500);
        }
    }

    public function addpost(Request $request)
    {
        try {
            $encryptedValue = $request->input('encryptedvalue');
            $decryptedRequest = Helper::decryptData($encryptedValue);
    
            Log::info('Decrypted Request:', $decryptedRequest);
    
            $userid = $decryptedRequest['userid'] ?? null;
            $verifytoken = $decryptedRequest['verifytoken'] ?? null;
            $caption = $decryptedRequest['caption'] ?? null;
            $post_type = $decryptedRequest['post_type'] ?? null;
            $clubbusiness_id = $decryptedRequest['clubbusiness_id'] ?? null;
            $user_type = $decryptedRequest['user_type'] ?? null;
            $url = $decryptedRequest['url'] ?? null;
            $images = $decryptedRequest['images'] ?? [];
            $cloud_flare_urls = $decryptedRequest['images_url'] ?? [];
            $thumbnail = $decryptedRequest['thumbnail'] ?? [];
    
            if (!$userid || !$verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User ID or verify token is missing.',
                ], 400);
            }
    
            $user = User::find($userid);
            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.',
                ], 404);
            }
    
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.',
                ], 403);
            }
    
            $post = Post::create([
                'caption' => $caption,
                'user_id' => $userid,
                'url' => $url,
                'post_type' => $post_type,
                'clubbusiness_id' => $clubbusiness_id,
                'user_type' => $user_type,
            ]);
    
            Log::info('Post created successfully:', ['post_id' => $post->id]);
    
            foreach ($images as $key => $imageName) {
                Postimages::create([
                    'post_id' => $post->id,
                    'images' => $imageName,
                    'cloud_flare_url' => $cloud_flare_urls[$key] ?? null,
                    'thumbnail' => $thumbnail[$key] ?? null,
                ]);
            }
    
            $type = !empty($images) ? "media" : "discussion";
            $notify_type = "New Post Alert!";
            $message = "{$user->user_name} created a new {$type} post! Check it out now!";
    
            $deviceTokens = User::whereNotNull('fcm_token')
                ->where('university_name', $user->university_name)
                ->where('id', '!=', $userid)
                ->pluck('fcm_token')
                ->toArray();
    
            $userData = $user->only(['id', 'user_name', 'profile_image']);
            $postImages = Postimages::where('post_id', $post->id)
                ->get(['images', 'cloud_flare_url', 'thumbnail']);
    
            // 🛠️ FLATTENED FCM-COMPATIBLE PAYLOAD
            $extraData = [
                'notification_type' => 'new_post',
                'post_id' => (string)$post->id,
                'post_caption' => $post->caption ?? '',
                'post_type' => $post->post_type ?? '',
                'post_url' => $post->url ?? '',
                'post_created_at' => $post->created_at->toDateTimeString(),
    
                'user_id' => (string)$user->id,
                'user_name' => $user->user_name ?? '',
                'user_profile_image' => $user->image ?? '',
                'user_cloud_flare_url' => $user->cloud_flare_url ?? '',
    
                'post_images_json' => json_encode($postImages),
            ];
     Notification::create([
                    'sender_id' => $userid,
                    'post_id' => $post->id,
                    'message' => $message,
                    'type' => $type,
                    'notify_type' => $notify_type,
                ]);

            $responses = [];
            foreach ($deviceTokens as $token) {
                $response = sendFirebaseMessageWithCurl($token, $notify_type, $message, $extraData);
                $responses[] = $response;
                Log::info('FCM response for token: ' . $token, $response);
            }
    
            return response()->json([
                'status' => 'success',
                'message' => 'Post created and notifications sent.',
                'data' => [
                    'post' => $post,
                    'user' => $userData,
                    'post_images' => $postImages,
                ],
            ], 201);
    
        } catch (\Exception $e) {
            Log::error('Error creating post:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
    
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.',
            ], 500);
        }
    }
    
    

    public function addpost234234(Request $request)
    {

        try {



            $encryptedValue = $request['encryptedvalue'];
            $request = Helper::decryptData($encryptedValue);
            // return response()->json([
            //     'message' => 'decrpt',
            //     'data' => $request,
            // ], 200);


            Log::info('cURL Response:', $request);   // Extract necessary data from decrypted response


            // [2025-03-11 09:35:14] local.INFO: cURL Response: {"userid":93,"verifytoken":"testuniconnact","caption":"","images":["image_1741685710507.jpg","image_1741685710509.jpg"],"images_url":["https://imagedelivery.net/9CJSJgCPxHydntG34GsXFg/e52900a6-2ea8-4280-5f19-31fcfd127500/public","https://imagedelivery.net/9CJSJgCPxHydntG34GsXFg/8424c2a3-fab8-454f-fa3e-63025203f800/public"],"post_type":"media","url":""} 


            $userid = $request['userid'] ?? null;
            $verifytoken = $request['verifytoken'] ?? null;
            $caption = $request['caption'] ?? null;
            $post_type = $request['post_type'] ?? null;
            $url = $request['url'] ?? null;
            $images = $request['images'] ?? []; // Ensure images exist
            $cloud_flare_url = $request['images_url'] ?? []; // Ensure images exist

            // Find user by `userid`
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

            // Create a new post
            $posts = Post::create([
                'caption' => $caption,
                'user_id' => $userid,
                'url' => $url,
                'post_type' => $post_type,
            ]);

            // Fetch users who saved this post creator
            $savedPostUsers = SavedPost::where('post_user_id', $userid)->get();

            if ($savedPostUsers->isNotEmpty()) {
                foreach ($savedPostUsers as $savedPost) {
                    $student = User::find($savedPost->user_id); // Get the actual user

                    if ($student) {
                        $message = "{$student->user_name} created a new post! Check it out!";

                        Notification::create([
                            'sender_id' => $userid,
                            'message' => $message,
                        ]);

                        // Send push notification
                        Helper::sendPushNotification($student->fcm_token, "New Post", $message);
                    }
                }
            }


            // Save images
            foreach ($images as $key => $imageName) {
                $Postimage = new Postimages();
                $Postimage->post_id = $posts->id;
                $Postimage->images = $imageName; // Store image name
                $Postimage->cloud_flare_url = $cloud_flare_urls[$key] ?? null; // Handle missing URLs
                $Postimage->save();
            }



            return response()->json([
                'status' => 'success',
                'message' => 'Post created successfully.',
                'data' => $posts
            ], 200);
        } catch (Exception $e) {
            // Log the exception message for debugging purposes
            Log::error('Error creating post: ' . $e->getMessage());

            // Return a generic error response
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }





    public function viewpost(Request $request)
    {



        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_type = $request['post_type'] ?? null;
        $user_role = $request['user_role'] ?? null;
        $page_request = $request['page_request'] ?? null;
        $per_page = 10; // Number of records per page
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


            $hiddenPostIds = Hidepost::where('user_id', $userid)->pluck('post_id'); // Get list of hidden post IDs
            // if ($post_type) {
            //     $post = Post::with(['postimages', 'user'])
            //         ->where('post_type', $post_type)
            //         ->whereNotIn('id', $hiddenPostIds) // Exclude hidden posts
            //         ->orderBy('created_at', 'desc') // Show latest posts first
            //         ->get();
            // } else if ($user_role) {
            //     $post = Post::with(['postimages', 'user'])

            //         ->whereHas('user', function ($query) use ($user_role) {
            //             $query->where('role', $user_role);
            //         })
            //         ->whereNotIn('id', $hiddenPostIds) // Exclude hidden posts
            //         ->orderBy('created_at', 'desc') // Show latest posts first
            //         ->get();
            // } else {
            //     $post = Post::with(['postimages', 'user'])

            //         ->whereNotIn('id', $hiddenPostIds) // Exclude hidden posts
            //         ->orderBy('created_at', 'desc') // Show latest posts first
            //         ->get();
            // }



            // foreach ($post as $posts) {
            //     $userId = $userid; // Get the logged-in user ID
            //     // Check if the post is saved by the logged-in user
            //     $posts->saved_post = $posts->savedByUsers()->where('user_id', $userId)->exists() ? 1 : 0;
            // }


            $postQuery = Post::with([
                    'postimages', 
                    'user',
                    'comments.sender',    // Load comments with sender
                    'comments.receiver',  // Load comments with receiver
                    'comments.replies'   // Load replies for each comment
                ])->where('is_deleted', 0)
                ->whereHas('user', fn($q) => $q->where('university_name', $university))
                ->whereNotIn('id', $hiddenPostIds)
                ->orderBy('created_at', 'desc');

            if ($post_type) {
                $postQuery->where('post_type', $post_type);
            }

            if ($user_role) {
                $postQuery->whereHas('user', fn($q) => $q->where('role', $user_role));
            }

            // $posts = $postQuery->get(); 

            // Apply pagination


            if ($page_request === null) {
                $posts = $postQuery->get();
            } else {
                $posts = $postQuery->skip(($page_request - 1) * $per_page)
                    ->take($per_page)
                    ->get();
            }
            // $posts = $postQuery->skip(($page_request - 1) * $per_page)
            //     ->take($per_page)
            //     ->get();


            // Add saved_post field for each post
            foreach ($posts as $post) {
                $post->saved_post = $post->savedByUsers()->where('user_id', $userid)->exists() ? 1 : 0;
            }

            // Return response
            if ($posts->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Posts found successfully.',
                    'data' => $posts,
                    'current_page' => $page_request,
                    'per_page' => $per_page
                ], 200);
            }
            // ngrok http http://127.0.0.1:8000/
            return response()->json([
                'status' => 'false',
                'message' => 'No posts found.',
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

















    public function savepost(Request $request)
    {


        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_id = $request['post_id'] ?? null;
        $post_user_id = $request['post_user_id'] ?? null;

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
            // Check if the user already saved the post

            $exists = SavedPost::where('user_id', $userid)
                ->where('post_id', $post_id)
                ->first();

            if ($exists) {
                // If post is already saved, unsave it (delete)
                $exists->delete();
                return response()->json(['status' => 'success', 'message' => 'Post unsaved successfully'], 200);
            }

            // If post is not saved, save it
            $savedPost = SavedPost::create([
                'user_id' => $userid,
                'post_id' => $post_id,
                'post_user_id' => $post_user_id,
            ]);


            if ($savedPost) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Post saved successfully.',
                    'data' => $savedPost,
                ], 200);
            }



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

    // $page_request = $request['page_request'] ?? null;
    // $per_page = 10; // Number of records per page

    // if ($page_request === null) {
    //     $posts = $postQuery->get();
    // } else {
    //     $posts = $postQuery->skip(($page_request - 1) * $per_page)
    //         ->take($per_page)
    //         ->get();
    // }

    public function showsavepost(Request $request)
    {




        // $encryptedValue = $request->input('value'); // Encrypted email and password
        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);
        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_type = $request['post_type'] ?? null;
        $page_request = $request['page_request'] ?? null;
        $per_page = 10; // Number of records per page

        $hiddenPostIds = Hideaccount::where('user_id', $userid)
            ->pluck('account_id')
            ->toArray();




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


            // If 'post_type' exists, filter posts by this type
$savePost = SavedPost::with([
        'post.postimages',
        'post.user',
        'post.comments.sender',
        'post.comments.receiver',
        'post.comments.replies'
    ])
    ->where('user_id', $userid)
    ->whereHas('post', function ($query) use ($post_type, $hiddenPostIds) {
        $query->where('post_type', $post_type)
              ->where('is_deleted', 0)
              ->whereNotIn('id', $hiddenPostIds); // Exclude hidden posts
    })
    ->orderBy('created_at', 'desc');



            if ($page_request === null) {
                $posts = $savePost->get();
            } else {
                $posts = $savePost->skip(($page_request - 1) * $per_page)
                    ->take($per_page)
                    ->get();
            }





            if ($posts->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'savePost Find successfully.',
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





    public function mypost(Request $request)
    {



        $encryptedValue = $request['encryptedvalue'];
        $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_type = $request['post_type'] ?? null;
        $page_request = $request['page_request'] ?? null;
        $per_page = 12; // Number of records per page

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



            // If 'post_type' exists, filter posts by this type
            $post = Post::with(['postimages', 'user'])->where('post_type', $post_type)->where('user_id', $userid)->where('is_deleted', 0)->orderBy('created_at', 'desc');


            if ($page_request === null) {
                $posts = $post->get();
            } else {
                $posts = $post->skip(($page_request - 1) * $per_page)
                    ->take($per_page)
                    ->get();
            }


            if ($posts->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Post Find sucessfuly.',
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







    public function myposttest(Request $request)
    {



        // $encryptedValue = $request['encryptedvalue'];
        // $request = Helper::decryptData($encryptedValue);

        // Extract necessary data from the decrypted data
        $userid = $request['userid'] ?? null;
        $verifytoken = $request['verifytoken'] ?? null;
        $post_type = $request['post_type'] ?? null;
        $page_request = $request['page_request'] ?? null;
        $per_page = 1; // Number of records per page

        try {


            // Find the user by userid 
            $user = User::find($userid);
            // return $request;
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



            // If 'post_type' exists, filter posts by this type
            $post = Post::with(['postimages', 'user'])->where('post_type', $post_type)->where('user_id', $userid)->orderBy('created_at', 'desc');


            if ($page_request === null) {
                $posts = $post->get();
            } else {
                $posts = $post->skip(($page_request - 1) * $per_page)
                    ->take($per_page)
                    ->get();
            }


            if ($posts->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Post Find sucessfuly.',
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

    public function deletepost(Request $request)
    {
        // Log the incoming encrypted value
        Log::info('deletepost: Incoming encryptedValue: ' . $request['encryptedvalue']);

        $encryptedValue = $request['encryptedvalue'];
        $requestdata = Helper::decryptData($encryptedValue);

        // Log the decrypted request data
        Log::info('deletepost: Decrypted requestData: ' . json_encode($requestdata));

        $userid = $requestdata['userid'] ?? null;
        $verifytoken = $requestdata['verifytoken'] ?? null;
        $post_id = $requestdata['post_id'] ?? null;

        // Log extracted variables
        Log::info('deletepost: Extracted - UserID: ' . $userid . ', VerifyToken: ' . $verifytoken . ', PostID: ' . $post_id);

        try {
            // Find the user
            $user = User::find($userid);
            if (!$user) {
                Log::info('deletepost: User not found for UserID: ' . $userid);
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.'
                ], 200);
            }
            // Log user found
            Log::info('deletepost: User found: ' . $user->id);


            // Check token
            if ($user->verifytoken !== $verifytoken) {
                Log::info('deletepost: Invalid token for UserID: ' . $userid . '. Provided token: ' . $verifytoken . ', User token: ' . $user->verifytoken);
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200);
            }
            Log::info('deletepost: Token verified for UserID: ' . $userid);


            // Check if post exists and belongs to user
            $post = Post::where('id', $post_id)->where('user_id', $userid)->first();
            if (!$post) {
                Log::info('deletepost: Post not found or does not belong to user. PostID: ' . $post_id . ', UserID: ' . $userid);
                return response()->json([
                    'status' => 'false',
                    'message' => 'Post not found.'
                ], 200);
            }
            // Log post found
            Log::info('deletepost: Post found: ' . $post->id . ' for UserID: ' . $userid);


            // Soft delete by setting is_deleted = 1
            $post->is_deleted = 1;
            $post->save();
            log::info('deletepost: Post soft deleted: ' . $post_id);

            DB::table('notifications')
                ->where('post_id', $post_id)
                ->delete();
            Log::info('deletepost: Notifications deleted for PostID: ' . $post_id);

            return response()->json([
                'status' => 'success',
                'message' => 'Post deleted successfully.'
            ], 200);

        } catch (Exception $e) {
            Log::error('deletepost: Error deleting post: ' . $e->getMessage() . ' for UserID: ' . $userid . ', PostID: ' . $post_id);

            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
    public function deletepost_old(Request $request)
    {
        $encryptedValue = $request['encryptedvalue'];
        $requestdata = Helper::decryptData($encryptedValue);
    
        $userid = $requestdata['userid'] ?? null;
        $verifytoken = $requestdata['verifytoken'] ?? null;
        $post_id = $requestdata['post_id'] ?? null;
    
        try {
            // Find the user
            $user = User::find($userid);
            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'User not found.'
                ], 200);
            }
    
            // Check token
            if ($user->verifytoken !== $verifytoken) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid token.'
                ], 200);
            }
    
            // Check if post exists and belongs to user
            $post = Post::where('id', $post_id)->where('user_id', $userid)->first();
            if (!$post) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Post not found.'
                ], 200);
            }
    
            // Soft delete by setting is_deleted = 1
            $post->is_deleted = 1;
            $post->save();

         DB::table('notifications')
            ->where('post_id', $post_id)
            ->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Post deleted successfully.'
            ], 200);
    
        } catch (Exception $e) {
            Log::error('Error deleting post: ' . $e->getMessage());
    
            return response()->json([
                'status' => 'false',
                'message' => 'An error occurred. Please try again later.'
            ], 200);
        }
    }
    


}
