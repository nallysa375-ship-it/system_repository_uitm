<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController as BaseController;
use App\Model\Entity\User;

/**
 * Base controller for everything under /admin/...
 * Only users with role "admin" can open these pages.
 *
 * Teammates: put your admin pages in src/Controller/Admin/ and extend this class.
 */
class AppController extends BaseController
{
    /**
     * @var list<string>
     */
    protected array $allowedRoles = [User::ROLE_ADMIN];

    /**
     * Number of organisations waiting for approval (red badge in the menu).
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Event
     * @return void
     */
    public function beforeRender(\Cake\Event\EventInterface $event): void
    {
        parent::beforeRender($event);
        $this->set('pendingOrgCount', $this->fetchTable('Users')->find()
            ->where(['role' => User::ROLE_ORGANISATION, 'status' => User::STATUS_PENDING])
            ->count());
    }
}
