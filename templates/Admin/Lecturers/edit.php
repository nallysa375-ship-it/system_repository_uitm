<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Lecturer $lecturer
 */
$this->assign('title', 'Edit Lecturer');
?>
<div class="page-header">
    <div>
        <h1>Edit Lecturer</h1>
        <div class="subtitle"><?= h($lecturer->user->getOriginal('name')) ?> &middot; <?= h($lecturer->getOriginal('staff_no')) ?></div>
    </div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', ['action' => 'view', $lecturer->id], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>
<?= $this->element('admin/lecturer_form') ?>
