<?php

namespace App\Http\Controllers;

use App\Models\{Student, Subject, Score};
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::with('items')->orderBy('name')->get();
        
        // ambil semua nilai (untuk tabel bawah)
        $scores = Score::with(['student', 'aspect.subject'])
            ->orderByDesc('id')
            ->get();

        return view('scores.input', compact('students', 'subjects', 'scores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'subject_item_id' => 'required|exists:subject_items,id',
            // 'subject_item_aspect_id' mungkin tidak dikirim jika item punya beberapa aspek
        ]);

        $studentId = $request->student_id;
        $itemId = $request->subject_item_id;

        // jika form mengirim array 'aspects' => [aspect_id => value, ...]
        if ($request->has('aspects') && is_array($request->aspects) && count($request->aspects)) {
            foreach ($request->aspects as $aspectId => $value) {
                // simpan atau update per aspek
                \App\Models\Score::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'subject_item_id' => $itemId,
                        'subject_item_aspect_id' => $aspectId
                    ],
                    ['value' => $value]
                );
            }
        } else {
            // tidak ada aspek → harapkan input 'value'
            $request->validate(['value' => 'required|numeric|min:0|max:100']);
            \App\Models\Score::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_item_id' => $itemId,
                    'subject_item_aspect_id' => null
                ],
                ['value' => $request->value]
            );
        }

        return redirect()->back()->with('success','Nilai berhasil disimpan!');
    }


    public function updateInline(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:scores,id',
            'value' => 'required|numeric|min:0|max:100',
        ]);

        $score = \App\Models\Score::find($request->id);
        $score->update(['value' => $request->value]);

        return response()->json(['success' => true]);
    }
}
