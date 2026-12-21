<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Add Class');
?>
<div class="page-header">
    <div><h1>Add Class</h1><div class="subtitle">Create a class and assign its lecturer.</div></div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', ['action' => 'index'], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>
<?= $this->element('admin/classroom_form') ?>
