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
                'email' => 'required|email',
                'password' => 'required|min:6',
            ]);

            // Step 1 answers
            $answers = session('qualification.answers');

            // Save basic info
            session(['basic_info' => $request->all()]);

            // Check existing user
            $user = User::where('email', $request->email)->first();

            if ($user) {
                return redirect()
                    ->route('login')
                    ->with('message', 'Account already exists. Please login.');
            }

            // Create user
            $user = $this->userRepo->createFromQualification([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
            ]);

            // Create question
            $this->questionRepository->createFromQualification(
                $answers,
                $user->id
            );

            // Clear session
            session()->forget('qualification');

            return redirect()->route('login')->with('success', 'Account created successfully. Please login.');
        }
}