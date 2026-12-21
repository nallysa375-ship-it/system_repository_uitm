<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ProjectsTable extends Table
{
    public function initialize(array $config): void
    {
        $this->setTable('projects');
        $this->addBehavior('Timestamp');
        $this->belongsTo('Classrooms');
        $this->hasMany('ProjectMembers');
        $this->hasMany('ProjectFiles');
        $this->hasMany('StatusHistory', ['sort' => ['StatusHistory.id' => 'ASC']]);
        $this->hasMany('ChangeRequests', ['sort' => ['ChangeRequests.id' => 'DESC']]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->requirePresence('title', 'create')
            ->notEmptyString('title', 'Sila isi tajuk.')
            ->maxLength('title', 150)
            ->allowEmptyString('description')
            ->allowEmptyString('video_url')
            ->regex('video_url', '#^https://\S+$#', 'Link mesti bermula dengan https://')
            ->allowEmptyString('github_url')
            ->regex('github_url', '#^https://github\.com/\S+$#', 'Guna link https://github.com/...')
            ->boolean('publish_consent');
    }
}
