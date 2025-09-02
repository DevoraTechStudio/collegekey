<?php
use App\Http\Middleware\EncryptResponseMiddleware;
use App\Http\Middleware\DecryptRequest;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserrolesController;
use App\Http\Controllers\API\SignupController;
use App\Http\Controllers\API\PostsController;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\API\HideController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\NotificationsController;
use App\Http\Controllers\API\EmailverfiyController;
use App\Http\Controllers\API\ClubbusinessController;
use Symfony\Component\HttpKernel\Profiler\Profile;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\AppointmentController;


/*
|--------------------------------------------------------------------------
| API Routes 
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::middleware('decrypt.api')->group(function () {
Route::post('/userrole', [UserrolesController::class, 'index'])->name('index'); 
Route::post('/signup', [SignupController::class, 'index'])->name('index'); 
Route::post('/signin', [SignupController::class, 'signin'])->name('signin'); 
// routes/api.php
Route::post('/deleteuser', [SignupController::class, 'deleteAccount'])->name('delete');

Route::post('/logout', [SignupController::class, 'logout'])->name('logout');
Route::post('/emailverfiy', action: [SignupController::class, 'emailverfiy'])->name('emailverfiy'); 
Route::post('/verfiyotp', action: [SignupController::class, 'verfiyotp'])->name('verfiyotp'); 
Route::post('/updatepassword', action: [SignupController::class, 'updatepassword'])->name('updatepassword'); 
Route::post('/editprofile', action: [ProfileController::class, 'editprofile'])->name('editprofile'); 
Route::post('/navigationprofile', action: [ProfileController::class, 'navigationprofile'])->name('navigationprofile'); 
Route::post('/changepassword', action: [ProfileController::class, 'changepassword'])->name('changepassword'); 

Route::post('/viewpost', [PostsController::class, 'viewpost'])->name('viewpost'); 
Route::post('/mypost', [PostsController::class, 'mypost'])->name('mypost'); 
// Route::post('/viewpost', [PostsController::class, 'viewpost'])->middleware('auth')->name('viewpost');

Route::post('/addpost', [PostsController::class, 'addpost'])->name('addpost'); 
Route::post('/savepost', [PostsController::class, 'savepost'])->name('savepost'); 
Route::post('/deletepost', [PostsController::class, 'deletepost'])->name('deletepost'); 
Route::post('/showsavepost', [PostsController::class, 'showsavepost'])->name('showsavepost'); 
Route::post('/hidepost', [HideController::class, 'hidepost'])->name('hidepost'); 
Route::post('/hideaccount', [HideController::class, 'hideaccount'])->name('hideaccount'); 
// Route::post('/hideaccount', [HideController::class, 'hideaccount'])->name('hideaccount'); 
Route::post('/showhideaccount', [HideController::class, 'showhideaccount'])->name('showhideaccount'); 
Route::post('/undo', [HideController::class, 'undo'])->name('undo'); 

Route::post('/searchuser', [SearchController::class, 'searchuser'])->name('searchuser'); 
Route::post('/filterpost', [SearchController::class, 'filterpost'])->name('filterpost'); 
Route::post('/getuserpostsbyrole', [SearchController::class, 'getUserPostsByRole'])->name('getUserPostsByRole'); 
Route::post('/verfiycollage', action: [EmailverfiyController::class, 'verfiycollage'])->name('verfiycollage'); 
Route::post('/getWebsiteTitle', action: [EmailverfiyController::class, 'getWebsiteTitle'])->name('getWebsiteTitle'); 

Route::post('/comments', [CommentController::class, 'store']);
Route::post('/getcomments', [CommentController::class, 'getcomments']);
Route::post('/notifications', [NotificationsController::class, 'notifications']);
Route::post('/unreadnotifications', [NotificationsController::class, 'unreadNotifications']);
Route::post('/marknotificationsasread', [NotificationsController::class, 'markNotificationsAsRead']);
Route::post('/clubbusinesstype', [ClubbusinessController::class, 'clubbusinesstype']);
Route::post('/searchpostontype', [ClubbusinessController::class, 'searchpostontype']);

Route::post('/sendmessage', [ChatController::class, 'sendmessage']);
Route::post('/messagefetch', [ChatController::class, 'messagefetch']);
Route::post('/messageread', [ChatController::class, 'messageread']);
Route::post('/chatlist', [ChatController::class, 'chatlist']);
Route::post('/getgroup', [ChatController::class, 'getgroup']);
Route::post('/chatlistx', [ChatController::class, 'chatlistx']);

// });

//Get Users By University
Route::post('/getusers', [ChatController::class, 'getusers']);
Route::post('/creategroup', [ChatController::class, 'creategroup']);
Route::post('/editgroup', [ChatController::class, 'editgroup']);
Route::post('/deletegroup', [ChatController::class, 'deletegroup']);
Route::post('/exitgroup', [ChatController::class, 'exitgroup']);

//Product
Route::post('/addproduct', [ProductController::class, 'addproduct'])->name('addproduct'); 
Route::post('/editproduct', [ProductController::class, 'editproduct'])->name('editproduct'); 
Route::post('/showproduct', [ProductController::class, 'showproduct'])->name('showproduct');
Route::post('/deleteproduct', [ProductController::class, 'deleteproduct'])->name('deleteproduct');



//Product Category
Route::post('/addproductcat', [ProductController::class, 'addproductcat'])->name('addproductcat'); 
Route::post('/saveproductcat', [ProductController::class, 'saveproductcat'])->name('saveproductcat'); 
Route::post('/showsaveproductcat', [ProductController::class, 'showsaveproductcat'])->name('showsaveproductcat');


//WorkService
Route::post('/addservice', [AppointmentController::class, 'addservice'])->name('addservice'); 
Route::post('/showservice', [AppointmentController::class, 'showservice'])->name('showservice');

//Appointment
Route::post('/addappointment', [AppointmentController::class, 'addappointment'])->name('addappointment'); 
Route::post('/editappointment', [AppointmentController::class, 'editappointment'])->name('editappointment'); 
Route::post('/showappointment', [AppointmentController::class, 'showappointment'])->name('showappointment');
Route::post('/deleteappointment', [AppointmentController::class, 'deleteappointment'])->name('deleteappointment');