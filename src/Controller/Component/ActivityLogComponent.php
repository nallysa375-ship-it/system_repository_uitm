<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * ActivityLog component - writes one row to `activity_logs`.
 *
 * It is loaded in AppController, so ANY controller (including teammates'
 * modules) can record an activity with one line:
 *
 *   $this->ActivityLog->record('create', 'Uploaded video "My Project"', 'Videos');
 *   $this->ActivityLog->record('update', 'Evaluated video #12', 'Evaluations');
 *
 * The logged-in user, IP address and browser are filled in automatically.
 */
class ActivityLogComponent extends Component
{
    use LocatorAwareTrait;

    /**
     * Record an activity.
     *
     * @param string $action Short verb: login, logout, login_failed, create, update, delete, approve, reject, export...
     * @param string $description Human readable description
     * @param string|null $module Module / controller name (defaults to current controller)
     * @param \App\Model\Entity\User|false|null $user Who did it (null = logged-in user, false = nobody)
     * @return void
     */
    public function record(string $action, string $description, ?string $module = null, mixed $user = null): void
    {
        $controller = $this->getController();
        $request = $controller->getRequest();

        if ($user === null) {
            $identity = $request->getAttribute('identity');
            $user = $identity?->getOriginalData();
        }

        if ($user === false) {
            $user = null;
        }

        $this->fetchTable('ActivityLogs')->record([
            'user_id' => $user->id ?? null,
            'user_name' => $user->name ?? null,
            'action' => $action,
            'module' => $module ?? (string)$request->getParam('controller'),
            'description' => $description,
            'ip_address' => $request->clientIp(),
            'user_agent' => $request->getHeaderLine('User-Agent'),
        ]);
    }
}
