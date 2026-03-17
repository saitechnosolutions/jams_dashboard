<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EventController;

Route::get('/getCourses', [CourseController::class, 'getCourseDetails']);
Route::get('/getEvents', [EventController::class, 'getEventDetails']);
// Route::get('/getEvents', [EventController::class, 'getEventDetails']);
