<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Add User');
?>
<div class="page-header">
    <div>
        <h1>Add User</h1>
        <div class="subtitle">Create a login account. The user will log in with this email and password.</div>
    </div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back to users', ['action' => 'index'], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>
<?= $this->element('admin/user_form') ?>
