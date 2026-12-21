<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Edit User');
?>
<div class="page-header">
    <div>
        <h1>Edit User</h1>
        <div class="subtitle"><?= h($user->getOriginal('name')) ?> &middot; <?= h($user->getOriginal('email')) ?></div>
    </div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', ['action' => 'view', $user->id], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>
<?= $this->element('admin/user_form') ?>
