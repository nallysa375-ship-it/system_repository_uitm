<?php
declare(strict_types=1);

namespace App\Controller\Student;

/**
 * Student dashboard: shows the student's class, lecturer and classmates.
 */
class DashboardController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $student = $this->fetchTable('Students')->find()
            ->where(['Students.user_id' => $this->currentUser()->id])
            ->contain(['Classrooms' => ['Lecturers' => ['Users']]])
            ->first();

        $classmates = [];
        if ($student && $student->classroom_id) {
            $classmates = $this->fetchTable('Students')->find()
                ->contain(['Users'])
                ->where(['Students.classroom_id' => $student->classroom_id, 'Students.id !=' => $student->id])
                ->orderBy(['Users.name' => 'ASC'])
                ->all();
        }
        $this->set(compact('student', 'classmates'));
    }
}
