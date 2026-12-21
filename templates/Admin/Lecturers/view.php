<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Lecturer $lecturer
 */
$this->assign('title', $lecturer->user->name);
?>
<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        <span class="avatar avatar-lg"><?= h($lecturer->user->initials) ?></span>
        <div>
            <h1><?= h($lecturer->user->name) ?></h1>
            <div class="subtitle"><?= h($lecturer->position ?: 'Lecturer') ?> &middot; <?= h($lecturer->staff_no) ?> <?= $this->statusBadge($lecturer->user->status) ?></div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= $this->Html->link('<i class="bi bi-pencil me-1"></i>Edit', ['action' => 'edit', $lecturer->id], ['class' => 'btn btn-primary', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="bi bi-plus-lg me-1"></i>New class', ['controller' => 'Classrooms', 'action' => 'add', '?' => ['lecturer_id' => $lecturer->id]], ['class' => 'btn btn-outline-primary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="bi bi-trash me-1"></i>Delete', ['action' => 'delete', $lecturer->id], [
            'class' => 'btn btn-outline-danger', 'escapeTitle' => false,
            'confirm' => __('Delete lecturer {0}? Their login account is removed and their classes will have no lecturer.', $lecturer->user->name),
        ]) ?>
        <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Lecturers', ['action' => 'index'], ['class' => 'btn btn-light', 'escape' => false]) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Contact</div>
            <div class="card-body">
                <dl class="details mb-0">
                    <dt>Email</dt><dd><?= h($lecturer->user->email) ?></dd>
                    <dt>Phone</dt><dd><?= h($lecturer->user->phone ?: '-') ?></dd>
                    <dt>Department</dt><dd><?= h($lecturer->department ?: '-') ?></dd>
                    <dt>Last login</dt><dd><?= $lecturer->user->last_login ? $lecturer->user->last_login->format('d M Y, h:i A') : 'Never' ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Classes taught (<?= count($lecturer->classrooms) ?>)</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Class</th><th>Course</th><th>Semester</th><th class="text-center">Students</th></tr></thead>
                    <tbody>
                    <?php foreach ($lecturer->classrooms as $c) : ?>
                        <tr>
                            <td><?= $this->Html->link($c->code, ['controller' => 'Classrooms', 'action' => 'view', $c->id], ['class' => 'fw-semibold text-decoration-none']) ?></td>
                            <td><?= h($c->course_code) ?> <span class="small text-secondary d-none d-md-inline">- <?= h($c->course_name) ?></span></td>
                            <td><?= h($c->semester) ?></td>
                            <td class="text-center"><?= count($c->students) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$lecturer->classrooms) : ?><tr><td colspan="4" class="text-secondary text-center py-4">No classes assigned.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
