<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Entity\User;
use Cake\I18n\DateTime;

/**
 * Admin dashboard: summary numbers, pending organisations, latest activity.
 */
class DashboardController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $users = $this->fetchTable('Users');

        $countByRole = $users->find()
            ->select(['role', 'total' => $users->find()->func()->count('*')])
            ->groupBy('role')
            ->all()
            ->combine('role', 'total')
            ->toArray();

        $stats = [
            'users' => array_sum($countByRole),
            'lecturers' => (int)($countByRole[User::ROLE_LECTURER] ?? 0),
            'students' => (int)($countByRole[User::ROLE_STUDENT] ?? 0),
            'organisations' => (int)($countByRole[User::ROLE_ORGANISATION] ?? 0),
            'classrooms' => $this->fetchTable('Classrooms')->find()->count(),
            'pending' => $users->find()->where(['status' => User::STATUS_PENDING])->count(),
            'loginsToday' => $this->fetchTable('ActivityLogs')->find()
                ->where(['action' => 'login', 'created >=' => DateTime::now()->startOfDay()])
                ->count(),
            'failedToday' => $this->fetchTable('ActivityLogs')->find()
                ->where(['action IN' => ['login_failed', 'locked'], 'created >=' => DateTime::now()->startOfDay()])
                ->count(),
        ];

        $pendingOrganisations = $this->fetchTable('Organisations')->find()
            ->contain(['Users'])
            ->where(['Users.status' => User::STATUS_PENDING])
            ->orderBy(['Organisations.created' => 'ASC'])
            ->limit(5)
            ->all();

        $recentLogs = $this->fetchTable('ActivityLogs')->find()
            ->orderBy(['ActivityLogs.created' => 'DESC', 'ActivityLogs.id' => 'DESC'])
            ->limit(8)
            ->all();

        $this->set(compact('stats', 'pendingOrganisations', 'recentLogs'));
    }
}
