<?php
/**
 * Admin > Users list with search & filters.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 * @var array{q: string, role: string, status: string} $filters
 * @var \App\Model\Entity\User $currentUser
 */
use App\Model\Entity\User;

$this->assign('title', 'Users');
$activeFilters = array_filter($filters);
?>
<div class="page-header">
    <div>
        <h1>Users</h1>
        <div class="subtitle">All login accounts: admins, lecturers, students and organisations</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= $this->Html->link('<i class="bi bi-file-earmark-pdf me-1"></i>Export PDF', ['action' => 'exportPdf', '?' => $activeFilters], ['class' => 'btn btn-outline-danger', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="bi bi-person-plus me-1"></i>Add user', ['action' => 'add'], ['class' => 'btn btn-primary', 'escape' => false]) ?>
    </div>
</div>

<?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query'], 'class' => 'filter-bar']) ?>
<div class="row g-2 align-items-end">
    <div class="col-md-5"><?= $this->Form->control('q', ['label' => 'Search', 'placeholder' => 'Name, email or phone']) ?></div>
    <div class="col-6 col-md-2"><?= $this->Form->control('role', ['options' => User::roles(), 'empty' => 'All roles']) ?></div>
    <div class="col-6 col-md-2"><?= $this->Form->control('status', ['options' => User::statuses(), 'empty' => 'All statuses']) ?></div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit"><i class="bi bi-search me-1"></i>Search</button>
        <?php if ($activeFilters) : ?>
            <?= $this->Html->link('Clear', ['action' => 'index'], ['class' => 'btn btn-light']) ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->Form->end() ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Users.name', 'Name') ?></th>
                    <th><?= $this->Paginator->sort('Users.role', 'Role') ?></th>
                    <th class="d-none d-md-table-cell">ID / Company</th>
                    <th><?= $this->Paginator->sort('Users.status', 'Status') ?></th>
                    <th class="d-none d-lg-table-cell"><?= $this->Paginator->sort('Users.last_login', 'Last login') ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user) : ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar d-none d-sm-inline-flex"><?= h($user->initials) ?></span>
                            <div>
                                <?= $this->Html->link($user->name, ['action' => 'view', $user->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                                <div class="small text-secondary"><?= h($user->email) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= $this->roleBadge($user->role) ?></td>
                    <td class="d-none d-md-table-cell small">
                        <?= h($user->lecturer->staff_no ?? $user->student->student_no ?? $user->organisation->company_name ?? '-') ?>
                    </td>
                    <td>
                        <?= $this->statusBadge($user->status) ?>
                        <?php if ($user->isLocked()) : ?><span class="badge bg-danger" title="Locked after too many wrong passwords"><i class="bi bi-lock-fill"></i></span><?php endif; ?>
                    </td>
                    <td class="d-none d-lg-table-cell small text-secondary"><?= $user->last_login ? $user->last_login->timeAgoInWords() : 'Never' ?></td>
                    <td class="table-actions">
                        <?= $this->Html->link('<i class="bi bi-eye"></i>', ['action' => 'view', $user->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'View']) ?>
                        <?= $this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $user->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'Edit']) ?>
                        <?php if ($user->id !== $currentUser->id) : ?>
                            <?= $this->Form->postLink(
                                '<i class="bi bi-' . ($user->status === 'active' ? 'toggle-on text-success' : 'toggle-off') . '"></i>',
                                ['action' => 'toggleStatus', $user->id],
                                ['class' => 'btn btn-sm btn-light', 'escapeTitle' => false, 'title' => $user->status === 'active' ? 'Deactivate' : 'Activate',
                                 'confirm' => __('{0} {1}?', $user->status === 'active' ? 'Deactivate' : 'Activate', $user->name)],
                            ) ?>
                            <?= $this->Form->postLink('<i class="bi bi-trash"></i>', ['action' => 'delete', $user->id], [
                                'class' => 'btn btn-sm btn-light text-danger', 'escapeTitle' => false, 'title' => 'Delete',
                                'confirm' => __('Delete {0}? This removes the account and its profile permanently.', $user->name),
                            ]) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($users->count() === 0) : ?>
                <tr><td colspan="6" class="text-center text-secondary py-5"><i class="bi bi-search fs-3 d-block mb-2"></i>No users match your search.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
