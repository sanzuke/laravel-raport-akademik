<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('name')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis',
            'name' => 'required|string',
            'kelas' => 'nullable|string',
            'semester' => 'nullable|string',
            'tahun_ajaran' => 'nullable|string',
        ]);
        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis,'.$student->id,
            'name' => 'required|string',
        ]);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Data siswa diperbarui!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data siswa dihapus.');
    }

    public function rekap($id)
    {
        $student = Student::with(['scores.item.subject'])->findOrFail($id);
        $grouped = $student->scores->groupBy(fn($s) => $s->item->subject->name);
        return view('students.rekap', compact('student', 'grouped'));
    }

}
