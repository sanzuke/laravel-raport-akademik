<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubjectItem;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('items')->orderBy('name')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'group' => 'nullable|string|max:255'
        ]);
        Subject::create($request->only('name','group'));
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'group' => 'nullable|string|max:255'
        ]);
        $subject->update($request->only('name','group'));
        return redirect()->route('subjects.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran dihapus.');
    }

    public function show(Subject $subject)
    {
        $items = $subject->items;
        return view('subjects.items', compact('subject','items'));
    }

    // Tambah item (uraian)
    public function storeItem(Request $request, $subjectId)
    {
        $request->validate(['title'=>'required|string|max:255']);
        SubjectItem::create([
            'subject_id'=>$subjectId,
            'title'=>$request->title,
            'description'=>$request->description
        ]);
        return back()->with('success','Uraian berhasil ditambahkan!');
    }

    public function destroyItem($id)
    {
        $item = SubjectItem::findOrFail($id);
        $item->delete();
        return back()->with('success','Uraian dihapus.');
    }

    public function getItems($subjectId)
    {
        $items = \App\Models\SubjectItem::where('subject_id', $subjectId)->with('aspects')->get();
        return response()->json($items);
    }

}

