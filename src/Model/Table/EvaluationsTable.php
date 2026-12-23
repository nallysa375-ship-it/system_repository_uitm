<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class EvaluationsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('evaluations');
        $this->setDisplayField('comment');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'modified' => false,
        ]);

        $this->belongsTo('Videos', [
            'foreignKey' => 'video_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Evaluators', [
            'className' => 'Users',
            'foreignKey' => 'evaluator_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('video_id')
            ->notEmptyString('video_id');

        $validator
            ->integer('evaluator_id')
            ->notEmptyString('evaluator_id');

        $validator
            ->scalar('decision')
            ->inList('decision', ['comment', 'request_correction', 'approve'])
            ->notEmptyString('decision');

                 $validator
            ->scalar('comment')
            ->requirePresence('comment', 'create')
            ->notEmptyString('comment', 'Comment is required.');

        return $validator;
    }
}