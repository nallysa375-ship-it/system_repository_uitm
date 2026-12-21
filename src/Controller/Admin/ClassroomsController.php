<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\PdfExporter;
use Cake\Http\Response;

/**
 * Admin > Classes : manage classes (kelas), assign a lecturer and students.
 *
 * @property \App\Model\Table\ClassroomsTable $Classrooms
 */
class ClassroomsController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $filters = [
            'q' => trim((string)$this->request->getQuery('q')),
            'semester' => (string)$this->request->getQuery('semester'),
            'lecturerId' => (string)$this->request->getQuery('lecturer_id'),
        ];

        // Number of students per class (sub-query, works with MySQL ONLY_FULL_GROUP_BY)
        $studentCount = $this->Classrooms->Students->find()
            ->select(['total' => $this->Classrooms->Students->find()->func()->count('*')])
            ->where(fn($exp) => $exp->equalFields('Students.classroom_id', 'Classrooms.id'));

        $query = $this->Classrooms->find('search', ...$filters)
            ->contain(['Lecturers' => ['Users']])
            ->select($this->Classrooms)
            ->select($this->Classrooms->Lecturers)
            ->select($this->Classrooms->Lecturers->Users)
            ->select(['student_count' => $studentCount]);

        $classrooms = $this->paginate($query, [
            'limit' => 10,
            'order' => ['Classrooms.semester' => 'DESC', 'Classrooms.code' => 'ASC'],
            'sortableFields' => ['Classrooms.code', 'Classrooms.course_code', 'Classrooms.semester', 'student_count'],
        ]);

        $semesters = $this->Classrooms->find()
            ->select(['semester'])->distinct(['semester'])
            ->orderBy(['semester' => 'DESC'])
            ->all()->combine('semester', 'semester')->toArray();
        $lecturers = $this->fetchTable('Lecturers')->dropdownList();

        $this->set(compact('classrooms', 'filters', 'semesters', 'lecturers'));
    }

    /**
     * Class details + student list + form to add students to the class.
     *
     * @param string|null $id Classroom id
     * @return void
     */
    public function view(?string $id = null): void
    {
        $classroom = $this->Classrooms->get($id, contain: [
            'Lecturers' => ['Users'],
            'Students' => function ($q) {
                return $q->contain(['Users'])->orderBy(['Users.name' => 'ASC']);
            },
        ]);

        // Students who are not in any class yet (can be added here)
        $unassigned = $this->fetchTable('Students')->find()
            ->contain(['Users'])
            ->where(['Students.classroom_id IS' => null])
            ->orderBy(['Users.name' => 'ASC'])
            ->all()
            ->combine('id', fn($s) => sprintf('%s (%s)', $s->user->name, $s->student_no))
            ->toArray();

        $this->set(compact('classroom', 'unassigned'));
    }

    /**
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $classroom = $this->Classrooms->newEmptyEntity();
        // Coming from a lecturer page: pre-select that lecturer
        if ($this->request->getQuery('lecturer_id')) {
            $classroom->lecturer_id = (int)$this->request->getQuery('lecturer_id');
        }
        if ($this->request->is('post')) {
            $classroom = $this->Classrooms->patchEntity($classroom, $this->cleanData($this->request->getData()));
            if ($this->Classrooms->save($classroom)) {
                $this->ActivityLog->record('create', sprintf('Created class %s', $classroom->label));
                $this->Flash->success(__('Class {0} has been created.', $classroom->code));

                return $this->redirect(['action' => 'view', $classroom->id]);
            }
            $this->Flash->error(__('The class could not be saved. Please check the highlighted fields.'));
        }
        $lecturers = $this->fetchTable('Lecturers')->dropdownList();
        $this->set(compact('classroom', 'lecturers'));

        return null;
    }

    /**
     * @param string|null $id Classroom id
     * @return \Cake\Http\Response|null
     */
    public function edit(?string $id = null): ?Response
    {
        $classroom = $this->Classrooms->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $classroom = $this->Classrooms->patchEntity($classroom, $this->cleanData($this->request->getData()));
            if ($this->Classrooms->save($classroom)) {
                $this->ActivityLog->record('update', sprintf('Updated class %s', $classroom->label));
                $this->Flash->success(__('Class {0} has been updated.', $classroom->code));

                return $this->redirect(['action' => 'view', $classroom->id]);
            }
            $this->Flash->error(__('The class could not be saved. Please check the highlighted fields.'));
        }
        $lecturers = $this->fetchTable('Lecturers')->dropdownList();
        $this->set(compact('classroom', 'lecturers'));

        return null;
    }

    /**
     * Students in the class are NOT deleted - they just have no class.
     *
     * @param string|null $id Classroom id
     * @return \Cake\Http\Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $classroom = $this->Classrooms->get($id);

        $deleted = $this->Classrooms->getConnection()->transactional(function () use ($classroom) {
            $this->fetchTable('Students')->updateAll(['classroom_id' => null], ['classroom_id' => $classroom->id]);

            return $this->Classrooms->delete($classroom);
        });

        if ($deleted) {
            $this->ActivityLog->record('delete', sprintf('Deleted class %s', $classroom->label));
            $this->Flash->success(__('Class {0} has been deleted.', $classroom->code));
        } else {
            $this->Flash->error(__('The class could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Put selected students into this class.
     *
     * @param string|null $id Classroom id
     * @return \Cake\Http\Response
     */
    public function addStudents(?string $id = null): Response
    {
        $this->request->allowMethod(['post']);
        $classroom = $this->Classrooms->get($id);
        $ids = array_values(array_filter(array_map('intval', (array)$this->request->getData('student_ids'))));

        if (!$ids) {
            $this->Flash->warning(__('Please choose at least one student.'));
        } else {
            $count = $this->fetchTable('Students')->updateAll(
                ['classroom_id' => $classroom->id],
                ['id IN' => $ids, 'classroom_id IS' => null],
            );
            $this->ActivityLog->record('update', sprintf('Added %d student(s) to class %s', $count, $classroom->label));
            $this->Flash->success(__('{0} student(s) added to {1}.', $count, $classroom->code));
        }

        return $this->redirect(['action' => 'view', $classroom->id]);
    }

    /**
     * Take one student out of this class.
     *
     * @param string|null $id Classroom id
     * @param string|null $studentId Student id
     * @return \Cake\Http\Response
     */
    public function removeStudent(?string $id = null, ?string $studentId = null): Response
    {
        $this->request->allowMethod(['post']);
        $classroom = $this->Classrooms->get($id);
        $student = $this->fetchTable('Students')->get($studentId, contain: ['Users']);

        if ($student->classroom_id === $classroom->id) {
            $student->classroom_id = null;
            $this->fetchTable('Students')->save($student);
            $this->ActivityLog->record('update', sprintf('Removed %s from class %s', $student->user->name, $classroom->label));
            $this->Flash->success(__('{0} removed from {1}.', $student->user->name, $classroom->code));
        }

        return $this->redirect(['action' => 'view', $classroom->id]);
    }

    /**
     * Class list (students) as PDF - handy for lecturers.
     *
     * @param string|null $id Classroom id
     * @return \Cake\Http\Response
     */
    public function exportPdf(?string $id = null): Response
    {
        $classroom = $this->Classrooms->get($id, contain: [
            'Lecturers' => ['Users'],
            'Students' => function ($q) {
                return $q->contain(['Users'])->orderBy(['Users.name' => 'ASC']);
            },
        ]);
        $this->ActivityLog->record('export', sprintf('Exported class list %s to PDF', $classroom->label));

        return (new PdfExporter())->download(
            $this,
            'Admin/Classrooms/pdf',
            compact('classroom'),
            sprintf('class-%s-%s.pdf', $classroom->code, $classroom->semester),
        );
    }

    /**
     * Upper-case codes, empty lecturer -> null.
     *
     * @param array<string, mixed> $data Data
     * @return array<string, mixed>
     */
    private function cleanData(array $data): array
    {
        foreach (['code', 'course_code'] as $f) {
            if (isset($data[$f]) && is_string($data[$f])) {
                $data[$f] = strtoupper(trim($data[$f]));
            }
        }
        if (($data['lecturer_id'] ?? null) === '') {
            $data['lecturer_id'] = null;
        }

        return $data;
    }
}
