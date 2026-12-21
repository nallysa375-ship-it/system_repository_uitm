<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Classroom $classroom
 */
$this->assign('title', 'Edit Class');
?>
<div class="page-header">
    <div><h1>Edit Class</h1><div class="subtitle"><?= h($classroom->getOriginal('code')) ?></div></div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', ['action' => 'view', $classroom->id], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>
<?= $this->element('admin/classroom_form') ?>
