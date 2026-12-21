<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Classroom Entity - a class / group (kelas).
 * (Named "Classroom" because "Class" is a reserved word in PHP.)
 *
 * @property int $id
 * @property string $code
 * @property string $course_code
 * @property string $course_name
 * @property string $semester
 * @property int|null $lecturer_id
 * @property string|null $description
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Lecturer|null $lecturer
 * @property array<\App\Model\Entity\Student> $students
 */
class Classroom extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'code' => true,
        'course_code' => true,
        'course_name' => true,
        'semester' => true,
        'lecturer_id' => true,
        'description' => true,
    ];

    /**
     * "CDIM2625A - IMS566 (20264)" - used in dropdowns.
     *
     * @return string
     */
    protected function _getLabel(): string
    {
        return sprintf('%s - %s (%s)', $this->code, $this->course_code, $this->semester);
    }
}
