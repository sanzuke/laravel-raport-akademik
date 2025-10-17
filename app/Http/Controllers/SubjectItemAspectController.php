<?php

namespace App\Http\Controllers;

use App\Models\SubjectItem;
use App\Models\SubjectItemAspect;
use Illuminate\Http\Request;

class SubjectItemAspectController extends Controller
{
    public function index()
    {
        $aspects = SubjectItemAspect::with('item.subject')->orderBy('id', 'desc')->get();
        return view('subject_item_aspects.index', compact('aspects'));
    }

    public function create()
    {
        $items = SubjectItem::with('subject')->orderBy('subject_id')->get();
        return view('subject_item_aspects.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_item_id' => 'required|exists:subject_items,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        SubjectItemAspect::create($request->all());
        return redirect()->route('subject-item-aspects.index')->with('success', 'Aspek berhasil ditambahkan.');
    }

    public function edit(SubjectItemAspect $subjectItemAspect)
    {
        $items = SubjectItem::with('subject')->orderBy('subject_id')->get();
        return view('subject_item_aspects.edit', compact('subjectItemAspect', 'items'));
    }

    public function update(Request $request, SubjectItemAspect $subjectItemAspect)
    {
        $request->validate([
            'subject_item_id' => 'required|exists:subject_items,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $subjectItemAspect->update($request->all());
        return redirect()->route('subject-item-aspects.index')->with('success', 'Aspek berhasil diperbarui.');
    }

    public function destroy(SubjectItemAspect $subjectItemAspect)
    {
        $subjectItemAspect->delete();
        return redirect()->route('subject-item-aspects.index')->with('success', 'Aspek berhasil dihapus.');
    }

    // 🔹 Endpoint AJAX (sudah dipakai di form input nilai)
    public function getByItem($id)
    {
        $aspects = SubjectItemAspect::where('subject_item_id', $id)->get();
        return response()->json($aspects);
    }
}
