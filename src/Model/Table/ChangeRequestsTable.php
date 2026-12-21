<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class ChangeRequestsTable extends Table
{
    public function initialize(array $config): void
    {
        $this->setTable('change_requests');
        $this->addBehavior('Timestamp');

    }
}
