<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\LeadCaptureController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OrganizationStaffController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\TestimonialController;
use App\Models\Recruiter;
use Illuminate\Support\Facades\Route;

Route::get('/getCourses', [CourseController::class, 'getCourseDetails']);
Route::get('/getEvents', [EventController::class, 'getEventDetails']);
Route::get('/getNews', [NewsController::class, 'getNewsDetails']);
Route::get('/getGallerys', [GalleryController::class, 'getGalleryDetails']);
Route::get('/getTestimonials', [TestimonialController::class, 'getTestimonialDetails']);
Route::get('/getPlacements', [PlacementController::class, 'getPlacementDetails']);
Route::get('/getAllIndiaPlacements', [PlacementController::class, 'getAllIndiaPlacements']);
Route::get('/getRecruitersCampusInterview', [RecruiterController::class, 'getRecruitersCampusInterview']);
Route::get('/getRecruitersPrestigeSupporter', [RecruiterController::class, 'getRecruitersPrestigeSupporter']);
Route::get('/getOrganizationStaff', [OrganizationStaffController::class, 'organizationStaff']);
Route::get('/getAnnouncements', [AnnouncementController::class, 'getAnnouncements']);
Route::get('/getAlumni', [AlumniController::class, 'getAlumni']);

Route::post('/contact', [ContactController::class, 'store']);

Route::post('/leadStore', [LeadCaptureController::class, 'store'])->name('leads.store');


// Route::get('/getEvents', [EventController::class, 'getEventDetails']);