<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Organisation Entity - a company that evaluates student videos.
 *
 * @property int $id
 * @property int $user_id
 * @property string $company_name
 * @property string $registration_no
 * @property string|null $industry
 * @property string|null $address
 * @property string|null $website
 * @property \Cake\I18n\DateTime|null $approved_at
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 */
class Organisation extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'company_name' => true,
        'registration_no' => true,
        'industry' => true,
        'address' => true,
        'website' => true,
        'user' => true,
    ];
}
