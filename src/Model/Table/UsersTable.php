<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\User;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users table - login accounts for every role.
 *
 * @property \App\Model\Table\LecturersTable&\Cake\ORM\Association\HasOne $Lecturers
 * @property \App\Model\Table\StudentsTable&\Cake\ORM\Association\HasOne $Students
 * @property \App\Model\Table\OrganisationsTable&\Cake\ORM\Association\HasOne $Organisations
 * @property \App\Model\Table\ActivityLogsTable&\Cake\ORM\Association\HasMany $ActivityLogs
 */
class UsersTable extends Table
{
    /**
     * @param array<string, mixed> $config Config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        // A user has ONE profile row depending on role. Deleting the user
        // deletes that profile too.
        $this->hasOne('Lecturers', ['dependent' => true]);
        $this->hasOne('Students', ['dependent' => true]);
        $this->hasOne('Organisations', ['dependent' => true]);
        $this->hasMany('ActivityLogs');
    }

    /**
     * Validation for every user form.
     *
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Please enter the full name.');

        $validator
            ->email('email', false, 'Please enter a valid email address.')
            ->maxLength('email', 150)
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'Please enter an email address.');

        $validator
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'Please enter a password.', 'create')
            ->minLength('password', 8, 'Password must be at least 8 characters.')
            ->add('password', 'strength', [
                'rule' => fn($value) => (bool)preg_match('/[A-Za-z]/', (string)$value) && (bool)preg_match('/\d/', (string)$value),
                'message' => 'Password must contain at least one letter and one number.',
            ]);

        // Only checked when the form has a confirm_password field
        $validator
            ->sameAs('confirm_password', 'password', 'Passwords do not match.');

        $validator
            ->inList('role', array_keys(User::roles()), 'Please choose a valid role.')
            ->notEmptyString('role');

        $validator
            ->inList('status', array_keys(User::statuses()), 'Please choose a valid status.')
            ->notEmptyString('status');

        $validator
            ->allowEmptyString('phone')
            ->add('phone', 'format', [
                'rule' => ['custom', '/^[0-9+\-\s]{9,15}$/'],
                'message' => 'Phone number should be 9-15 digits (e.g. 012-3456789).',
            ]);

        return $validator;
    }

    /**
     * Database-level rules.
     *
     * @param \Cake\ORM\RulesChecker $rules Rules
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email'], 'This email is already registered.'));

        return $rules;
    }

    /**
     * Normalise email before validation (trim + lowercase).
     *
     * @param \Cake\Event\EventInterface<\Cake\ORM\Table> $event Event
     * @param \ArrayObject<string, mixed> $data Data
     * @param \ArrayObject<string, mixed> $options Options
     * @return void
     */
    public function beforeMarshal(\Cake\Event\EventInterface $event, \ArrayObject $data, \ArrayObject $options): void
    {
        if (isset($data['email']) && is_string($data['email'])) {
            $data['email'] = strtolower(trim($data['email']));
        }
        if (isset($data['name']) && is_string($data['name'])) {
            $data['name'] = trim($data['name']);
        }
    }

    /**
     * Search + filter, used by the admin user list and the PDF export.
     * Options: q (name / email / phone), role, status.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query
     * @param string|null $q Keyword
     * @param string|null $role Role filter
     * @param string|null $status Status filter
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findSearch(SelectQuery $query, ?string $q = null, ?string $role = null, ?string $status = null): SelectQuery
    {
        $q = trim((string)$q);
        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(['OR' => [
                'Users.name LIKE' => $like,
                'Users.email LIKE' => $like,
                'Users.phone LIKE' => $like,
            ]]);
        }
        if ($role && array_key_exists($role, User::roles())) {
            $query->where(['Users.role' => $role]);
        }
        if ($status && array_key_exists($status, User::statuses())) {
            $query->where(['Users.status' => $status]);
        }

        return $query;
    }

    /**
     * Wrong password: count it and lock the account after too many tries.
     *
     * @param \App\Model\Entity\User $user User
     * @return bool True when the account just became locked
     */
    public function registerFailedLogin(User $user): bool
    {
        $attempts = (int)$user->failed_attempts + 1;
        $locked = $attempts >= User::MAX_FAILED_ATTEMPTS;
        $this->updateAll(
            [
                'failed_attempts' => $locked ? 0 : $attempts,
                'locked_until' => $locked ? \Cake\I18n\DateTime::now()->addMinutes(User::LOCK_MINUTES) : $user->locked_until,
            ],
            ['id' => $user->id],
        );

        return $locked;
    }

    /**
     * Successful login: reset counters and remember the time.
     *
     * @param \App\Model\Entity\User $user User
     * @return void
     */
    public function registerSuccessfulLogin(User $user): void
    {
        $this->updateAll(
            ['failed_attempts' => 0, 'locked_until' => null, 'last_login' => \Cake\I18n\DateTime::now()],
            ['id' => $user->id],
        );
    }
}
