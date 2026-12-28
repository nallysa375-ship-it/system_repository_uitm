<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class VideosTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('videos');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Classrooms', [
            'foreignKey' => 'classroom_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Students', [
            'foreignKey' => 'student_id',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('LockedBy', [
            'className' => 'Users',
            'foreignKey' => 'locked_by',
            'joinType' => 'LEFT',
        ]);
        $this->hasMany('Evaluations', [
            'foreignKey' => 'video_id',
            'dependent' => true,
            'cascadeCallbacks' => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('classroom_id')
            ->notEmptyString('classroom_id');

        $validator
            ->scalar('title')
            ->maxLength('title', 200)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('video_path')
            ->maxLength('video_path', 255)
            ->requirePresence('video_path', 'create')
            ->notEmptyString('video_path');

        return $validator;
    }
}