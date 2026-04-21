<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\CCAvenueController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OrganizationStaffController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SeafarerApplicationController;
use App\Http\Controllers\StudentApplicationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('pages.auth.sign-in');
// });

// Route::post('/signin', [AuthController::class, 'signin'])->name('user-login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');

Route::get('/otp-verification', [AuthController::class, 'otpVerificationViewPage'])->name('otpVerificationViewPage');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify-otp');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend-otp');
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
Route::get('/get-batches/{course_id}', [StudentApplicationController::class, 'getBatches']);
Route::get('/get-count/{batch_id}', [StudentApplicationController::class, 'getBatchCount']);

 Route::resource('/announcements', AnnouncementController::class);

    Route::resource('application', StudentApplicationController::class);
    Route::resource('batches', BatchController::class);
   Route::resource('alumni', AlumniController::class)
    ->parameters(['alumni' => 'alumni']);

    Route::patch('application/{application}/status', [StudentApplicationController::class, 'updateStatus'])
     ->name('application.status');



Route::get('/applications/pdf', [StudentApplicationController::class, 'exportPdf'])
    ->name('applications.pdf');
      Route::get('/applications/export', [StudentApplicationController::class, 'export']);
     Route::get('/roles', [RoleController::class, 'index'])->name('roles');
    Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/edit/{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::get('roles/{roleId}/give-permission', [RoleController::class, 'addPermissionToRole'])->name('roles.addPermissionToRole');
    Route::put('roles/{roleId}/give-permission', [RoleController::class, 'givePermissionToRole'])->name('roles.givePermissionToRole');

    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions');
    Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permissions.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');
    Route::get('/student-dashboard', [DashboardController::class, 'studentDashboard'])->name('student-dashboard');
    Route::get('/contact-submission', [ContactController::class, 'contactSubmissionDetails'])->name('contact-submission');

     Route::resource('organization-staff', OrganizationStaffController::class)
        ->names('organization-staff');

    Route::get('/student-payment-history', [StudentApplicationController::class, 'studentPaymentHistory']);

    Route::delete('gallery/{gallery}/photo', [GalleryController::class, 'deletePhoto'])
     ->name('gallery.photo.delete');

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
    Route::resource('agents', AgentController::class);
    Route::patch('agents/{agent}/toggle-status', [AgentController::class, 'toggleStatus'])
    ->name('agents.toggle-status');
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

    Route::get('/students', [UserController::class, 'getStudents'])->name('students');

});

// Route::get('{any}',[DashboardController::class, 'index'])->where('any', '.*'); // Catch-all route for the dashboard.


Route::get('/payment/{course}', [PaymentController::class, 'index'])->name('payment.page');



Route::get('/pay', [CCAvenueController::class, 'pay'])->name('ccav.pay');
Route::post('/ccav-response', [CCAvenueController::class, 'response'])->name('ccav.response');



Route::get('/seafarer-applications',
    [SeafarerApplicationController::class, 'index'])
    ->name('seafarer.index');

// 2. Create new draft (POST so browser doesn't re-submit on refresh)
Route::post('/seafarer-applications/create',
    [SeafarerApplicationController::class, 'create'])
    ->name('seafarer.create');

// 3. Show CREATE form for any step (GET) — uses create.blade.php
Route::get('/seafarer-applications/{application}/create/{step}',
    [SeafarerApplicationController::class, 'showCreate'])
    ->name('seafarer.create.step');

// 4. Show EDIT form for any step (GET) — uses edit.blade.php
Route::get('/seafarer-applications/{application}/edit/{step}',
    [SeafarerApplicationController::class, 'showEdit'])
    ->name('seafarer.edit.step');

// 5. Save step (POST) — shared by both create and edit
Route::post('/seafarer-applications/{application}/step/{step}',
    [SeafarerApplicationController::class, 'saveStep'])
    ->name('seafarer.step.save');

// 6. Detail / show page
Route::get('/seafarer-applications/{application}',
    [SeafarerApplicationController::class, 'show'])
    ->name('seafarer.show');

// 7. Admin status update
Route::patch('/seafarer-applications/{application}/status',
    [SeafarerApplicationController::class, 'updateStatus'])
    ->name('seafarer.status');

// 8. Delete
Route::delete('/seafarer-applications/{application}',
    [SeafarerApplicationController::class, 'destroy'])
    ->name('seafarer.destroy');

    Route::resource('testimonials', TestimonialController::class);

// Extra: toggle active/inactive status
Route::patch('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])
    ->name('testimonials.toggle');

Route::resource('placement', PlacementController::class);

Route::patch('placement/{placement}/toggle', [PlacementController::class, 'toggle'])
    ->name('placement.toggle');

Route::resource('recruiters', RecruiterController::class);

Route::patch('recruiters/{recruiter}/toggle', [RecruiterController::class, 'toggle'])
    ->name('recruiters.toggle');
