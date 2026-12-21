<?php
/**
 * Admin > Organisations.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Organisation> $organisations
 * @var string $q
 * @var string $status
 * @var int $pendingCount
 */
use App\Model\Entity\User;

$this->assign('title', 'Organisations');
?>
<div class="page-header">
    <div>
        <h1>Organisations</h1>
        <div class="subtitle">Companies that registered to evaluate student videos</div>
    </div>
    <?php if ($pendingCount) : ?>
        <?= $this->Html->link('<i class="bi bi-hourglass-split me-1"></i>' . $pendingCount . ' waiting for approval', ['?' => ['status' => 'pending']], ['class' => 'btn btn-warning', 'escape' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query'], 'class' => 'filter-bar']) ?>
<div class="row g-2 align-items-end">
    <div class="col-md-6"><?= $this->Form->control('q', ['label' => 'Search', 'placeholder' => 'Company, registration no., industry, contact']) ?></div>
    <div class="col-md-3"><?= $this->Form->control('status', ['options' => User::statuses(), 'empty' => 'All statuses']) ?></div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit"><i class="bi bi-search me-1"></i>Search</button>
        <?php if ($q !== '' || $status !== '') : ?><?= $this->Html->link('Clear', ['action' => 'index'], ['class' => 'btn btn-light']) ?><?php endif; ?>
    </div>
</div>
<?= $this->Form->end() ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Organisations.company_name', 'Company') ?></th>
                    <th class="d-none d-md-table-cell"><?= $this->Paginator->sort('Organisations.industry', 'Industry') ?></th>
                    <th class="d-none d-lg-table-cell">Contact person</th>
                    <th><?= $this->Paginator->sort('Users.status', 'Status') ?></th>
                    <th class="d-none d-md-table-cell"><?= $this->Paginator->sort('Organisations.created', 'Registered') ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($organisations as $o) : ?>
                <tr>
                    <td>
                        <?= $this->Html->link($o->company_name, ['action' => 'view', $o->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                        <div class="small text-secondary"><?= h($o->registration_no) ?></div>
                    </td>
                    <td class="d-none d-md-table-cell"><?= h($o->industry ?: '-') ?></td>
                    <td class="d-none d-lg-table-cell"><?= h($o->user->name) ?><div class="small text-secondary"><?= h($o->user->email) ?></div></td>
                    <td><?= $this->statusBadge($o->user->status) ?></td>
                    <td class="d-none d-md-table-cell small text-secondary"><?= $o->created->format('d M Y') ?></td>
                    <td class="table-actions">
                        <?php if ($o->user->status !== User::STATUS_ACTIVE) : ?>
                            <?= $this->Form->postLink('<i class="bi bi-check-lg"></i><span class="btn-label ms-1">Approve</span>', ['action' => 'approve', $o->id], [
                                'class' => 'btn btn-sm btn-success', 'escapeTitle' => false, 'confirm' => __('Approve {0}? They will be able to log in.', $o->company_name),
                            ]) ?>
                        <?php endif; ?>
                        <?php if ($o->user->status !== User::STATUS_INACTIVE) : ?>
                            <?= $this->Form->postLink('<i class="bi bi-x-lg"></i><span class="btn-label ms-1">' . ($o->user->status === User::STATUS_PENDING ? 'Reject' : 'Deactivate') . '</span>', ['action' => 'reject', $o->id], [
                                'class' => 'btn btn-sm btn-outline-danger', 'escapeTitle' => false, 'confirm' => __('Block {0} from logging in?', $o->company_name),
                            ]) ?>
                        <?php endif; ?>
                        <?= $this->Html->link('<i class="bi bi-eye"></i>', ['action' => 'view', $o->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'View']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($organisations->count() === 0) : ?>
                <tr><td colspan="6" class="text-center text-secondary py-5">No organisations found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
