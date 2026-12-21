<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Lecturer Entity - extra details for a user with role "lecturer".
 *
 * @property int $id
 * @property int $user_id
 * @property string $staff_no
 * @property string|null $department
 * @property string|null $position
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property array<\App\Model\Entity\Classroom> $classrooms
 */
class Lecturer extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'staff_no' => true,
        'department' => true,
        'position' => true,
        'user' => true,
    ];
}
