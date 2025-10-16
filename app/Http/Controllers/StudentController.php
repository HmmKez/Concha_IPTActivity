<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        // Get all students with their course relation
        $students = Student::with('course')->get();

        // Pass $students to the Blade view
        return view('pages.students', compact('students'));
    }
}
