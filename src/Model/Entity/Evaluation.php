<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Evaluation Entity
 *
 * @property int $id
 * @property int $video_id
 * @property int $evaluator_id
 * @property string $decision
 * @property int|null $score
 * @property string $comment
 * @property \Cake\I18n\DateTime $created
 *
 * @property \App\Model\Entity\Video $video
 * @property \App\Model\Entity\User $evaluator
 */
class Evaluation extends Entity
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
        'video_id' => true,
        'evaluator_id' => true,
        'decision' => true,
        'score' => true,
        'comment' => true,
        'created' => true,
        'video' => true,
        'evaluator' => true,
    ];
}
