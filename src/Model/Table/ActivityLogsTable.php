<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\I18n\Date;
use Cake\Log\Log;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use Throwable;

/**
 * ActivityLogs table - audit trail of what users did.
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 */
class ActivityLogsTable extends Table
{
    /**
     * Action => label, for the filter dropdown.
     *
     * @var array<string, string>
     */
    public const ACTIONS = [
        'login' => 'Login',
        'logout' => 'Logout',
        'login_failed' => 'Failed login',
        'locked' => 'Account locked',
        'denied' => 'Access denied',
        'register' => 'Register',
        'create' => 'Create',
        'update' => 'Update',
        'delete' => 'Delete',
        'approve' => 'Approve',
        'reject' => 'Reject',
        'password_change' => 'Password change',
        'export' => 'Export',
    ];

    /**
     * @param array<string, mixed> $config Config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('activity_logs');
        $this->setDisplayField('description');
        $this->setPrimaryKey('id');
        // Logs are never edited, so only `created` is stamped
        $this->addBehavior('Timestamp', ['events' => ['Model.beforeSave' => ['created' => 'new']]]);

        $this->belongsTo('Users');
    }

    /**
     * Save one log line. A logging problem must never break the page,
     * so errors are only written to logs/error.log.
     *
     * @param array<string, mixed> $data Data
     * @return void
     */
    public function record(array $data): void
    {
        foreach (['description' => 255, 'user_agent' => 255, 'user_name' => 150, 'module' => 50, 'action' => 30] as $field => $max) {
            if (isset($data[$field])) {
                $data[$field] = mb_substr((string)$data[$field], 0, $max);
            }
        }
        try {
            $log = $this->newEntity($data, ['validate' => false]);
            $this->saveOrFail($log, ['checkRules' => false]);
        } catch (Throwable $e) {
            Log::error('Could not write activity log: ' . $e->getMessage());
        }
    }

    /**
     * Search + filter for the admin log page and PDF export.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query
     * @param string|null $q Keyword (user name / description / IP)
     * @param string|null $action Action
     * @param string|null $from Date from (Y-m-d)
     * @param string|null $to Date to (Y-m-d)
     * @param string|int|null $userId User id
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findSearch(
        SelectQuery $query,
        ?string $q = null,
        ?string $action = null,
        ?string $from = null,
        ?string $to = null,
        string|int|null $userId = null,
    ): SelectQuery {
        $q = trim((string)$q);
        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(['OR' => [
                'ActivityLogs.user_name LIKE' => $like,
                'ActivityLogs.description LIKE' => $like,
                'ActivityLogs.module LIKE' => $like,
                'ActivityLogs.ip_address LIKE' => $like,
            ]]);
        }
        if ($action && array_key_exists($action, self::ACTIONS)) {
            $query->where(['ActivityLogs.action' => $action]);
        }
        $fromDate = $this->parseDate($from);
        if ($fromDate) {
            $query->where(['ActivityLogs.created >=' => $fromDate->format('Y-m-d 00:00:00')]);
        }
        $toDate = $this->parseDate($to);
        if ($toDate) {
            $query->where(['ActivityLogs.created <=' => $toDate->format('Y-m-d 23:59:59')]);
        }
        if ($userId) {
            $query->where(['ActivityLogs.user_id' => (int)$userId]);
        }

        return $query;
    }

    /**
     * @param string|null $value Y-m-d
     * @return \Cake\I18n\Date|null
     */
    private function parseDate(?string $value): ?Date
    {
        if (!$value || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }
        try {
            return Date::parse($value);
        } catch (Throwable) {
            return null;
        }
    }
}
