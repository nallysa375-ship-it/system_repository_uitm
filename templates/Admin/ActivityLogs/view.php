<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ActivityLog $log
 */
use App\Model\Table\ActivityLogsTable;

$this->assign('title', 'Activity #' . $log->id);
?>
<div class="page-header">
    <div>
        <h1>Activity #<?= (int)$log->id ?></h1>
        <div class="subtitle"><?= $log->created->format('l, d M Y \a\t h:i:s A') ?></div>
    </div>
    <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Activity log', ['action' => 'index'], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
</div>

<div class="card" style="max-width: 820px">
    <div class="card-body p-4">
        <dl class="row details mb-0">
            <dt class="col-sm-3">Action</dt><dd class="col-sm-9"><span class="badge bg-<?= $log->badge_class ?>"><?= h(ActivityLogsTable::ACTIONS[$log->action] ?? $log->action) ?></span></dd>
            <dt class="col-sm-3">Description</dt><dd class="col-sm-9"><?= h($log->description) ?></dd>
            <dt class="col-sm-3">Module</dt><dd class="col-sm-9"><?= h($log->module ?: '-') ?></dd>
            <dt class="col-sm-3">User</dt>
            <dd class="col-sm-9">
                <?php if ($log->user) : ?>
                    <?= $this->Html->link($log->user->name, ['controller' => 'Users', 'action' => 'view', $log->user->id]) ?> <?= $this->roleBadge($log->user->role) ?>
                <?php else : ?>
                    <?= h($log->user_name ?? 'Guest') ?> <span class="text-secondary small">(account no longer exists or not logged in)</span>
                <?php endif; ?>
            </dd>
            <dt class="col-sm-3">IP address</dt><dd class="col-sm-9"><?= h($log->ip_address ?: '-') ?></dd>
            <dt class="col-sm-3">Browser</dt><dd class="col-sm-9 small text-break"><?= h($log->user_agent ?: '-') ?></dd>
        </dl>
    </div>
</div>
