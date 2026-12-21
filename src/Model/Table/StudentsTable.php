<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Students table.
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\ClassroomsTable&\Cake\ORM\Association\BelongsTo $Classrooms
 */
class StudentsTable extends Table
{
    /**
     * @param array<string, mixed> $config Config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('students');
        $this->setDisplayField('student_no');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Users');
        $this->belongsTo('Classrooms');
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('student_no')
            ->maxLength('student_no', 20)
            ->requirePresence('student_no', 'create')
            ->notEmptyString('student_no', 'Please enter the student number.')
            ->alphaNumeric('student_no', 'Student number can only contain letters and numbers.');

        $validator->scalar('programme')->maxLength('programme', 100)->allowEmptyString('programme');
        $validator->integer('classroom_id')->allowEmptyString('classroom_id');

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Rules
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['student_no'], 'This student number is already used.'));
        $rules->add($rules->existsIn(['classroom_id'], 'Classrooms', 'Please choose a valid class.'));

        return $rules;
    }
}
