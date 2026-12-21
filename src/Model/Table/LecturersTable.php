<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Lecturers table.
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\ClassroomsTable&\Cake\ORM\Association\HasMany $Classrooms
 */
class LecturersTable extends Table
{
    /**
     * @param array<string, mixed> $config Config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('lecturers');
        $this->setDisplayField('staff_no');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Users');
        $this->hasMany('Classrooms');
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('staff_no')
            ->maxLength('staff_no', 20)
            ->requirePresence('staff_no', 'create')
            ->notEmptyString('staff_no', 'Please enter the staff number.')
            ->alphaNumeric('staff_no', 'Staff number can only contain letters and numbers.');

        $validator->scalar('department')->maxLength('department', 100)->allowEmptyString('department');
        $validator->scalar('position')->maxLength('position', 60)->allowEmptyString('position');

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Rules
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['staff_no'], 'This staff number is already used.'));

        return $rules;
    }

    /**
     * Lecturer id => "Name (STAFF NO)" for dropdowns.
     *
     * @return array<int, string>
     */
    public function dropdownList(): array
    {
        return $this->find()
            ->contain(['Users'])
            ->where(['Users.status' => 'active'])
            ->orderBy(['Users.name' => 'ASC'])
            ->all()
            ->combine('id', fn($l) => sprintf('%s (%s)', $l->user->name, $l->staff_no))
            ->toArray();
    }
}
