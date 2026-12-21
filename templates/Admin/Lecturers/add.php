<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Lecturer $lecturer
 */
$this->assign('title', 'Add Lecturer');
?>
<div class="page-header">
    <div>
        <h1>Add Lecturer</h1>
        <div class="subtitle">Creates the lecturer's login account and staff details together.</div>
    </div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', ['action' => 'index'], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>
<?= $this->element('admin/lecturer_form') ?>
