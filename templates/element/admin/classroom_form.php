<?php
/**
 * Add/edit class form.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Classroom $classroom
 * @var array<int, string> $lecturers
 */
$isNew = $classroom->isNew();
?>
<?= $this->Form->create($classroom, ['novalidate' => true]) ?>
<div class="card" style="max-width: 820px">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-4"><?= $this->Form->control('code', ['label' => 'Class code', 'placeholder' => 'e.g. CDIM2625A', 'required' => true]) ?></div>
            <div class="col-md-4"><?= $this->Form->control('course_code', ['label' => 'Course code', 'placeholder' => 'e.g. IMS566', 'required' => true]) ?></div>
            <div class="col-md-4"><?= $this->Form->control('semester', ['placeholder' => 'e.g. 20264', 'required' => true, 'maxlength' => 5]) ?></div>
            <div class="col-12"><?= $this->Form->control('course_name', ['label' => 'Course name', 'required' => true]) ?></div>
            <div class="col-md-6"><?= $this->Form->control('lecturer_id', ['label' => 'Lecturer', 'options' => $lecturers, 'empty' => '-- not assigned --']) ?></div>
            <div class="col-12"><?= $this->Form->control('description', ['type' => 'textarea', 'rows' => 2, 'placeholder' => 'e.g. Group A - Tuesday & Thursday']) ?></div>
        </div>
        <div class="d-flex gap-2">
            <?= $this->Form->button('<i class="bi bi-check2 me-1"></i>' . ($isNew ? 'Create class' : 'Save changes'), ['class' => 'btn btn-primary', 'escapeTitle' => false]) ?>
            <?= $this->Html->link('Cancel', $isNew ? ['action' => 'index'] : ['action' => 'view', $classroom->id], ['class' => 'btn btn-light']) ?>
        </div>
    </div>
</div>
<?= $this->Form->end() ?>
