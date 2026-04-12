<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Repositories\Question\QuestionRepositoryInterface;
use Illuminate\Support\Facades\Log;
use App\Notifications\QuestionApproved;

class AdminController extends Controller
{
    public function __construct(private QuestionRepositoryInterface $questionRepository){

    }
    public function users() {
        $questions = $this->questionRepository->getAllWithUsers();
        $pendingCount = $questions->where('status', 'pending')->count();
        $approvedCount = $questions->where('status', 'approved')->count();
        $totalCount = $questions->count();

        return view('admin.users', compact('questions', 'pendingCount', 'approvedCount', 'totalCount'));
    }
    //..Approve user questions
    public function approve($id) {
        $question = $this->questionRepository->approve($id);
        //..track log of this...
        Log::info('Question approved',[
          'admin_id' => auth()->id(),
          'question_id' => $question->id,
          'user_id' => $question->user_id
        ]);
        //...for notification..
        $question->user->notify(new QuestionApproved($question->id));
        return redirect('/dashboard')->with('success', 'Question approved successfully.');
    }
}
