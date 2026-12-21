<?php
/**
 * Class details, student list and "add students".
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Classroom $classroom
 * @var array<int, string> $unassigned
 */
$this->assign('title', $classroom->code);
?>
<div class="page-header">
    <div>
        <h1><?= h($classroom->code) ?> <span class="text-secondary fw-normal fs-5">&middot; <?= h($classroom->course_code) ?></span></h1>
        <div class="subtitle"><?= h($classroom->course_name) ?> &middot; Semester <?= h($classroom->semester) ?></div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= $this->Html->link('<i class="bi bi-pencil me-1"></i>Edit', ['action' => 'edit', $classroom->id], ['class' => 'btn btn-primary', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="bi bi-file-earmark-pdf me-1"></i>Class list PDF', ['action' => 'exportPdf', $classroom->id], ['class' => 'btn btn-outline-danger', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="bi bi-trash me-1"></i>Delete', ['action' => 'delete', $classroom->id], [
            'class' => 'btn btn-outline-danger', 'escapeTitle' => false,
            'confirm' => __('Delete class {0}? Students stay in the system but will have no class.', $classroom->code),
        ]) ?>
        <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Classes', ['action' => 'index'], ['class' => 'btn btn-light', 'escape' => false]) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Class info</div>
            <div class="card-body">
                <dl class="details mb-0">
                    <dt>Lecturer</dt>
                    <dd><?= $classroom->lecturer
                        ? $this->Html->link($classroom->lecturer->user->name, ['controller' => 'Lecturers', 'action' => 'view', $classroom->lecturer->id])
                        : '<span class="text-secondary">Not assigned</span>' ?></dd>
                    <dt>Students</dt><dd><?= count($classroom->students) ?></dd>
                    <dt>Description</dt><dd><?= nl2br(h($classroom->description ?: '-')) ?></dd>
                    <dt>Created</dt><dd><?= $classroom->created->format('d M Y') ?></dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-person-plus me-1"></i>Add students</div>
            <div class="card-body">
                <?php if ($unassigned) : ?>
                    <?= $this->Form->create(null, ['url' => ['action' => 'addStudents', $classroom->id]]) ?>
                        <?= $this->Form->control('student_ids', [
                            'type' => 'select', 'multiple' => true, 'options' => $unassigned, 'label' => 'Students without a class',
                            'size' => min(8, max(3, count($unassigned))), 'help' => 'Hold Ctrl (Cmd on Mac) to choose more than one.',
                        ]) ?>
                        <?= $this->Form->button('Add to class', ['class' => 'btn btn-primary w-100']) ?>
                    <?= $this->Form->end() ?>
                <?php else : ?>
                    <p class="text-secondary small mb-2">Every student already has a class.</p>
                    <?= $this->Html->link('Create a student account', ['controller' => 'Users', 'action' => 'add'], ['class' => 'small']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Students (<?= count($classroom->students) ?>)</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>#</th><th>Student</th><th>Student no.</th><th class="d-none d-md-table-cell">Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($classroom->students as $i => $s) : ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <?= $this->Html->link($s->user->name, ['controller' => 'Users', 'action' => 'view', $s->user->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                                <div class="small text-secondary"><?= h($s->user->email) ?></div>
                            </td>
                            <td><?= h($s->student_no) ?></td>
                            <td class="d-none d-md-table-cell"><?= $this->statusBadge($s->user->status) ?></td>
                            <td class="table-actions">
                                <?= $this->Form->postLink('<i class="bi bi-box-arrow-right"></i><span class="btn-label ms-1">Remove</span>', ['action' => 'removeStudent', $classroom->id, $s->id], [
                                    'class' => 'btn btn-sm btn-light text-danger', 'escapeTitle' => false,
                                    'confirm' => __('Remove {0} from this class?', $s->user->name),
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$classroom->students) : ?><tr><td colspan="5" class="text-secondary text-center py-4">No students in this class yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
