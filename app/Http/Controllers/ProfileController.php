<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Question\QuestionRepositoryInterface;

class ProfileController extends Controller
{
    public function __construct(
        private QuestionRepositoryInterface $questionRepository
    ) {
    }

    public function index()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success','Profile updated successfully');
    }

    // ⭐ NEW
    public function myPrescriptions()
    {
        $question = $this->questionRepository
            ->getByUser(Auth::id());

        return view('profile.prescriptions',
            compact('question'));
    }
}