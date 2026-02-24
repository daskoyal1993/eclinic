<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Question\QuestionRepositoryInterface;

class QuestionController extends Controller
{
    public function __construct(
        private QuestionRepositoryInterface $questionRepository
    ) {}

    public function create()
        {
            $question = $this->questionRepository->getByUser(Auth::id());

            $answers = [];

            if ($question && $question->answers) {
                $answers = json_decode($question->answers, true);
            }

            return view('questions.create', compact('question', 'answers'));
        }

    public function store(Request $request)
        {
            $request->validate([
                'symptoms' => 'required|string',
                'current_medications' => 'nullable|string',
            ]);

            $question = $this->questionRepository->getByUser(Auth::id());

            $answers = [
                'symptoms' => $request->symptoms,
                'current_medications' => $request->current_medications,
                'gender' => $request->gender,
                'height_ft' => $request->height_ft,
                'height_in' => $request->height_in,
                'weight' => $request->weight,
                'goal_weight' => $request->goal_weight,
            ];

            if ($question) {

                // UPDATE existing record
                $this->questionRepository->update($question, [
                    'answers' => json_encode($answers),
                ]);

            } else {

                // CREATE first time
                $this->questionRepository->create([
                    'user_id' => Auth::id(),
                    'answers' => json_encode($answers),
                ]);
            }

            return redirect('/dashboard')
                ->with('success', 'Questions updated successfully.');
        }
}
