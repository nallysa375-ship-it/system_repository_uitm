<?php
/**
 * Edit my profile.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Edit Profile');
?>
<div class="page-header">
    <div>
        <h1>Edit Profile</h1>
        <div class="subtitle">Role, status and ID numbers can only be changed by the admin.</div>
    </div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', ['action' => 'profile'], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>

<div class="card" style="max-width: 820px">
    <div class="card-body p-4">
        <?= $this->Form->create($user, ['novalidate' => true]) ?>
            <div class="form-section-title">Account</div>
            <div class="row">
                <div class="col-md-6"><?= $this->Form->control('name', ['label' => 'Full name']) ?></div>
                <div class="col-md-6"><?= $this->Form->control('phone') ?></div>
                <div class="col-12"><?= $this->Form->control('email', ['type' => 'email', 'help' => 'You will use this email to log in.']) ?></div>
            </div>

            <?php if ($user->lecturer) : ?>
                <div class="form-section-title">Lecturer details</div>
                <div class="row">
                    <div class="col-md-4"><?= $this->Form->control('lecturer.staff_no', ['label' => 'Staff no.', 'disabled' => true]) ?></div>
                    <div class="col-md-4"><?= $this->Form->control('lecturer.department') ?></div>
                    <div class="col-md-4"><?= $this->Form->control('lecturer.position') ?></div>
                </div>
            <?php elseif ($user->student) : ?>
                <div class="form-section-title">Student details</div>
                <div class="row">
                    <div class="col-md-4"><?= $this->Form->control('student.student_no', ['label' => 'Student no.', 'disabled' => true]) ?></div>
                    <div class="col-md-8"><?= $this->Form->control('student.programme') ?></div>
                </div>
            <?php elseif ($user->organisation) : ?>
                <div class="form-section-title">Organisation details</div>
                <div class="row">
                    <div class="col-md-7"><?= $this->Form->control('organisation.company_name', ['label' => 'Company name']) ?></div>
                    <div class="col-md-5"><?= $this->Form->control('organisation.registration_no', ['label' => 'Registration no.', 'disabled' => true]) ?></div>
                    <div class="col-md-6"><?= $this->Form->control('organisation.industry') ?></div>
                    <div class="col-md-6"><?= $this->Form->control('organisation.website', ['type' => 'url']) ?></div>
                    <div class="col-12"><?= $this->Form->control('organisation.address', ['type' => 'textarea', 'rows' => 2]) ?></div>
                </div>
            <?php endif; ?>

            <div class="d-flex gap-2 mt-2">
                <?= $this->Form->button('<i class="bi bi-check2 me-1"></i>Save changes', ['class' => 'btn btn-primary', 'escapeTitle' => false]) ?>
                <?= $this->Html->link('Cancel', ['action' => 'profile'], ['class' => 'btn btn-light']) ?>
            </div>
        <?= $this->Form->end() ?>
    </div>
</div>
