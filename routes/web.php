<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;

// Route::get('/', function () {
//     return view('pages.auth.sign-in');
// });

// Route::post('/signin', [AuthController::class, 'signin'])->name('user-login');
// Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');

/* Guest Routes (only for not logged-in users) */
Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return view('pages.auth.sign-in');
    })->name('login');

    Route::post('/signin', [AuthController::class, 'signin'])->name('user-login');


});

Route::get('student-registration', [StudentController::class, 'studentRegistration']);

Route::prefix('application')->name('application.')->group(function () {

    // Show the multi-step HTML form
    Route::get('/', [StudentController::class, 'studentRegistration'])
        ->name('student-registration');

    // Step 1 – Application + Contact details (AJAX)
    Route::post('/step/contact', [StudentController::class, 'storeContact'])
        ->name('step.contact');

    // Step 2 – Personal details (AJAX)
    Route::post('/step/personal', [StudentController::class, 'storePersonal'])
        ->name('step.personal');

    // Step 3 – Education & Marks (AJAX)
    Route::post('/step/education', [StudentController::class, 'storeEducation'])
        ->name('step.education');

    // Step 4 – Declaration (AJAX)
    Route::post('/step/declaration', [StudentController::class, 'storeDeclaration'])
        ->name('step.declaration');

    // Step 5 – Document uploads + Final submit (AJAX)
    Route::post('/step/documents', [StudentController::class, 'storeDocuments'])
        ->name('step.documents');

    // Final submit — triggers mail & returns reference no.
    Route::post('/submit', [StudentController::class, 'submit'])
        ->name('submit');

    // Success page (redirect after submit)
    Route::get('/success/{referenceNo}', [StudentController::class, 'success'])
        ->name('success');
});

/* Auth Routes (only for logged-in users) */
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('/admin/applications')->name('admin.applications.')->middleware(['auth'])->group(function () {

    Route::get('/', [StudentController::class, 'index'])
        ->name('index');

    Route::get('/{application}', [StudentController::class, 'show'])
        ->name('show');

    Route::patch('/{application}/status', [StudentController::class, 'updateStatus'])
        ->name('update-status');

    Route::delete('/{application}', [StudentController::class, 'destroy'])
        ->name('destroy');
});

    Route::get('/online-registered-students', [StudentController::class, 'onlineRegisteredStudents']);

});

// Route::get('{any}',[DashboardController::class, 'index'])->where('any', '.*'); // Catch-all route for the dashboard.