<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Classrooms table - classes / groups (kelas).
 *
 * @property \App\Model\Table\LecturersTable&\Cake\ORM\Association\BelongsTo $Lecturers
 * @property \App\Model\Table\StudentsTable&\Cake\ORM\Association\HasMany $Students
 */
class ClassroomsTable extends Table
{
    /**
     * @param array<string, mixed> $config Config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('classrooms');
        $this->setDisplayField('code');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Lecturers');
        $this->hasMany('Students');
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('code')->maxLength('code', 20)
            ->requirePresence('code', 'create')
            ->notEmptyString('code', 'Please enter the class code (e.g. CDIM2625A).');

        $validator
            ->scalar('course_code')->maxLength('course_code', 20)
            ->requirePresence('course_code', 'create')
            ->notEmptyString('course_code', 'Please enter the course code (e.g. IMS566).');

        $validator
            ->scalar('course_name')->maxLength('course_name', 150)
            ->requirePresence('course_name', 'create')
            ->notEmptyString('course_name', 'Please enter the course name.');

        $validator
            ->scalar('semester')
            ->requirePresence('semester', 'create')
            ->notEmptyString('semester', 'Please enter the semester (e.g. 20264).')
            ->add('semester', 'format', [
                'rule' => ['custom', '/^\d{5}$/'],
                'message' => 'Semester should be 5 digits, e.g. 20264.',
            ]);

        $validator->integer('lecturer_id')->allowEmptyString('lecturer_id');
        $validator->scalar('description')->allowEmptyString('description');

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Rules
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(
            ['code', 'course_code', 'semester'],
            'This class already exists for this course and semester.',
        ));
        $rules->add($rules->existsIn(['lecturer_id'], 'Lecturers', 'Please choose a valid lecturer.'));

        return $rules;
    }

    /**
     * Search by class code / course code / course name, filter by semester & lecturer.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query
     * @param string|null $q Keyword
     * @param string|null $semester Semester
     * @param string|int|null $lecturerId Lecturer
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findSearch(SelectQuery $query, ?string $q = null, ?string $semester = null, string|int|null $lecturerId = null): SelectQuery
    {
        $q = trim((string)$q);
        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(['OR' => [
                'Classrooms.code LIKE' => $like,
                'Classrooms.course_code LIKE' => $like,
                'Classrooms.course_name LIKE' => $like,
            ]]);
        }
        if ($semester) {
            $query->where(['Classrooms.semester' => $semester]);
        }
        if ($lecturerId) {
            $query->where(['Classrooms.lecturer_id' => (int)$lecturerId]);
        }

        return $query;
    }

    /**
     * Classroom id => label for dropdowns.
     *
     * @return array<int, string>
     */
    public function dropdownList(): array
    {
        return $this->find()
            ->orderBy(['semester' => 'DESC', 'code' => 'ASC'])
            ->all()
            ->combine('id', 'label')
            ->toArray();
    }
}
