<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Question\QuestionRepositoryInterface;
use App\Http\Requests\QuestionUpdateRequest;
use Illuminate\Support\Facades\Log;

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
                $answers = $question->answers;
            }

            return view('questions.create', compact('question', 'answers'));
        }

    public function store(QuestionUpdateRequest $request)
        {
            $question = $this->questionRepository->getByUser(Auth::id());

            // $answers = [
            //     'symptoms' => $request->symptoms,
            //     'current_medications' => $request->current_medications,
            //     'gender' => $request->gender,
            //     'height_ft' => $request->height_ft,
            //     'height_in' => $request->height_in,
            //     'weight' => $request->weight,
            //     'goal_weight' => $request->goal_weight,
            // ];
            // take only validated data
            $answers = $request->validated();

            if ($question) {
                // UPDATE existing record
                $this->questionRepository->update($question, [
                    //'answers' => json_encode($answers),
                    'answers' => $answers,
                ]);

            } else {

                // CREATE first time
                $this->questionRepository->create([
                    'user_id' => Auth::id(),
                    //'answers' => json_encode($answers),
                    'answers' => $answers,
                ]);
            }
            //..track logs..
            Log::info('Question updated', [
                'user_id' => Auth::id(),
                'question_id' => $question->id
            ]);
            return redirect('/dashboard')
                ->with('success', 'Questions updated successfully.');
    }

    public function myQuestions()
    {
        $questions = $this->questionRepository->getByUserAllQuestion(Auth::id());

        return view('questions.my-questions', compact('questions'));
    }
    //....User can show /edit/update their previously answered questions...
    public function show($id) {
        $questions = $this->questionRepository->getQuestionByUserId($id);
        return view('questions.show', compact('questions'));
    }
   public function edit($id)
    {
        $question = $this->questionRepository->findById($id);

        // SECURITY → user can edit only own question old way
        // if ($question->user_id != auth()->id()) {
        //     abort(403);
        // }
        //using policy..
        $this->authorize('update', $question);


        // ALLOW EDIT ONLY WHEN PENDING
        if ($question->status != 'pending') {
            return back()->with('error', 'This question cannot be edited.');
        }

        // answers already array if cast added
        $answers = $question->answers;

        return view('questions.edit', compact('question','answers'));
    }
}
