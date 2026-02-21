<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Question;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class QualificationController extends Controller
{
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
        //dd(session()->all());
        //dd($answers);
        // Create user with role = user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // Save question in DB (JSON)
        Question::create([
            'user_id' => $user->id,
            'answers' => json_encode($answers),
        ]);

        // Clear session
        session()->forget('qualification');

        return redirect('/login')
                ->with('success', 'Account created successfully. Please login.');
    }
}
