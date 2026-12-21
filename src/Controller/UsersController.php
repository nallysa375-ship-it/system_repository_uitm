<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Users controller (public + "my account" pages).
 *
 *  - login()          one login form for all roles, role is detected automatically
 *  - logout()
 *  - register()       organisation (company) self-registration -> pending approval
 *  - profile()        view own profile
 *  - editProfile()    edit own profile
 *  - changePassword() change own password
 *
 * Admin management of users lives in Admin\UsersController.
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Pages that guests may open.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Event
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['login', 'register', 'logout']);
    }

    /**
     * Login with AUTO ROLE DETECTION.
     *
     * The user only types email + password. After the password is verified,
     * the system reads `users.role` and sends the user to:
     *   admin -> /admin, lecturer -> /lecturer, student -> /student,
     *   organisation -> /organisation
     *
     * Extra security:
     *   - 5 wrong passwords in a row lock the account for 15 minutes
     *   - pending (not yet approved) and inactive accounts cannot log in
     *   - every success / failure is written to the activity log
     *
     * @return \Cake\Http\Response|null
     */
    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $this->viewBuilder()->setLayout('auth');

        $result = $this->Authentication->getResult();
        $email = strtolower(trim((string)$this->request->getData('email')));

        // Already logged in and just opening the page -> go to dashboard
        if ($this->request->is('get')) {
            $user = $this->currentUser();
            if ($user !== null && $user->status === User::STATUS_ACTIVE) {
                return $this->redirect($user->dashboardUrl());
            }

            return null;
        }

        // ---- POST: the form was submitted ----
        if ($email === '' || (string)$this->request->getData('password') === '') {
            $this->Flash->error(__('Please enter your email and password.'));

            return null;
        }

        /** @var \App\Model\Entity\User|null $account */
        $account = $this->Users->find()->where(['Users.email' => $email])->first();

        // Locked accounts cannot log in, even with the right password
        if ($account !== null && $account->isLocked()) {
            $this->Authentication->logout();
            $this->ActivityLog->record('login_failed', "Login blocked, account locked: {$email}", 'Auth', $account);
            $this->Flash->error(__(
                'This account is locked because of too many wrong passwords. Try again in {0} minute(s).',
                $account->lockMinutesLeft(),
            ));

            return null;
        }

        if ($result !== null && $result->isValid()) {
            /** @var \App\Model\Entity\User $user */
            $user = $this->Authentication->getIdentity()->getOriginalData();

            if ($user->status === User::STATUS_PENDING) {
                $this->Authentication->logout();
                $this->ActivityLog->record('login_failed', 'Login blocked, account pending approval', 'Auth', $user);
                $this->Flash->warning(__('Your registration is still waiting for admin approval. You will be able to log in once it is approved.'));

                return null;
            }
            if ($user->status !== User::STATUS_ACTIVE) {
                $this->Authentication->logout();
                $this->ActivityLog->record('login_failed', 'Login blocked, account inactive', 'Auth', $user);
                $this->Flash->error(__('Your account has been deactivated. Please contact the administrator.'));

                return null;
            }

            // Success
            $this->Users->registerSuccessfulLogin($user);
            $this->ActivityLog->record('login', sprintf('Logged in as %s', $user->role), 'Auth', $user);
            $this->Flash->success(__('Welcome back, {0}! You are logged in as {1}.', $user->name, $user->role_label));

            return $this->redirect($this->loginTarget($user));
        }

        // Wrong email or password
        if ($account !== null) {
            $justLocked = $this->Users->registerFailedLogin($account);
            if ($justLocked) {
                $this->ActivityLog->record('locked', sprintf('Account locked after %d failed logins', User::MAX_FAILED_ATTEMPTS), 'Auth', $account);
                $this->Flash->error(__(
                    'Too many wrong passwords. This account is locked for {0} minutes.',
                    User::LOCK_MINUTES,
                ));

                return null;
            }
            $this->ActivityLog->record('login_failed', 'Wrong password', 'Auth', $account);
            $left = User::MAX_FAILED_ATTEMPTS - ((int)$account->failed_attempts + 1);
            if ($left <= 2) {
                $this->Flash->error(__('Invalid email or password. {0} attempt(s) left before the account is locked.', $left));

                return null;
            }
        } else {
            $this->ActivityLog->record('login_failed', "Unknown email: {$email}", 'Auth', false); // false = no user
        }
        $this->Flash->error(__('Invalid email or password.'));

        return null;
    }

    /**
     * Where to go after login. If the user was sent to the login page from a
     * protected page, go back there - but only if that page belongs to the
     * user's own role. Otherwise go to the role's dashboard.
     *
     * @param \App\Model\Entity\User $user User
     * @return array<string, mixed>|string
     */
    private function loginTarget(User $user): array|string
    {
        $target = $this->Authentication->getLoginRedirect();
        if (!$target || !str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return $user->dashboardUrl();
        }

        $path = (string)parse_url($target, PHP_URL_PATH);
        $base = (string)$this->request->getAttribute('base');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $first = strtolower(explode('/', trim($path, '/'))[0] ?? '');
        $rolePrefixes = array_keys(User::roles());
        if (in_array($first, $rolePrefixes, true) && $first !== $user->role) {
            return $user->dashboardUrl();
        }
        if (in_array($first, ['login', 'register', 'logout'], true)) {
            return $user->dashboardUrl();
        }

        return $target;
    }

    /**
     * Logout.
     *
     * @return \Cake\Http\Response|null
     */
    public function logout(): ?Response
    {
        $user = $this->currentUser();
        if ($user !== null) {
            $this->ActivityLog->record('logout', 'Logged out', 'Auth', $user);
            $this->Authentication->logout();
            $this->Flash->success(__('You have been logged out. See you again!'));
        }

        return $this->redirect(['action' => 'login']);
    }

    /**
     * Organisation (company) registration.
     *
     * Creates a `users` row (role = organisation, status = pending) together
     * with its `organisations` row. Admin must approve before the company can
     * log in.
     *
     * @return \Cake\Http\Response|null
     */
    public function register(): ?Response
    {
        $this->viewBuilder()->setLayout('auth');
        if ($this->currentUser() !== null) {
            return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        }

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $user = $this->Users->newEntity($data, [
                'associated' => ['Organisations'],
                // Guests can never choose their own role or status
                'accessibleFields' => ['role' => false, 'status' => false],
            ]);
            $user->role = User::ROLE_ORGANISATION;
            $user->status = User::STATUS_PENDING;

            if (empty($data['agree'])) {
                $user->setError('agree', [__('Please agree to the terms to continue.')]);
            }
            if (empty($data['organisation'])) {
                $user->setError('company_details', [__('Please fill in the company details.')]);
            }

            if (!$user->hasErrors() && $this->Users->save($user, ['associated' => ['Organisations']])) {
                $this->ActivityLog->record(
                    'register',
                    sprintf('New organisation registered: %s', $user->organisation->company_name),
                    'Organisations',
                    $user,
                );
                $this->Flash->success(__('Thank you! Your registration has been submitted. You can log in once the admin approves it.'));

                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error(__('Registration could not be submitted. Please check the highlighted fields.'));
        }
        $this->set(compact('user'));

        return null;
    }

    /**
     * My profile.
     *
     * @return void
     */
    public function profile(): void
    {
        $user = $this->Users->get($this->currentUser()->id, contain: [
            'Lecturers' => ['Classrooms'],
            'Students' => ['Classrooms' => ['Lecturers' => ['Users']]],
            'Organisations',
        ]);
        $recentLogs = $this->fetchTable('ActivityLogs')->find()
            ->where(['user_id' => $user->id])
            ->orderBy(['created' => 'DESC', 'id' => 'DESC'])
            ->limit(5)
            ->all();
        $this->set(compact('user', 'recentLogs'));
    }

    /**
     * Edit my profile. Role, status, staff/student number and class can
     * only be changed by the admin.
     *
     * @return \Cake\Http\Response|null
     */
    public function editProfile(): ?Response
    {
        $user = $this->Users->get($this->currentUser()->id, contain: ['Lecturers', 'Students', 'Organisations']);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $input = $this->request->getData();

            // Whitelist: only these fields can be changed by the user
            $data = array_intersect_key($input, array_flip(['name', 'email', 'phone']));
            if ($user->role === User::ROLE_LECTURER) {
                $data['lecturer'] = array_intersect_key((array)($input['lecturer'] ?? []), array_flip(['department', 'position']));
            } elseif ($user->role === User::ROLE_STUDENT) {
                $data['student'] = array_intersect_key((array)($input['student'] ?? []), array_flip(['programme']));
            } elseif ($user->role === User::ROLE_ORGANISATION) {
                $data['organisation'] = array_intersect_key(
                    (array)($input['organisation'] ?? []),
                    array_flip(['company_name', 'industry', 'address', 'website']),
                );
            }

            $user = $this->Users->patchEntity($user, $data, [
                'associated' => ['Lecturers', 'Students', 'Organisations'],
                'accessibleFields' => ['role' => false, 'status' => false, 'password' => false],
            ]);
            if ($this->Users->save($user)) {
                $this->ActivityLog->record('update', 'Updated own profile', 'Profile');
                $this->Flash->success(__('Your profile has been updated.'));

                return $this->redirect(['action' => 'profile']);
            }
            $this->Flash->error(__('Your profile could not be saved. Please check the highlighted fields.'));
        }
        $this->set(compact('user'));

        return null;
    }

    /**
     * Change my password (must type the current password first).
     *
     * @return \Cake\Http\Response|null
     */
    public function changePassword(): ?Response
    {
        $user = $this->Users->get($this->currentUser()->id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $current = (string)$this->request->getData('current_password');
            $hasher = new DefaultPasswordHasher();

            if (!$hasher->check($current, (string)$user->get('password'))) {
                $user->setError('current_password', [__('Your current password is not correct.')]);
                $this->Flash->error(__('Your current password is not correct.'));
            } elseif ((string)$this->request->getData('password') === '') {
                $user->setError('password', [__('Please enter a new password.')]);
                $this->Flash->error(__('Please enter a new password.'));
            } elseif ($current === (string)$this->request->getData('password')) {
                $user->setError('password', [__('New password must be different from the current password.')]);
                $this->Flash->error(__('New password must be different from the current password.'));
            } else {
                $user = $this->Users->patchEntity($user, [
                    'password' => (string)$this->request->getData('password'),
                    'confirm_password' => (string)$this->request->getData('confirm_password'),
                ], ['fields' => ['password', 'confirm_password']]);

                if (!$user->hasErrors() && $this->Users->save($user)) {
                    $this->ActivityLog->record('password_change', 'Changed own password', 'Profile');
                    $this->Flash->success(__('Your password has been changed.'));

                    return $this->redirect(['action' => 'profile']);
                }
                $this->Flash->error(__('Password could not be changed. Please check the highlighted fields.'));
            }
        }
        $this->set(compact('user'));

        return null;
    }
}
