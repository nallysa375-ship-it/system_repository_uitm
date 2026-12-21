<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Student Entity - extra details for a user with role "student".
 *
 * @property int $id
 * @property int $user_id
 * @property string $student_no
 * @property string|null $programme
 * @property int|null $classroom_id
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Classroom|null $classroom
 */
class Student extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'student_no' => true,
        'programme' => true,
        'classroom_id' => true,
        'user' => true,
    ];
}
