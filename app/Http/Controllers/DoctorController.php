<?php

namespace App\Http\Controllers;
use App\Repositories\Question\QuestionRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DoctorController extends Controller
{
    public function __construct(private QuestionRepositoryInterface $questionrepository) {}

    //show approved paitents..
    public function patients() {
        $patients = $this->questionrepository->getApprovedPatients();
        return view('doctor.patients',compact('patients'));
    }
    // Prescription upload page
    public function prescriptionForm($id)
    {
        $question = $this->questionrepository->find($id);

        return view('doctor.prescription', compact('question'));
    }
    //prescription upload page...


    //save prescription image..
    public function storePrescription(Request $request , $id) {

        $request->validate([
            'prescription_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $path = $request->file('prescription_image')->store('prescriptions', 'public');
        $this->questionrepository->updatePrescription($id, $path);
        Log::info('Prescription uploaded', [
            'doctor_id' => auth()->id(),
            'question_id' => $id
        ]);
        return back()->with('success', 'Prescription uploaded successfully');

    }


}
