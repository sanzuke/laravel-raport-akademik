<?php

namespace App\Http\Controllers;
use App\Models\Student;
use PDF; // jika pakai barryvdh/laravel-dompdf
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    public function show($studentId) {
        $student = Student::with(['scores.item.subject','characterAssessments.character'])->findOrFail($studentId);
        return view('reports.show', compact('student'));
    }

    public function pdf($studentId) {
        $student = Student::with(['scores.item.subject','characterAssessments.character'])->findOrFail($studentId);
        $pdf = PDF::loadView('reports.pdf', compact('student'))->setPaper('a4','portrait');
        return $pdf->download("raport_{$student->nis}.pdf");
    }
}
