<?php
/**
 * Admin > Classes.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Classroom> $classrooms
 * @var array{q: string, semester: string, lecturerId: string} $filters
 * @var array<string, string> $semesters
 * @var array<int, string> $lecturers
 */
$this->assign('title', 'Classes');
$hasFilter = (bool)array_filter($filters);
?>
<div class="page-header">
    <div>
        <h1>Classes</h1>
        <div class="subtitle">Classes (kelas), their lecturer and students</div>
    </div>
    <?= $this->Html->link('<i class="bi bi-plus-lg me-1"></i>Add class', ['action' => 'add'], ['class' => 'btn btn-primary', 'escape' => false]) ?>
</div>

<?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query'], 'class' => 'filter-bar']) ?>
<div class="row g-2 align-items-end">
    <div class="col-md-4"><?= $this->Form->control('q', ['label' => 'Search', 'placeholder' => 'Class code, course code or name']) ?></div>
    <div class="col-6 col-md-2"><?= $this->Form->control('semester', ['options' => $semesters, 'empty' => 'All semesters']) ?></div>
    <div class="col-6 col-md-3"><?= $this->Form->control('lecturer_id', ['label' => 'Lecturer', 'options' => $lecturers, 'empty' => 'All lecturers']) ?></div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit"><i class="bi bi-search me-1"></i>Search</button>
        <?php if ($hasFilter) : ?><?= $this->Html->link('Clear', ['action' => 'index'], ['class' => 'btn btn-light']) ?><?php endif; ?>
    </div>
</div>
<?= $this->Form->end() ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Classrooms.code', 'Class') ?></th>
                    <th><?= $this->Paginator->sort('Classrooms.course_code', 'Course') ?></th>
                    <th><?= $this->Paginator->sort('Classrooms.semester', 'Semester') ?></th>
                    <th class="d-none d-md-table-cell">Lecturer</th>
                    <th class="text-center"><?= $this->Paginator->sort('student_count', 'Students') ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($classrooms as $c) : ?>
                <tr>
                    <td><?= $this->Html->link($c->code, ['action' => 'view', $c->id], ['class' => 'fw-semibold text-decoration-none']) ?></td>
                    <td><?= h($c->course_code) ?><div class="small text-secondary d-none d-lg-block"><?= h($c->course_name) ?></div></td>
                    <td><?= h($c->semester) ?></td>
                    <td class="d-none d-md-table-cell"><?= $c->lecturer ? h($c->lecturer->user->name) : '<span class="text-secondary">Not assigned</span>' ?></td>
                    <td class="text-center"><span class="badge bg-info-subtle text-info-emphasis"><?= (int)$c->student_count ?></span></td>
                    <td class="table-actions">
                        <?= $this->Html->link('<i class="bi bi-eye"></i>', ['action' => 'view', $c->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'View']) ?>
                        <?= $this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $c->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'Edit']) ?>
                        <?= $this->Html->link('<i class="bi bi-file-earmark-pdf"></i>', ['action' => 'exportPdf', $c->id], ['class' => 'btn btn-sm btn-light text-danger', 'escape' => false, 'title' => 'Class list PDF']) ?>
                        <?= $this->Form->postLink('<i class="bi bi-trash"></i>', ['action' => 'delete', $c->id], [
                            'class' => 'btn btn-sm btn-light text-danger', 'escapeTitle' => false, 'title' => 'Delete',
                            'confirm' => __('Delete class {0}? Students stay in the system but will have no class.', $c->code),
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($classrooms->count() === 0) : ?>
                <tr><td colspan="6" class="text-center text-secondary py-5">No classes found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
