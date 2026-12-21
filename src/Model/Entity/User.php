<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\I18n\DateTime;
use Cake\ORM\Entity;

/**
 * User Entity - one login account.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $role
 * @property string $status
 * @property string|null $phone
 * @property int $failed_attempts
 * @property \Cake\I18n\DateTime|null $locked_until
 * @property \Cake\I18n\DateTime|null $last_login
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Lecturer|null $lecturer
 * @property \App\Model\Entity\Student|null $student
 * @property \App\Model\Entity\Organisation|null $organisation
 */
class User extends Entity
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_LECTURER = 'lecturer';
    public const ROLE_STUDENT = 'student';
    public const ROLE_ORGANISATION = 'organisation';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_PENDING = 'pending';
    public const STATUS_INACTIVE = 'inactive';

    /** Wrong passwords in a row before the account is locked */
    public const MAX_FAILED_ATTEMPTS = 5;

    /** How long the account stays locked */
    public const LOCK_MINUTES = 15;

    /**
     * Fields that can be mass-assigned from forms.
     * `role` and `status` are blocked in public forms with
     * ['accessibleFields' => ['role' => false, 'status' => false]].
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'email' => true,
        'password' => true,
        'confirm_password' => true,
        'role' => true,
        'status' => true,
        'phone' => true,
        'lecturer' => true,
        'student' => true,
        'organisation' => true,
    ];

    /**
     * Never send these to views / JSON.
     *
     * @var list<string>
     */
    protected array $_hidden = [
        'password',
        'confirm_password',
    ];

    /**
     * Role => label, used for dropdowns and badges.
     *
     * @return array<string, string>
     */
    public static function roles(): array
    {
        return [
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_LECTURER => 'Lecturer',
            self::ROLE_STUDENT => 'Student',
            self::ROLE_ORGANISATION => 'Organisation',
        ];
    }

    /**
     * Status => label.
     *
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_PENDING => 'Pending approval',
            self::STATUS_INACTIVE => 'Inactive',
        ];
    }

    /**
     * Hash the password automatically whenever it is set.
     *
     * @param string $password Plain password
     * @return string|null
     */
    protected function _setPassword(string $password): ?string
    {
        if (strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }

        return null;
    }

    /**
     * Where this user lands after login (auto role detection).
     *
     * @return array<string, mixed>
     */
    public function dashboardUrl(): array
    {
        return [
            'prefix' => ucfirst((string)$this->role),
            'plugin' => false,
            'controller' => 'Dashboard',
            'action' => 'index',
        ];
    }

    /**
     * Is the account temporarily locked after too many wrong passwords?
     *
     * @return bool
     */
    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    /**
     * Minutes left on the lock (for the error message).
     *
     * @return int
     */
    public function lockMinutesLeft(): int
    {
        if (!$this->isLocked()) {
            return 0;
        }

        return max(1, (int)ceil((DateTime::now()->diffInSeconds($this->locked_until)) / 60));
    }

    /**
     * @return string
     */
    protected function _getRoleLabel(): string
    {
        return self::roles()[$this->role] ?? (string)$this->role;
    }

    /**
     * @return string
     */
    protected function _getStatusLabel(): string
    {
        return self::statuses()[$this->status] ?? (string)$this->status;
    }

    /**
     * First letters of the name, for the avatar circle.
     *
     * @return string
     */
    protected function _getInitials(): string
    {
        $parts = preg_split('/\s+/', trim((string)$this->name)) ?: [];
        $parts = array_values(array_filter($parts, fn($p) => !in_array(strtolower(rtrim($p, '.')), ['dr', 'encik', 'puan', 'prof', 'cik'], true)));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $initials .= mb_strtoupper(mb_substr($p, 0, 1));
        }

        return $initials ?: '?';
    }
}
