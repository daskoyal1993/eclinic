<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function showRegister() {
        return view('auth.register');
    }

    public function register (Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        Auth::login($user);
        // save question from qualification flow
        $this->saveQualificationQuestion();
        return $this->redirectByRole($user);
     }

    public function showLogin() {
        return view('auth.login');
    }


    public function login(Request $request)
    {
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)) {
            $user = Auth::user();
            // save question if coming from qualification flow
            $this->saveQualificationQuestion();
            return $this->redirectByRole($user);
        }

        return back()->with('error','Invalid credentials');
    }

    public function logout() {
        Auth::logout();
        return redirect('/login');
    }

    //...Helper function...
    private function redirectByRole($user)
    {
        if ($user->role == 'admin') {
            return redirect('/dashboard');
        } elseif ($user->role == 'doctor') {
            return redirect('/dashboard');
        } else {
            return redirect('/dashboard');
        }
    }
    private function saveQualificationQuestion()
    {
        if(session()->has('qualification.answers')) {

            $answers = session('qualification.answers');
            //dd($answers);

            auth()->user()->questions()->create([
                'answers' => $answers
            ]);

            // clear session after saving
            session()->forget('qualification');
        }
    }

}
