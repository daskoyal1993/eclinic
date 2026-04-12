<?php

namespace App\Repositories\Question;
use App\Models\Question;
use App\Models\User;

class QuestionRepository implements QuestionRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(private Question $model)
    {
        //
    }
    public function createFromQualification(array $data, int $userId)
    {
        return $this->model->create([
            'user_id' => $userId,
            'answers' => $data,
            'status' => 'pending',
        ]);
    }
    //...for loggedin users..
    // Get latest question of logged user
    public function getByUser(int $userId)
    {
        return $this->model ->where('user_id', $userId) ->latest() ->first();
    }
    //...get all questions answered by the user list..
     public function getByUserAllQuestion(int $userId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    // Update existing question
    public function update($question, array $data)
    {
        return $question->update($data);

    }

    //...
    public function getQuestionByUSerId(int $id) {
        return $this->model->where('id', $id)->latest()->get();

    }
    public function findById(int $id) {
        return $this->model->findOrFail($id);
    }

    //..for admin dashboard....
    public function getAllWithUsers(){
        return $this->model->with('user')->latest()->get();
    }

    public function approve($id){
        $question = $this->model->findOrFail($id);
        $question->update([
            'status' =>'approved',
            'approved_at' => now(),
        ]);
        return $question;
    }

    //...For Doctor dashboard...
    public function getApprovedPatients() {
        return $this->model->where('status', 'approved')->with('user')->latest()->get();
    }

    public function find($id) {
        return $this->model->findOrFail($id);
    }

    public function updatePrescription($id, string $path) {
        $question = $this->model->findOrFail($id);
        $question->update([
            'prescription_image' => $path,
            'status' => 'prescribed',
            'prescribed_at' => now(),
        ]);
        return $question;
    }
}
