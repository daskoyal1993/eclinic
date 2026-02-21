<?php

namespace App\Http\Controllers;
use App\Models\Question;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index() {
    $questions = Question::where('status','pending')->latest()->get();
    return view('doctor.questions', compact('questions'));
    }
    public function show($id) {
    $question = Question::findOrFail($id);
    return view('doctor.show', compact('question'));
    }

    // Doctor adds prescription
    public function prescribe(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        $question->update([
            'status' => 'reviewed',
        ]);

        // We will create prescription table next
        return redirect('/doctor/questions')
                ->with('success', 'Prescription added successfully.');
    }
}
