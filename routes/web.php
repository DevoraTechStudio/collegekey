<?php
use App\Http\Middleware\CustomLoginMiddleware;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TypeController;
use Illuminate\Support\Facades\Route;



Route::get('/test-fcm', function () {
    $deviceToken = 'dqsWvsPf8EIUtkzl7AqxbF:APA91bH6VcYWFwddhI6qGcHE67qoa-XvtKac2Z6eLv8JOGfojdGxfQ3bCs9SX3vbAHD4m4B73ntmO3Mr-zBfBHyJrB95Lq6Du-t4tAy0KrJH-5xiUV7Zfyw';
    $title = 'Test Notification';
    $body = 'This is a test message from local';

    $result = sendFirebaseMessageWithCurl($deviceToken, $title, $body);

    dd($result);
});

route::view('privacypolicy','privacypolicy');
route::view('termsandcondition','termsandcondition');

// Show login form
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');

// Process login
Route::post('login', [LoginController::class, 'login'])->name('login.post');

// Logout
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('custom.login')->group(function () {

    // Profile-related routes
    Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User-related routes
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UsersController::class, 'index'])->name('index');
        Route::get('/creat', [UsersController::class, 'creat'])->name('creat'); 
        Route::post('/store', [UsersController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UsersController::class, 'edit'])->name('edit');
        Route::delete('/{id}', [UsersController::class, 'destroy'])->name('destroy');
        Route::post('/{id}', [UsersController::class, 'update'])->name('update');
        Route::post('/{id}/disable', [UsersController::class, 'disable_user'])->name('disable_user');
    });

    // Role-related routes
    Route::prefix('role')->name('role.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('/creat', [RoleController::class, 'creat'])->name('creat'); 
        Route::post('/store', [RoleController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::delete('/{id}', [RoleController::class, 'destroy'])->name('destroy');
        Route::post('/{id}', [RoleController::class, 'update'])->name('update');
    });



      // post-related routes
      Route::prefix('post')->name('post.')->group(function () {
        Route::get('/', [PostController::class, 'index'])->name('index');
        Route::get('/creat', [PostController::class, 'creat'])->name('creat'); 
        Route::post('/store', [PostController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PostController::class, 'edit'])->name('edit');
        Route::delete('/{id}', [PostController::class, 'destroy'])->name('destroy');
        Route::post('/postimgdelete/{id}', [PostController::class, 'postimgdelete'])->name('postimgdelete');
        Route::post('/{id}', [PostController::class, 'update'])->name('update');
        
    });


    Route::prefix('type')->name('type.')->group(function () {
        Route::get('/', [TypeController::class, 'index'])->name('index');
        Route::get('/creat', [TypeController::class, 'creat'])->name('creat'); 
        Route::post('/store', [TypeController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TypeController::class, 'edit'])->name('edit');
        Route::delete('/{id}', [TypeController::class, 'destroy'])->name('destroy');
        Route::post('/{id}', [TypeController::class, 'update'])->name('update');
    });
});


 