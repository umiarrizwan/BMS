<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Auth\MemberSessionController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Auth\MemberGoogleController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Auth\MemberFacebookController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\CalendarController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Auth routes (login/register/password reset)
require __DIR__.'/auth.php';
//facbook and google login
Route::get('/member/auth/google', [MemberGoogleController::class, 'redirectToGoogle'])->name('member.google.redirect');
Route::get('/member/auth/google/callback', [MemberGoogleController::class, 'handleGoogleCallback'])->name('member.google.callback');
Route::get('/member/auth/facebook', [MemberFacebookController::class, 'redirectToFacebook'])->name('member.facebook.redirect');
Route::get('/member/auth/facebook/callback', [MemberFacebookController::class, 'handleFacebookCallback'])->name('member.facebook.callback');




// Blogs, Categories, Tags
Route::get('/', [BlogController::class, 'index']);

Route::resource('blogs', BlogController::class);
Route::resource('categories', CategoryController::class);
Route::resource('tags', TagController::class);
Route::resource('comments', CommentController::class);


// Dashboard + Profile (auth only)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// for search
Route::get('/search', [SearchController::class, 'search'])->name('search');



// Show all comments in admin panel
Route::get('/user/comments', [CommentController::class,'userIndex'])->name('user.comments');
Route::get('/user/comments/{comment}/edit', [CommentController::class,'edit'])->name('user.comments.edit');
Route::put('/user/comments/{comment}', [CommentController::class,'update'])->name('user.comments.update');
Route::delete('/user/comments/{comment}', [CommentController::class,'destroy'])->name('user.comments.destroy');


//user
Route::get('/member/login', [MemberSessionController::class, 'create'])->name('member.login');
Route::post('/member/login', [MemberSessionController::class, 'store'])->name('member.login.store');
Route::post('/member/logout', [MemberSessionController::class, 'destroy'])->name('member.logout');


//member
Route::middleware(['auth'])->group(function () {
    Route::get('/member/dashboard', [MemberController::class, 'index'])->name('member.dashboard');
});

Route::get('/member/register', [MemberController::class, 'create'])->name('member.register');
Route::post('/member/register', [MemberController::class, 'store'])->name('member.store');

// Admin dashboard
Route::group(['middleware' => ['auth', 'admin']], function() {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/comments', [CommentController::class, 'index'])->name('user.comments.index');
});

Route::prefix('admin')->middleware('auth')->group(function() {
    Route::get('users', [UserController::class, 'users'])->name('user.users.index');
    Route::get('users/create', [UserController::class, 'createUser'])->name('user.create');
    Route::post('users/store', [UserController::class, 'storeUser'])->name('user.store');
    Route::post('/user/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('user.users.assignRole');
    Route::delete('/user/users/{user}', [UserController::class,'destroyUser'])->name('user.users.destroy');
});


Route::prefix('user')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/users/create', [MemberController::class, 'create'])->name('user.users.create');
    Route::post('/users/store', [MemberController::class, 'store'])->name('user.users.store');
});





Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/notifications/read/{id}', [NotificationController::class, 'markAsRead'])->name('admin.notifications.read');
    Route::get('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('admin.notifications.markAllRead');

    // 🧹 Clear individual notification
    Route::delete('/notifications/clear/{id}', [NotificationController::class, 'clear'])->name('admin.notifications.clear');

    // 🧼 Clear all notifications
    Route::delete('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('admin.notifications.clearAll');
});


Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/calendar', [CalendarController::class, 'index'])->name('admin.calendar');
    Route::get('/admin/calendar/data', [CalendarController::class, 'getData'])->name('admin.calendar.data');
});