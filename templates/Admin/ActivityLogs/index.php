<?php
/**
 * Admin > Activity Log.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ActivityLog> $logs
 * @var array{q: string, action: string, from: string, to: string, userId: string} $filters
 * @var array<string, string> $actions
 */
$this->assign('title', 'Activity Log');
$activeFilters = array_filter([
    'q' => $filters['q'], 'action' => $filters['action'], 'from' => $filters['from'],
    'to' => $filters['to'], 'user_id' => $filters['userId'],
]);
?>
<div class="page-header">
    <div>
        <h1>Activity Log</h1>
        <div class="subtitle">Every login, logout and change made in the system</div>
    </div>
    <?= $this->Html->link('<i class="bi bi-file-earmark-pdf me-1"></i>Export PDF', ['action' => 'exportPdf', '?' => $activeFilters], ['class' => 'btn btn-outline-danger', 'escape' => false]) ?>
</div>

<?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query'], 'class' => 'filter-bar']) ?>
<div class="row g-2 align-items-end">
    <div class="col-md-4"><?= $this->Form->control('q', ['label' => 'Search', 'placeholder' => 'User, description, module or IP']) ?></div>
    <div class="col-6 col-md-2"><?= $this->Form->control('action', ['options' => $actions, 'empty' => 'All actions']) ?></div>
    <div class="col-6 col-md-2"><?= $this->Form->control('from', ['type' => 'date', 'label' => 'From']) ?></div>
    <div class="col-6 col-md-2"><?= $this->Form->control('to', ['type' => 'date', 'label' => 'To']) ?></div>
    <div class="col-6 col-md-2 d-flex gap-2">
        <?php if ($filters['userId'] !== '') : ?><?= $this->Form->hidden('user_id') ?><?php endif; ?>
        <button class="btn btn-primary flex-fill" type="submit" title="Search"><i class="bi bi-search"></i></button>
        <?php if ($activeFilters) : ?><?= $this->Html->link('Clear', ['action' => 'index'], ['class' => 'btn btn-light']) ?><?php endif; ?>
    </div>
</div>
<?= $this->Form->end() ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('ActivityLogs.created', 'Date / time') ?></th>
                    <th><?= $this->Paginator->sort('ActivityLogs.user_name', 'User') ?></th>
                    <th><?= $this->Paginator->sort('ActivityLogs.action', 'Action') ?></th>
                    <th class="d-none d-md-table-cell"><?= $this->Paginator->sort('ActivityLogs.module', 'Module') ?></th>
                    <th>Description</th>
                    <th class="d-none d-lg-table-cell">IP address</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($logs as $log) : ?>
                <tr>
                    <td class="text-nowrap"><?= $log->created->format('d M Y') ?><div class="text-secondary"><?= $log->created->format('h:i:s A') ?></div></td>
                    <td><?= $log->user_id
                        ? $this->Html->link($log->user_name ?? '#' . $log->user_id, ['?' => ['user_id' => $log->user_id]], ['class' => 'text-decoration-none', 'title' => 'Show only this user'])
                        : '<span class="text-secondary">' . h($log->user_name ?? 'Guest') . '</span>' ?></td>
                    <td><span class="badge bg-<?= $log->badge_class ?>"><?= h($actions[$log->action] ?? $log->action) ?></span></td>
                    <td class="d-none d-md-table-cell"><?= h($log->module) ?></td>
                    <td><?= h($log->description) ?></td>
                    <td class="d-none d-lg-table-cell text-secondary"><?= h($log->ip_address) ?></td>
                    <td class="text-end"><?= $this->Html->link('<i class="bi bi-chevron-right"></i>', ['action' => 'view', $log->id], ['class' => 'btn btn-sm btn-light', 'escape' => false, 'title' => 'Details']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($logs->count() === 0) : ?>
                <tr><td colspan="7" class="text-center text-secondary py-5">No activity matches your filters.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
