<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Video Entity
 *
 * @property int $id
 * @property int $classroom_id
 * @property int|null $student_id
 * @property string $title
 * @property string|null $description
 * @property string $video_path
 * @property string|null $thumbnail_path
 * @property string $status
 * @property bool $is_published
 * @property \Cake\I18n\DateTime $submitted_at
 * @property \Cake\I18n\DateTime|null $locked_at
 * @property int|null $locked_by
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Classroom $classroom
 * @property \App\Model\Entity\Student $student
 * @property \App\Model\Entity\Evaluation[] $evaluations
 */
class Video extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'classroom_id' => true,
        'student_id' => true,
        'title' => true,
        'description' => true,
        'video_path' => true,
        'thumbnail_path' => true,
        'status' => true,
        'is_published' => true,
        'submitted_at' => true,
        'locked_at' => true,
        'locked_by' => true,
        'created' => true,
        'modified' => true,
        'classroom' => true,
        'student' => true,
        'evaluations' => true,
    ];
}
