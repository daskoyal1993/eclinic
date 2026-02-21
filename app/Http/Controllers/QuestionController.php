<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function create() {
        return view('questions.create');
    }

    public function store(Request $request) {
                $request->validate([
                        'symptoms' => 'required|string',
                        'current_medications' => 'nullable|string',
                        'description' => 'nullable|string',
                ]);

                Question::create([
                    'user_id' => Auth::id(),
                    'symptoms' => $request->symptoms,
                    'current_medications' => $request->current_medications,
                    'description' => $request->description,
                ]);
                return redirect('/dashboard')->with('success', 'Questions submitted successfully.');
    }
}
