<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

Route::get('/mail-test', function () {
    try {
        Mail::raw('SMTP test body', function ($m) {
            $m->to('youraddress@example.com')->subject('SMTP Test');
        });
        return 'OK';
    } catch (\Throwable $e) {
        Log::error('SMTP TEST FAILED: '.$e->getMessage());
        return 'ERR: '.$e->getMessage();
    }
});

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Frontend controllers
use App\Http\Controllers\HomeController;

// Auth controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;

// Admin controllers
use App\Http\Controllers\Admin\AdminController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\ResetPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\NewsAndEventsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/





// ----------------- Public/Frontend -----------------
Route::get('/', [HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/alumni/register', [HomeController::class, 'register'])->name('alumni.register');
Route::post('/alumni/register', [HomeController::class, 'registerAlumni'])->name('alumni.register');
Route::get('/profile/view/{id}', [HomeController::class, 'profileView'])->name('profile.view')->middleware('auth');
Route::get('/profile/edit/{id}', [HomeController::class, 'profileEdit'])->name('my.profile.edit')->middleware('auth');
Route::get('/profile/{id}', [HomeController::class, 'profile'])->name('my.profile');
Route::put('/profile/{id}', [HomeController::class, 'profileUpdate'])->name('my.profile.update');
Route::post('/check/email', [HomeController::class, 'checkEmail'])->name('check.email');
Route::get('/profiles', [HomeController::class, 'moreData'])->name('profile-load-more');
Route::get('/image-crop', [HomeController::class, 'imageCrop'])->name('image.crop');
Route::post('/image-upload', [HomeController::class, 'imageUpload'])->name('image.upload');
Route::get('/news-events', [HomeController::class, 'events'])->name('news.events');
Route::get('/event/{slug}', [HomeController::class, 'eventView'])->name('event.view');
Route::get('/news-event-load-more', [HomeController::class, 'newsEventsMoreData'])->name('news.events.load.more');

// ----------------- Admin -----------------
Route::group([
    'middleware' => 'web',
    'prefix'     => config('multiauth.prefix', 'admin'),
], function () {
    // Guest-only admin routes (login & password reset)
    Route::group(['middleware' => 'guest:admin'], function () {
        Route::get('/', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/', [AdminLoginController::class, 'login'])->name('admin.login.post');

        // Password Resets
        Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('admin.password.email');
        Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('admin.password.request');
        Route::post('/password/reset', [ResetPasswordController::class, 'reset']);
        Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('admin.password.reset');
    });

    // Authenticated admin routes
    Route::group(['middleware' => 'auth:admin'], function () {
        Route::redirect('/home', '/dashboard');
        // Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.home');
        
          Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.home');
        Route::get('/manage', [DashboardController::class, 'manage'])->name('admin.manage');
        Route::get('/invite', [DashboardController::class, 'invite'])->name('admin.invite');
        Route::get('/popup', [DashboardController::class, 'popup'])->name('admin.popup.show');
        Route::post('/popup/update', [DashboardController::class, 'updatePopup'])->name('admin.popup.update');
        Route::patch('/profile/{id}', [DashboardController::class, 'profileUpdate'])->name('admin.profile.update');
        Route::post('/send/invite', [DashboardController::class, 'sendInvite'])->name('admin.send.invite');
        Route::get('/user/profile/{id}', [DashboardController::class, 'profileView'])->name('admin.user.profile.view');

        // Logout
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

        // Admin management (register/edit/delete/update admins)
        Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('admin.register');
        Route::post('/register', [RegisterController::class, 'register']);
        Route::get('/{admin}/edit', [RegisterController::class, 'edit'])->name('admin.edit');
        Route::delete('/{admin}', [RegisterController::class, 'destroy'])->name('admin.delete');
        Route::patch('/{admin}', [RegisterController::class, 'update'])->name('admin.update');

        // Admin Lists
        Route::get('/show', [AdminController::class, 'show'])->name('admin.show');

        // Admin Roles
        Route::post('/{admin}/role/{role}', [AdminRoleController::class, 'attach'])->name('admin.attach.roles');
        Route::delete('/{admin}/role/{role}', [AdminRoleController::class, 'detach']);

        // Roles
        Route::get('/roles', [RoleController::class, 'index'])->name('admin.roles');
        Route::get('/role/create', [RoleController::class, 'create'])->name('admin.role.create');
        Route::post('/role/store', [RoleController::class, 'store'])->name('admin.role.store');
        Route::delete('/role/{role}', [RoleController::class, 'destroy'])->name('admin.role.delete');
        Route::get('/role/{role}/edit', [RoleController::class, 'edit'])->name('admin.role.edit');
        Route::patch('/role/{role}', [RoleController::class, 'update'])->name('admin.role.update');

        // News and Events
        Route::get('/events', [NewsAndEventsController::class, 'index'])->name('admin.events');
        Route::get('/events/create', [NewsAndEventsController::class, 'create'])->name('admin.events.create');
        Route::post('/events/store', [NewsAndEventsController::class, 'store'])->name('admin.events.store');
        Route::get('/events/{event}', [NewsAndEventsController::class, 'show'])->name('admin.events.show');
        Route::delete('/events/{event}', [NewsAndEventsController::class, 'destroy'])->name('admin.events.delete');
        Route::get('/events/{events}/edit', [NewsAndEventsController::class, 'edit'])->name('admin.events.edit');
        Route::patch('/events/{events}', [NewsAndEventsController::class, 'update'])->name('admin.events.update');
    });
});



