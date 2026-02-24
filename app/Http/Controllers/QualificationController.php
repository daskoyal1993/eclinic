<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Question;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

use App\Repositories\User\UserRepositoryInterface;
use App\Repositories\Question\QuestionRepositoryInterface;

class QualificationController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $userRepo,
        private QuestionRepositoryInterface $questionRepository
    ) {
    }

    public function stepOne()
    {
        return view('qualify.step-one');
    }
    // Store Step 1 Answers
    public function storeStepOne(Request $request)
    {
        $answers = [
            'symptoms' => $request->symptoms,
            'current_medications' => $request->current_medications,
            'gender' => $request->gender,

            'height_ft' => $request->height_ft,
            'height_in' => $request->height_in,

            'weight' => $request->weight,
            'goal_weight' => $request->goal_weight,
        ];

        session(['qualification.answers' => $answers]);

        return redirect('/qualify/basic-info');
    }

    // Step 2 Page
    public function basicInfo()
    {
        return view('qualify.basic-info');
    }

    // Store Basic Info
    public function storeBasicInfo(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        // Get step 1 answers from session
        $answers = session('qualification.answers');

        // ===============================
        // UPDATED PART (Repository Pattern)
        // ===============================

        // Create user using repository
        $user = $this->userRepo->createFromQualification([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // Create question using repository
        $this->questionRepository->createFromQualification(
            $answers,
            $user->id
        );

        // ===============================

        // Clear session
        session()->forget('qualification');

        return redirect('/login')
                ->with('success', 'Account created successfully. Please login.');
    }
}