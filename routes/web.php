<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QualificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;

use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegister']) ->name('register');
Route::post('/register', [AuthController::class, 'register']) ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin']) ->name('login');
Route::post('/login', [AuthController::class, 'login']) ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout']) ->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
}) ->middleware('auth') ->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [AdminController::class, 'users']) ->name('users');
    Route::post('/users/{id}/approve', [AdminController::class, 'approve']) ->name('users.approve');

});

//...User Add Profile Route...
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index']) ->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update']) ->name('profile.update');

});
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/questions/create', [QuestionController::class, 'create']) ->name('questions.create');
    Route::post('/questions/store', [QuestionController::class, 'store']) ->name('questions.store');
    Route::get('/my-prescriptions', [ProfileController::class, 'myPrescriptions']) ->name('my.prescriptions');
    Route::get('/my-questions', [QuestionController::class, 'myQuestions']) ->name('my.questions');
    //...existing question show/edit/update routes....
    Route::get('/questions/{id}', [QuestionController::class, 'show'])->name('questions.show');
    Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::post('/questions/{id}/update', [QuestionController::class, 'update'])->name('questions.update');
});
//...for root....
Route::get('/', [QualificationController::class, 'stepOne']);
//...user qualification questions...
Route::get('/qualify', [QualificationController::class, 'stepOne']);
Route::post('/qualify/step-one', [QualificationController::class, 'storeStepOne']);
Route::get('/qualify/basic-info', [QualificationController::class, 'basicInfo'])->name('qualify.basic-info');
Route::post('/qualify/basic-info', [QualificationController::class, 'storeBasicInfo']);

//....doctor routes...
Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->group(function () {
        Route::get('/patients', [DoctorController::class, 'patients']) ->name('doctor.patients');
        Route::get('/prescription/{id}', [DoctorController::class, 'prescriptionForm']) ->name('doctor.prescription.form');
        Route::post('/prescription/{id}', [DoctorController::class, 'storePrescription']) ->name('doctor.prescription.store');

    });

