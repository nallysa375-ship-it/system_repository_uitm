<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Organisations table - companies that evaluate student videos.
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 */
class OrganisationsTable extends Table
{
    /**
     * @param array<string, mixed> $config Config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('organisations');
        $this->setDisplayField('company_name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Users');
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('company_name')
            ->maxLength('company_name', 150)
            ->requirePresence('company_name', 'create')
            ->notEmptyString('company_name', 'Please enter the company name.');

        $validator
            ->scalar('registration_no')
            ->maxLength('registration_no', 30)
            ->requirePresence('registration_no', 'create')
            ->notEmptyString('registration_no', 'Please enter the company registration (SSM) number.')
            ->add('registration_no', 'format', [
                'rule' => ['custom', '/^[A-Za-z0-9\-]{5,30}$/'],
                'message' => 'Registration number should be 5-30 letters, numbers or dashes (e.g. 202301012345).',
            ]);

        $validator->scalar('industry')->maxLength('industry', 100)->allowEmptyString('industry');
        $validator->scalar('address')->allowEmptyString('address');
        $validator
            ->allowEmptyString('website')
            ->maxLength('website', 150)
            ->url('website', 'Please enter a full website address, e.g. https://example.com');

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Rules
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['registration_no'], 'This company is already registered.'));

        return $rules;
    }
}
