<?php

namespace App\Http\Controllers;

use App\Models\{Student, Subject, SubjectItem, Score};

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalSubjects = Subject::count();
        $totalItems = SubjectItem::count();
        $totalScores = Score::count();

        return view('dashboard.index', compact('totalStudents', 'totalSubjects', 'totalItems', 'totalScores'));
    }
}
