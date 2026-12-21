<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ActivityLog Entity - one line in the audit trail.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $user_name
 * @property string $action
 * @property string|null $module
 * @property string $description
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property \Cake\I18n\DateTime $created
 *
 * @property \App\Model\Entity\User|null $user
 */
class ActivityLog extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'user_name' => true,
        'action' => true,
        'module' => true,
        'description' => true,
        'ip_address' => true,
        'user_agent' => true,
    ];

    /**
     * Bootstrap colour for the action badge.
     *
     * @return string
     */
    protected function _getBadgeClass(): string
    {
        return match ($this->action) {
            'login' => 'success',
            'logout' => 'secondary',
            'login_failed', 'locked', 'denied', 'delete', 'reject' => 'danger',
            'create', 'register', 'approve' => 'primary',
            'update', 'password_change' => 'warning',
            'export' => 'info',
            default => 'dark',
        };
    }
}
