<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QualificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;

use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/users', [AdminController::class,'users']);
    Route::post('/users/{id}/approve', [AdminController::class,'approve']);

});


//...User Add Profile Route...
Route::middleware(['auth'])->group(function() {
    Route::get('/profile', [ProfileController::class, 'index']);
    Route::post('/profile/update', [ProfileController::class, 'update']);
});
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/questions/create', [QuestionController::class, 'create']);
    Route::post('/questions/store', [QuestionController::class, 'store']);
    Route::get('/my-prescriptions', [ProfileController::class,'myPrescriptions']);

});
//...for root....
Route::get('/', [QualificationController::class, 'stepOne']);
//...user qualification questions...
Route::get('/qualify', [QualificationController::class, 'stepOne']);
Route::post('/qualify/step-one', [QualificationController::class, 'storeStepOne']);

Route::get('/qualify/basic-info', [QualificationController::class, 'basicInfo']);
Route::post('/qualify/basic-info', [QualificationController::class, 'storeBasicInfo']);

//....doctor routes...

Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->group(function () {
        Route::get('/patients', [DoctorController::class, 'patients']);
        Route::get('/prescription/{id}', [DoctorController::class, 'prescriptionForm']);
        Route::post('/prescription/{id}', [DoctorController::class, 'storePrescription']);

    });

