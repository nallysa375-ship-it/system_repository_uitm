<?php
/**
 * Admin > Lecturers.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Lecturer> $lecturers
 * @var string $q
 * @var string $department
 * @var array<string, string> $departments
 */
$this->assign('title', 'Lecturers');
?>
<div class="page-header">
    <div>
        <h1>Lecturers</h1>
        <div class="subtitle">Lecturer accounts and the classes they teach</div>
    </div>
    <?= $this->Html->link('<i class="bi bi-person-plus me-1"></i>Add lecturer', ['action' => 'add'], ['class' => 'btn btn-primary', 'escape' => false]) ?>
</div>

<?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query'], 'class' => 'filter-bar']) ?>
<div class="row g-2 align-items-end">
    <div class="col-md-6"><?= $this->Form->control('q', ['label' => 'Search', 'placeholder' => 'Name, email or staff no.']) ?></div>
    <div class="col-md-3"><?= $this->Form->control('department', ['options' => $departments, 'empty' => 'All departments']) ?></div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit"><i class="bi bi-search me-1"></i>Search</button>
        <?php if ($q !== '' || $department !== '') : ?><?= $this->Html->link('Clear', ['action' => 'index'], ['class' => 'btn btn-light']) ?><?php endif; ?>
    </div>
</div>
<?= $this->Form->end() ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Users.name', 'Name') ?></th>
                    <th><?= $this->Paginator->sort('Lecturers.staff_no', 'Staff no.') ?></th>
                    <th class="d-none d-md-table-cell"><?= $this->Paginator->sort('Lecturers.department', 'Department') ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('class_count', 'Classes') ?></th>
                    <th><?= $this->Paginator->sort('Users.status', 'Status') ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lecturers as $l) : ?>
                <tr>
                    <td>
                        <?= $this->Html->link($l->user->name, ['action' => 'view', $l->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                        <div class="small text-secondary"><?= h($l->user->email) ?></div>
                    </td>
                    <td><?= h($l->staff_no) ?></td>
                    <td class="d-none d-md-table-cell small"><?= h($l->department ?: '-') ?><div class="text-secondary"><?= h($l->position) ?></div></td>
                    <td class="text-center"><span class="badge bg-primary-subtle text-primary"><?= (int)$l->class_count ?></span></td>
                    <td><?= $this->statusBadge($l->user->status) ?></td>
                    <td class="table-actions">
                        <?= $this->Html->link('<i class="bi bi-eye"></i>', ['action' => 'view', $l->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'View']) ?>
                        <?= $this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $l->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'Edit']) ?>
                        <?= $this->Form->postLink('<i class="bi bi-trash"></i>', ['action' => 'delete', $l->id], [
                            'class' => 'btn btn-sm btn-light text-danger', 'escapeTitle' => false, 'title' => 'Delete',
                            'confirm' => __('Delete lecturer {0}? Their login account is removed and their classes will have no lecturer.', $l->user->name),
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($lecturers->count() === 0) : ?>
                <tr><td colspan="6" class="text-center text-secondary py-5">No lecturers found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
