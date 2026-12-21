<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Entity\User;
use Cake\Http\Response;

/**
 * Admin > Lecturers : lecturer directory.
 * Adding a lecturer creates the login account (users) and the lecturer
 * details (lecturers) in one form.
 *
 * @property \App\Model\Table\LecturersTable $Lecturers
 */
class LecturersController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $q = trim((string)$this->request->getQuery('q'));
        $department = (string)$this->request->getQuery('department');

        // Number of classes per lecturer (sub-query, works with MySQL ONLY_FULL_GROUP_BY)
        $classCount = $this->Lecturers->Classrooms->find()
            ->select(['total' => $this->Lecturers->Classrooms->find()->func()->count('*')])
            ->where(fn($exp) => $exp->equalFields('Classrooms.lecturer_id', 'Lecturers.id'));

        $query = $this->Lecturers->find()
            ->contain(['Users'])
            ->select($this->Lecturers)
            ->select($this->Lecturers->Users)
            ->select(['class_count' => $classCount]);

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(['OR' => [
                'Users.name LIKE' => $like,
                'Users.email LIKE' => $like,
                'Lecturers.staff_no LIKE' => $like,
            ]]);
        }
        if ($department !== '') {
            $query->where(['Lecturers.department' => $department]);
        }

        $lecturers = $this->paginate($query, [
            'limit' => 10,
            'order' => ['Users.name' => 'ASC'],
            'sortableFields' => ['Users.name', 'Lecturers.staff_no', 'Lecturers.department', 'Users.status', 'class_count'],
        ]);
        $departments = $this->Lecturers->find()
            ->select(['department'])
            ->distinct(['department'])
            ->where(['department IS NOT' => null, 'department !=' => ''])
            ->orderBy(['department' => 'ASC'])
            ->all()
            ->combine('department', 'department')
            ->toArray();

        $this->set(compact('lecturers', 'q', 'department', 'departments'));
    }

    /**
     * @param string|null $id Lecturer id
     * @return void
     */
    public function view(?string $id = null): void
    {
        $lecturer = $this->Lecturers->get($id, contain: [
            'Users',
            'Classrooms' => function ($q) {
                return $q->contain(['Students'])->orderBy(['Classrooms.semester' => 'DESC', 'Classrooms.code' => 'ASC']);
            },
        ]);
        $this->set(compact('lecturer'));
    }

    /**
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $lecturer = $this->Lecturers->newEmptyEntity();
        if ($this->request->is('post')) {
            $lecturer = $this->Lecturers->newEntity($this->request->getData(), ['associated' => ['Users']]);
            if ($lecturer->user) {
                $lecturer->user->role = User::ROLE_LECTURER;
                $lecturer->user->status = User::STATUS_ACTIVE;
            }
            if ($this->Lecturers->save($lecturer, ['associated' => ['Users']])) {
                $this->ActivityLog->record('create', sprintf('Added lecturer: %s (%s)', $lecturer->user->name, $lecturer->staff_no));
                $this->Flash->success(__('Lecturer {0} has been added. They can now log in with their email.', $lecturer->user->name));

                return $this->redirect(['action' => 'view', $lecturer->id]);
            }
            $this->Flash->error(__('The lecturer could not be saved. Please check the highlighted fields.'));
        }
        $this->set(compact('lecturer'));

        return null;
    }

    /**
     * @param string|null $id Lecturer id
     * @return \Cake\Http\Response|null
     */
    public function edit(?string $id = null): ?Response
    {
        $lecturer = $this->Lecturers->get($id, contain: ['Users']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if ((string)($data['user']['password'] ?? '') === '') {
                unset($data['user']['password'], $data['user']['confirm_password']);
            }
            unset($data['user']['role']); // role stays "lecturer"

            $lecturer = $this->Lecturers->patchEntity($lecturer, $data, ['associated' => ['Users']]);
            if ($this->Lecturers->save($lecturer, ['associated' => ['Users']])) {
                $this->ActivityLog->record('update', sprintf('Updated lecturer: %s (%s)', $lecturer->user->name, $lecturer->staff_no));
                $this->Flash->success(__('Lecturer {0} has been updated.', $lecturer->user->name));

                return $this->redirect(['action' => 'view', $lecturer->id]);
            }
            $this->Flash->error(__('The lecturer could not be saved. Please check the highlighted fields.'));
        }
        $this->set('statuses', User::statuses());
        $this->set(compact('lecturer'));

        return null;
    }

    /**
     * Deletes the lecturer AND their login account. Their classes stay,
     * but without a lecturer.
     *
     * @param string|null $id Lecturer id
     * @return \Cake\Http\Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $lecturer = $this->Lecturers->get($id, contain: ['Users']);

        $users = $this->fetchTable('Users');
        $deleted = $users->getConnection()->transactional(function () use ($lecturer, $users) {
            $this->fetchTable('Classrooms')->updateAll(['lecturer_id' => null], ['lecturer_id' => $lecturer->id]);
            $this->fetchTable('ActivityLogs')->updateAll(['user_id' => null], ['user_id' => $lecturer->user_id]);

            return $users->delete($lecturer->user); // also deletes the lecturers row (dependent)
        });

        if ($deleted) {
            $this->ActivityLog->record('delete', sprintf('Deleted lecturer: %s (%s)', $lecturer->user->name, $lecturer->staff_no));
            $this->Flash->success(__('Lecturer {0} has been deleted.', $lecturer->user->name));
        } else {
            $this->Flash->error(__('The lecturer could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
