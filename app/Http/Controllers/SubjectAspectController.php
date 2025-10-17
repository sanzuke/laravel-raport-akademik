<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubjectAspect;
use Illuminate\Http\Request;

class SubjectAspectController extends Controller
{
    public function index()
    {
        $aspects = SubjectAspect::with('subject')->get();
        return view('subject_aspects.index', compact('aspects'));
    }

    public function create()
    {
        $subjects = Subject::all();
        return view('subject_aspects.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required',
            'name' => 'required|string|max:100',
        ]);

        SubjectAspect::create($request->all());
        return redirect()->route('subject-aspects.index')->with('success', 'Aspek berhasil ditambahkan!');
    }

    public function edit(SubjectAspect $subjectAspect)
    {
        $subjects = Subject::all();
        return view('subject_aspects.edit', compact('subjectAspect', 'subjects'));
    }

    public function update(Request $request, SubjectAspect $subjectAspect)
    {
        $request->validate([
            'subject_id' => 'required',
            'name' => 'required|string|max:100',
        ]);

        $subjectAspect->update($request->all());
        return redirect()->route('subject-aspects.index')->with('success', 'Aspek berhasil diperbarui!');
    }

    public function destroy(SubjectAspect $subjectAspect)
    {
        $subjectAspect->delete();
        return redirect()->route('subject-aspects.index')->with('success', 'Aspek berhasil dihapus!');
    }

    public function getBySubject($id)
    {
        $aspects = \App\Models\SubjectAspect::where('subject_id', $id)->get();
        return response()->json($aspects);
    }

}
