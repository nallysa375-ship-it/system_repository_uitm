<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class StatusHistoryTable extends Table
{
    public function initialize(array $config): void
    {
        $this->setTable('status_history');
        $this->addBehavior('Timestamp');

    }
}
