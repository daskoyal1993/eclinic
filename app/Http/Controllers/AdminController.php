<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Repositories\Question\QuestionRepositoryInterface;

class AdminController extends Controller
{
    public function __construct(private QuestionRepositoryInterface $questionRepository){

    }
    public function users() {
        $questions = $this->questionRepository->getAllWithUsers();
        return view('admin.users', compact('questions'));
    }
    //..Approve user questions
    public function approve($id) {
        $question = $this->questionRepository->approve($id);

        return redirect('/dashboard')
                ->with('success', 'Question approved successfully.');
    }
}
