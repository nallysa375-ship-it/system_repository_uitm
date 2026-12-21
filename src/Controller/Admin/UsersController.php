<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Entity\User;
use App\Service\PdfExporter;
use Cake\Http\Response;

/**
 * Admin > Users : manage every login account (all roles).
 *
 * index (search/filter) | view | add | edit | delete | toggleStatus | unlock | exportPdf
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Profile association for each role.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const PROFILES = [
        User::ROLE_LECTURER => ['lecturer', 'Lecturers'],
        User::ROLE_STUDENT => ['student', 'Students'],
        User::ROLE_ORGANISATION => ['organisation', 'Organisations'],
    ];

    /**
     * List users with search (name/email/phone) and role/status filters.
     *
     * @return void
     */
    public function index(): void
    {
        $filters = $this->filters();
        $query = $this->Users->find('search', ...$filters)
            ->contain(['Lecturers', 'Students', 'Organisations']);

        $users = $this->paginate($query, [
            'limit' => 10,
            'order' => ['Users.created' => 'DESC'],
            'sortableFields' => ['Users.name', 'Users.email', 'Users.role', 'Users.status', 'Users.last_login', 'Users.created'],
        ]);

        $this->set(compact('users', 'filters'));
    }

    /**
     * @param string|null $id User id
     * @return void
     */
    public function view(?string $id = null): void
    {
        $user = $this->Users->get($id, contain: [
            'Lecturers' => ['Classrooms'],
            'Students' => ['Classrooms'],
            'Organisations',
        ]);
        $logs = $this->fetchTable('ActivityLogs')->find()
            ->where(['user_id' => $user->id])
            ->orderBy(['created' => 'DESC', 'id' => 'DESC'])
            ->limit(10)
            ->all();
        $this->set(compact('user', 'logs'));
    }

    /**
     * Create a user of any role, with the role's extra details.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->onlySelectedProfile($this->request->getData());
            $user = $this->Users->patchEntity($user, $data, ['associated' => ['Lecturers', 'Students', 'Organisations']]);
            if ($user->role === User::ROLE_ORGANISATION && $user->status === User::STATUS_ACTIVE && $user->organisation) {
                $user->organisation->approved_at = \Cake\I18n\DateTime::now();
            }

            if ($this->Users->save($user, ['associated' => ['Lecturers', 'Students', 'Organisations']])) {
                $this->ActivityLog->record('create', sprintf('Created %s account: %s (%s)', $user->role, $user->name, $user->email));
                $this->Flash->success(__('User {0} has been created.', $user->name));

                return $this->redirect(['action' => 'view', $user->id]);
            }
            $this->Flash->error(__('The user could not be saved. Please check the highlighted fields.'));
        }
        $this->setFormOptions();
        $this->set(compact('user'));

        return null;
    }

    /**
     * Edit a user. Leave password empty to keep the current one.
     *
     * @param string|null $id User id
     * @return \Cake\Http\Response|null
     */
    public function edit(?string $id = null): ?Response
    {
        $user = $this->Users->get($id, contain: ['Lecturers', 'Students', 'Organisations']);
        $isSelf = $user->id === $this->currentUser()->id;
        $oldRole = $user->role;

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if ((string)($data['password'] ?? '') === '') {
                unset($data['password'], $data['confirm_password']);
            }
            if ($isSelf) {
                // Admins cannot lock themselves out
                unset($data['role'], $data['status']);
            }
            $data['role'] ??= $user->role;
            $data = $this->onlySelectedProfile($data);

            $user = $this->Users->patchEntity($user, $data, ['associated' => ['Lecturers', 'Students', 'Organisations']]);
            if ($user->role === User::ROLE_ORGANISATION && $user->status === User::STATUS_ACTIVE && $user->organisation && !$user->organisation->approved_at) {
                $user->organisation->approved_at = \Cake\I18n\DateTime::now();
            }

            $saved = $this->Users->getConnection()->transactional(function () use ($user, $oldRole) {
                if (!$this->Users->save($user, ['associated' => ['Lecturers', 'Students', 'Organisations']])) {
                    return false;
                }
                // Role changed: remove the profile that belonged to the old role
                if ($oldRole !== $user->role && isset(self::PROFILES[$oldRole])) {
                    $table = self::PROFILES[$oldRole][1];
                    if ($table === 'Lecturers') {
                        $lecturerIds = $this->fetchTable('Lecturers')->find()->select(['id'])->where(['user_id' => $user->id]);
                        $this->fetchTable('Classrooms')->updateAll(['lecturer_id' => null], ['lecturer_id IN' => $lecturerIds]);
                    }
                    $this->fetchTable($table)->deleteAll(['user_id' => $user->id]);
                }

                return true;
            });

            if ($saved) {
                $this->ActivityLog->record('update', sprintf('Updated user: %s (%s)', $user->name, $user->email));
                $this->Flash->success(__('User {0} has been updated.', $user->name));

                return $this->redirect(['action' => 'view', $user->id]);
            }
            $this->Flash->error(__('The user could not be saved. Please check the highlighted fields.'));
        }
        $this->setFormOptions();
        $this->set(compact('user', 'isSelf'));

        return null;
    }

    /**
     * @param string|null $id User id
     * @return \Cake\Http\Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id, contain: ['Lecturers']);

        if ($user->id === $this->currentUser()->id) {
            $this->Flash->error(__('You cannot delete your own account.'));

            return $this->redirect(['action' => 'index']);
        }

        $deleted = $this->Users->getConnection()->transactional(function () use ($user) {
            if ($user->lecturer) {
                $this->fetchTable('Classrooms')->updateAll(['lecturer_id' => null], ['lecturer_id' => $user->lecturer->id]);
            }
            $this->fetchTable('ActivityLogs')->updateAll(['user_id' => null], ['user_id' => $user->id]);

            return $this->Users->delete($user);
        });

        if ($deleted) {
            $this->ActivityLog->record('delete', sprintf('Deleted %s account: %s (%s)', $user->role, $user->name, $user->email));
            $this->Flash->success(__('User {0} has been deleted.', $user->name));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Activate / deactivate an account with one click.
     *
     * @param string|null $id User id
     * @return \Cake\Http\Response
     */
    public function toggleStatus(?string $id = null): Response
    {
        $this->request->allowMethod(['post']);
        $user = $this->Users->get($id, contain: ['Organisations']);
        if ($user->id === $this->currentUser()->id) {
            $this->Flash->error(__('You cannot deactivate your own account.'));

            return $this->redirect($this->referer(['action' => 'index'], true));
        }

        $user->status = $user->status === User::STATUS_ACTIVE ? User::STATUS_INACTIVE : User::STATUS_ACTIVE;
        if ($user->status === User::STATUS_ACTIVE && $user->organisation && !$user->organisation->approved_at) {
            $user->organisation->approved_at = \Cake\I18n\DateTime::now();
            $user->setDirty('organisation', true);
        }
        if ($this->Users->save($user, ['associated' => ['Organisations']])) {
            $verb = $user->status === User::STATUS_ACTIVE ? 'Activated' : 'Deactivated';
            $this->ActivityLog->record('update', sprintf('%s account: %s', $verb, $user->email));
            $this->Flash->success(__('{0} {1}.', $verb, $user->name));
        } else {
            $this->Flash->error(__('Status could not be changed.'));
        }

        return $this->redirect($this->referer(['action' => 'index'], true));
    }

    /**
     * Unlock an account that was locked after too many wrong passwords.
     *
     * @param string|null $id User id
     * @return \Cake\Http\Response
     */
    public function unlock(?string $id = null): Response
    {
        $this->request->allowMethod(['post']);
        $user = $this->Users->get($id);
        $this->Users->updateAll(['failed_attempts' => 0, 'locked_until' => null], ['id' => $user->id]);
        $this->ActivityLog->record('update', sprintf('Unlocked account: %s', $user->email));
        $this->Flash->success(__('{0} has been unlocked.', $user->name));

        return $this->redirect($this->referer(['action' => 'view', $user->id], true));
    }

    /**
     * Export the (filtered) user list to PDF.
     *
     * @return \Cake\Http\Response
     */
    public function exportPdf(): Response
    {
        $filters = $this->filters();
        $users = $this->Users->find('search', ...$filters)
            ->contain(['Lecturers', 'Students', 'Organisations'])
            ->orderBy(['Users.role' => 'ASC', 'Users.name' => 'ASC'])
            ->all();

        $this->ActivityLog->record('export', sprintf('Exported user list to PDF (%d records)', $users->count()));

        return (new PdfExporter())->download(
            $this,
            'Admin/Users/pdf',
            compact('users', 'filters'),
            'users-' . date('Ymd-His') . '.pdf',
            'landscape',
        );
    }

    /**
     * Search values from the query string.
     *
     * @return array{q: string, role: string, status: string}
     */
    private function filters(): array
    {
        return [
            'q' => trim((string)$this->request->getQuery('q')),
            'role' => (string)$this->request->getQuery('role'),
            'status' => (string)$this->request->getQuery('status'),
        ];
    }

    /**
     * Keep only the profile fields for the chosen role
     * (e.g. a student does not get a lecturer row).
     *
     * @param array<string, mixed> $data Request data
     * @return array<string, mixed>
     */
    private function onlySelectedProfile(array $data): array
    {
        $role = (string)($data['role'] ?? '');
        foreach (self::PROFILES as $profileRole => [$key]) {
            if ($profileRole !== $role) {
                unset($data[$key]);
            }
        }
        if ($role === User::ROLE_STUDENT && isset($data['student']['classroom_id']) && $data['student']['classroom_id'] === '') {
            $data['student']['classroom_id'] = null;
        }

        return $data;
    }

    /**
     * Dropdown values for the add/edit form.
     *
     * @return void
     */
    private function setFormOptions(): void
    {
        $this->set('roles', User::roles());
        $this->set('statuses', User::statuses());
        $this->set('classrooms', $this->fetchTable('Classrooms')->dropdownList());
    }
}
