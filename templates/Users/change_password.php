<?php
/**
 * Change my password.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Change Password');
?>
<div class="page-header">
    <div>
        <h1>Change Password</h1>
        <div class="subtitle">Use at least 8 characters with a letter and a number.</div>
    </div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', ['action' => 'profile'], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>

<div class="card" style="max-width: 520px">
    <div class="card-body p-4">
        <?= $this->Form->create($user, ['novalidate' => true]) ?>
            <?= $this->Form->control('current_password', ['type' => 'password', 'value' => '', 'label' => 'Current password', 'required' => true, 'autocomplete' => 'current-password']) ?>
            <?= $this->Form->control('password', ['type' => 'password', 'value' => '', 'label' => 'New password', 'required' => true, 'autocomplete' => 'new-password']) ?>
            <?= $this->Form->control('confirm_password', ['type' => 'password', 'value' => '', 'label' => 'Confirm new password', 'required' => true, 'autocomplete' => 'new-password']) ?>
            <?= $this->Form->button('<i class="bi bi-shield-lock me-1"></i>Update password', ['class' => 'btn btn-primary', 'escapeTitle' => false]) ?>
        <?= $this->Form->end() ?>
    </div>
</div>
