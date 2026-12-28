<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Bookmark Entity - a project saved by an organisation.
 *
 * @property int $id
 * @property int $organisation_id
 * @property int $video_id
 * @property \Cake\I18n\DateTime $created
 */
class Bookmark extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'organisation_id' => true,
        'video_id' => true,
    ];
}