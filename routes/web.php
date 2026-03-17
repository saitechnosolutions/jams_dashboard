<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StudentApplicationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('pages.auth.sign-in');
// });

// Route::post('/signin', [AuthController::class, 'signin'])->name('user-login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');

/* Guest Routes (only for not logged-in users) */
Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return view('pages.auth.sign-in');
    })->name('login');

    Route::get('/register', function () {
        return view('pages.auth.register');
    })->name('register');

    Route::post('/signin', [AuthController::class, 'signin'])->name('user-login');
    Route::post('/singup', [AuthController::class, 'signup'])->name('user-register');


});

// Route::get('student-registration', [StudentController::class, 'studentRegistration']);



/* Auth Routes (only for logged-in users) */
Route::middleware('auth')->group(function () {

// Route::get('/student-dashboard', [DashboardController::class, 'studentDashboard'])->name('student-dashboard');
Route::get('/student-courses', [StudentController::class, 'studentCourses'])->name('student-courses');
Route::post('/payment-store', [StudentController::class, 'storePayment'])->name('payment-store');

    Route::resource('application', StudentApplicationController::class);

    Route::patch('application/{application}/status', [StudentApplicationController::class, 'updateStatus'])
     ->name('application.status');

     Route::get('/roles', [RoleController::class, 'index'])->name('roles');
    Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/edit/{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::get('roles/{roleId}/give-permission', [RoleController::class, 'addPermissionToRole'])->name('roles.addPermissionToRole');
    Route::put('roles/{roleId}/give-permission', [RoleController::class, 'givePermissionToRole'])->name('roles.givePermissionToRole');

    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions');
    Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permissions.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');
    Route::get('/student-dashboard', [DashboardController::class, 'studentDashboard'])->name('student-dashboard');

});




Route::middleware(['web', 'auth'])->name('admin.')->group(function () {

    // Standard resource routes (index, create, store, show, edit, update, destroy)
    Route::resource('courses', CourseController::class);

      Route::delete('courses/{course}/ebrochure', [CourseController::class, 'removeEbrochure'])
        ->name('courses.ebrochure.remove');

});

Route::resource('events', EventController::class);
Route::delete('events/{event}/gallery-image', [EventController::class, 'deleteGalleryImage'])
    ->name('events.gallery.delete');

Route::resource('gallery', GalleryController::class);

Route::patch('gallery/{gallery}/toggle', [GalleryController::class, 'toggleActive'])
     ->name('gallery.toggle');

Route::resource('news', NewsController::class);
Route::delete('news/{news}/image', [NewsController::class, 'deleteImage'])->name('news.image.delete');

Route::middleware(['auth'])->prefix('student')->name('student.')->group(function () {
    Route::get('/student-dashboard', [DashboardController::class, 'studentDashboard'])->name('student-dashboard');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/admin-dashboard', [DashboardController::class, 'adminDashboard'])->name('admin-dashboard');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Roles CRUD
    Route::resource('roles', RoleController::class)->names('roles');

    // Permissions CRUD + bulk create
    Route::resource('permissions', PermissionController::class)
         ->except(['show'])
         ->names('permissions');
    Route::post('permissions/bulk', [PermissionController::class, 'bulkStore'])
         ->name('permissions.bulk');

    // Assign Roles to Users
    Route::prefix('users/roles')->name('users.roles.')->group(function () {
        Route::get('/',           [UserRoleController::class, 'index'])->name('index');
        Route::get('{user}/edit', [UserRoleController::class, 'edit'])->name('edit');
        Route::put('{user}',      [UserRoleController::class, 'update'])->name('update');
    });

});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
});

// Route::get('{any}',[DashboardController::class, 'index'])->where('any', '.*'); // Catch-all route for the dashboard.


Route::get('/payment/{course}', [PaymentController::class, 'index'])->name('payment.page');

Route::post('/ccavenue/pay', [PaymentController::class, 'pay'])->name('ccavenue.pay');

Route::post('/ccavenue/success', [PaymentController::class, 'success'])->name('ccavenue.success');
Route::post('/ccavenue/cancel', [PaymentController::class, 'cancel'])->name('ccavenue.cancel');