<?php
/**
 * Add/edit lecturer form (login account + lecturer details).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Lecturer $lecturer
 * @var array<string, string>|null $statuses
 */
$isNew = $lecturer->isNew();
?>
<?= $this->Form->create($lecturer, ['novalidate' => true]) ?>
<div class="card" style="max-width: 900px">
    <div class="card-body p-4">
        <div class="form-section-title">Lecturer details</div>
        <div class="row">
            <div class="col-md-4"><?= $this->Form->control('staff_no', ['label' => 'Staff no.', 'required' => true]) ?></div>
            <div class="col-md-5"><?= $this->Form->control('department', ['placeholder' => 'e.g. Faculty of Information Science']) ?></div>
            <div class="col-md-3"><?= $this->Form->control('position', ['placeholder' => 'e.g. Senior Lecturer']) ?></div>
        </div>

        <div class="form-section-title mt-2">Login account</div>
        <div class="row">
            <div class="col-md-6"><?= $this->Form->control('user.name', ['label' => 'Full name', 'required' => true]) ?></div>
            <div class="col-md-6"><?= $this->Form->control('user.phone', ['label' => 'Phone']) ?></div>
            <div class="col-md-<?= $isNew ? '12' : '8' ?>"><?= $this->Form->control('user.email', ['type' => 'email', 'label' => 'Email', 'required' => true, 'autocomplete' => 'off']) ?></div>
            <?php if (!$isNew) : ?>
                <div class="col-md-4"><?= $this->Form->control('user.status', ['label' => 'Status', 'options' => $statuses]) ?></div>
            <?php endif; ?>
            <div class="col-md-6"><?= $this->Form->control('user.password', [
                'type' => 'password', 'value' => '', 'label' => $isNew ? 'Password' : 'New password', 'required' => $isNew, 'autocomplete' => 'new-password',
                'help' => $isNew ? 'At least 8 characters with a letter and a number.' : 'Leave empty to keep the current password.',
            ]) ?></div>
            <div class="col-md-6"><?= $this->Form->control('user.confirm_password', ['type' => 'password', 'value' => '', 'label' => 'Confirm password', 'required' => $isNew, 'autocomplete' => 'new-password']) ?></div>
        </div>

        <div class="d-flex gap-2 mt-2">
            <?= $this->Form->button('<i class="bi bi-check2 me-1"></i>' . ($isNew ? 'Add lecturer' : 'Save changes'), ['class' => 'btn btn-primary', 'escapeTitle' => false]) ?>
            <?= $this->Html->link('Cancel', $isNew ? ['action' => 'index'] : ['action' => 'view', $lecturer->id], ['class' => 'btn btn-light']) ?>
        </div>
    </div>
</div>
<?= $this->Form->end() ?>
