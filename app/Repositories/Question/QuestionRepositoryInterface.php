<?php
namespace App\Repositories\Question;

interface QuestionRepositoryInterface
{
    public function createFromQualification(array $data, int $userId);
    //...for loggedin users...
    public function getByUser(int $userId);
    public function getByUserAllQuestion(int $userId);
    public function getQuestionByUSerId(int $id);
    public function findById(int $id);

    public function update($question, array $data);
    //...for admin profile
    public function getAllWithUsers();
    public function approve($id);
    //for doctor profile....
    public function getApprovedPatients();
    public function find($id);
    public function updatePrescription($id, string $path);

}
