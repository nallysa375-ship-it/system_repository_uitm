<?php
declare(strict_types=1);

namespace App\Controller\Lecturer;

/**
 * Lecturer dashboard: shows the classes this lecturer teaches.
 */
class DashboardController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $lecturer = $this->fetchTable('Lecturers')->find()
            ->where(['user_id' => $this->currentUser()->id])
            ->contain(['Classrooms' => function ($q) {
                return $q->contain(['Students' => ['Users']])->orderBy(['Classrooms.semester' => 'DESC', 'Classrooms.code' => 'ASC']);
            }])
            ->first();
        $this->set(compact('lecturer'));
    }
}
