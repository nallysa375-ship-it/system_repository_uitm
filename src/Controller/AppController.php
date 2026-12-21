<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Application Controller
 *
 * Every controller in the system extends this class, so the checks here run
 * on EVERY page:
 *  1. The user must be logged in (unless the action is made public with
 *     $this->Authentication->allowUnauthenticated([...])).
 *  2. The account must still be active (an admin can deactivate it any time).
 *  3. The user's role must be allowed in this controller ($allowedRoles).
 *
 * Teammates: to protect your own controller, either put it under a role
 * prefix (src/Controller/Student/..., Lecturer/..., Organisation/..., Admin/...)
 * or set e.g. `protected array $allowedRoles = ['lecturer', 'organisation'];`
 *
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 * @property \App\Controller\Component\ActivityLogComponent $ActivityLog
 */
class AppController extends Controller
{
    /**
     * Roles that may open this controller. Empty array = any logged-in user.
     *
     * @var list<string>
     */
    protected array $allowedRoles = [];

    /**
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('ActivityLog');
    }

    /**
     * Runs before every action: account status + role check.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Event
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $user = $this->currentUser();
        $this->set('currentUser', $user);
        if ($user === null) {
            return; // Not logged in: the Authentication component decides (redirect to /login or public page)
        }

        // Account deactivated / not yet approved while the user was logged in.
        // (The login page itself gives its own, more specific message.)
        $isLoginPage = $this->request->getParam('controller') === 'Users'
            && $this->request->getParam('action') === 'login'
            && !$this->request->getParam('prefix');
        if ($user->status !== User::STATUS_ACTIVE && !$isLoginPage) {
            $this->ActivityLog->record('logout', 'Auto logout: account status is ' . $user->status, 'Auth');
            $this->Authentication->logout();
            $this->Flash->error(__('Your account is not active. Please contact the administrator.'));
            $event->setResult($this->redirect(['prefix' => false, 'controller' => 'Users', 'action' => 'login']));
            $event->stopPropagation();

            return;
        }

        // Role check
        if ($this->allowedRoles && !in_array($user->role, $this->allowedRoles, true)) {
            $this->ActivityLog->record(
                'denied',
                sprintf(
                    'Access denied to %s',
                    ltrim(implode('/', [
                        (string)$this->request->getParam('prefix'),
                        (string)$this->request->getParam('controller'),
                        (string)$this->request->getParam('action'),
                    ]), '/'),
                ),
                'Auth',
            );
            $this->Flash->error(__('You do not have permission to open that page.'));
            $event->setResult($this->redirect($user->dashboardUrl()));
            $event->stopPropagation();
        }
    }

    /**
     * The logged-in user entity, or null for guests.
     *
     * @return \App\Model\Entity\User|null
     */
    protected function currentUser(): ?User
    {
        $identity = $this->Authentication->getIdentity();
        if ($identity === null) {
            return null;
        }
        $data = $identity->getOriginalData();

        return $data instanceof User ? $data : null;
    }
}
