<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;


Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/students', [StudentController::class, 'index'])->name('students');
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers');
Route::get('/courses', [CourseController::class, 'index'])->name('courses');


