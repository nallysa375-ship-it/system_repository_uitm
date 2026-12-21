<?php
/**
 * Shared add/edit form for users. The extra fields change with the role.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var array<string, string> $roles
 * @var array<string, string> $statuses
 * @var array<int, string> $classrooms
 * @var bool $isSelf
 */
$isNew = $user->isNew();
$isSelf ??= false;
?>
<?= $this->Form->create($user, ['novalidate' => true]) ?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="form-section-title">Account</div>
                <div class="row">
                    <div class="col-md-7"><?= $this->Form->control('name', ['label' => 'Full name', 'required' => true]) ?></div>
                    <div class="col-md-5"><?= $this->Form->control('phone', ['placeholder' => 'e.g. 012-3456789']) ?></div>
                    <div class="col-12"><?= $this->Form->control('email', ['type' => 'email', 'required' => true, 'autocomplete' => 'off']) ?></div>
                    <div class="col-md-6"><?= $this->Form->control('role', [
                        'options' => $roles, 'empty' => $isNew ? '-- choose role --' : false, 'data-role-switch' => true,
                        'disabled' => $isSelf, 'required' => true,
                        'help' => $isSelf ? 'You cannot change your own role.' : null,
                    ]) ?></div>
                    <div class="col-md-6"><?= $this->Form->control('status', [
                        'options' => $statuses, 'default' => 'active', 'disabled' => $isSelf, 'required' => true,
                    ]) ?></div>
                    <div class="col-md-6"><?= $this->Form->control('password', [
                        'type' => 'password', 'value' => '', 'required' => $isNew, 'autocomplete' => 'new-password',
                        'label' => $isNew ? 'Password' : 'New password',
                        'help' => $isNew ? 'At least 8 characters with a letter and a number.' : 'Leave empty to keep the current password.',
                    ]) ?></div>
                    <div class="col-md-6"><?= $this->Form->control('confirm_password', [
                        'type' => 'password', 'value' => '', 'required' => $isNew, 'autocomplete' => 'new-password', 'label' => 'Confirm password',
                    ]) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="text-secondary small" data-role-section="admin"><i class="bi bi-info-circle me-1"></i>Admins have no extra details.</div>
                <div class="text-secondary small" data-role-section=""><i class="bi bi-arrow-left me-1"></i>Choose a role to see its extra details.</div>

                <div data-role-section="lecturer">
                    <div class="form-section-title">Lecturer details</div>
                    <?= $this->Form->control('lecturer.staff_no', ['label' => 'Staff no.', 'required' => true]) ?>
                    <?= $this->Form->control('lecturer.department', ['placeholder' => 'e.g. Faculty of Information Science']) ?>
                    <?= $this->Form->control('lecturer.position', ['placeholder' => 'e.g. Senior Lecturer']) ?>
                </div>

                <div data-role-section="student">
                    <div class="form-section-title">Student details</div>
                    <?= $this->Form->control('student.student_no', ['label' => 'Student no.', 'required' => true]) ?>
                    <?= $this->Form->control('student.programme', ['placeholder' => 'e.g. CDIM262']) ?>
                    <?= $this->Form->control('student.classroom_id', ['label' => 'Class', 'options' => $classrooms, 'empty' => '-- no class yet --']) ?>
                </div>

                <div data-role-section="organisation">
                    <div class="form-section-title">Organisation details</div>
                    <?= $this->Form->control('organisation.company_name', ['label' => 'Company name', 'required' => true]) ?>
                    <?= $this->Form->control('organisation.registration_no', ['label' => 'Registration no. (SSM)', 'required' => true]) ?>
                    <?= $this->Form->control('organisation.industry') ?>
                    <?= $this->Form->control('organisation.website', ['type' => 'url', 'placeholder' => 'https://']) ?>
                    <?= $this->Form->control('organisation.address', ['type' => 'textarea', 'rows' => 2]) ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <?= $this->Form->button('<i class="bi bi-check2 me-1"></i>' . ($isNew ? 'Create user' : 'Save changes'), ['class' => 'btn btn-primary', 'escapeTitle' => false]) ?>
    <?= $this->Html->link('Cancel', $isNew ? ['action' => 'index'] : ['action' => 'view', $user->id], ['class' => 'btn btn-light']) ?>
</div>
<?= $this->Form->end() ?>
