<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Offer Entity - an organisation offers an internship / contract for a project.
 *
 * @property int $id
 * @property int $video_id
 * @property int $organisation_id
 * @property string $type
 * @property string|null $message
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Video $video
 * @property \App\Model\Entity\Organisation $organisation
 */
class Offer extends Entity
{
    public const TYPE_INTERNSHIP = 'internship';
    public const TYPE_CONTRACT = 'contract';

    public const STATUS_SENT = 'sent';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_DECLINED = 'declined';

    /**
     * `status` is NOT mass-assignable: a form can never set it.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'video_id' => true,
        'organisation_id' => true,
        'type' => true,
        'message' => true,
    ];

    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        return [
            self::TYPE_INTERNSHIP => 'Internship',
            self::TYPE_CONTRACT => 'Contract / project work',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_SENT => 'Sent',
            self::STATUS_ACCEPTED => 'Accepted',
            self::STATUS_DECLINED => 'Declined',
        ];
    }
}
