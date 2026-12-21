<?php
/**
 * Admin dashboard.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $currentUser
 * @var array<string, int> $stats
 * @var iterable<\App\Model\Entity\Organisation> $pendingOrganisations
 * @var iterable<\App\Model\Entity\ActivityLog> $recentLogs
 */
$this->assign('title', 'Admin Dashboard');

$cards = [
    ['Total users', $stats['users'], 'people', 'primary', ['controller' => 'Users', 'action' => 'index']],
    ['Lecturers', $stats['lecturers'], 'person-video3', 'success', ['controller' => 'Lecturers', 'action' => 'index']],
    ['Students', $stats['students'], 'mortarboard', 'info', ['controller' => 'Users', 'action' => 'index', '?' => ['role' => 'student']]],
    ['Organisations', $stats['organisations'], 'building', 'dark', ['controller' => 'Organisations', 'action' => 'index']],
    ['Classes', $stats['classrooms'], 'easel', 'secondary', ['controller' => 'Classrooms', 'action' => 'index']],
    ['Pending approval', $stats['pending'], 'hourglass-split', 'warning', ['controller' => 'Organisations', 'action' => 'index', '?' => ['status' => 'pending']]],
    ['Logins today', $stats['loginsToday'], 'box-arrow-in-right', 'success', ['controller' => 'ActivityLogs', 'action' => 'index', '?' => ['action' => 'login', 'from' => date('Y-m-d')]]],
    ['Failed logins today', $stats['failedToday'], 'shield-exclamation', 'danger', ['controller' => 'ActivityLogs', 'action' => 'index', '?' => ['action' => 'login_failed', 'from' => date('Y-m-d')]]],
];
?>
<div class="page-header">
    <div>
        <h1>Admin Dashboard</h1>
        <div class="subtitle">Welcome, <?= h($currentUser->name) ?>. Here is what is happening in the system.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= $this->Html->link('<i class="bi bi-person-plus me-1"></i>Add user', ['controller' => 'Users', 'action' => 'add'], ['class' => 'btn btn-primary', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="bi bi-plus-lg me-1"></i>Add class', ['controller' => 'Classrooms', 'action' => 'add'], ['class' => 'btn btn-outline-primary', 'escape' => false]) ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $value, $icon, $color, $url]) : ?>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100 position-relative">
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="icon bg-<?= $color ?>-subtle text-<?= $color === 'dark' ? 'dark' : $color ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                    <div>
                        <div class="value"><?= (int)$value ?></div>
                        <div class="small text-secondary"><?= h($label) ?></div>
                    </div>
                    <?= $this->Html->link('', $url, ['class' => 'stretched-link', 'aria-label' => $label]) ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-hourglass-split me-1"></i>Organisations waiting for approval</span>
                <?= $this->Html->link('View all', ['controller' => 'Organisations', 'action' => 'index', '?' => ['status' => 'pending']], ['class' => 'small']) ?>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($pendingOrganisations as $org) : ?>
                    <li class="list-group-item d-flex flex-wrap gap-2 align-items-center">
                        <div class="me-auto">
                            <?= $this->Html->link($org->company_name, ['controller' => 'Organisations', 'action' => 'view', $org->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                            <div class="small text-secondary"><?= h($org->user->name) ?> &middot; <?= h($org->user->email) ?> &middot; <?= $org->created->timeAgoInWords() ?></div>
                        </div>
                        <?= $this->Form->postLink('<i class="bi bi-check-lg"></i> Approve', ['controller' => 'Organisations', 'action' => 'approve', $org->id], [
                            'class' => 'btn btn-sm btn-success', 'escapeTitle' => false,
                            'confirm' => __('Approve {0}? They will be able to log in.', $org->company_name),
                        ]) ?>
                        <?= $this->Form->postLink('<i class="bi bi-x-lg"></i> Reject', ['controller' => 'Organisations', 'action' => 'reject', $org->id], [
                            'class' => 'btn btn-sm btn-outline-danger', 'escapeTitle' => false,
                            'confirm' => __('Reject {0}?', $org->company_name),
                        ]) ?>
                    </li>
                <?php endforeach; ?>
                <?php if ($pendingOrganisations->isEmpty()) : ?>
                    <li class="list-group-item text-secondary"><i class="bi bi-check2-circle me-1"></i>Nothing waiting. All caught up!</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-1"></i>Latest activity</span>
                <?= $this->Html->link('Full log', ['controller' => 'ActivityLogs', 'action' => 'index'], ['class' => 'small']) ?>
            </div>
            <div class="card-body">
                <ul class="timeline">
                    <?php foreach ($recentLogs as $log) : ?>
                        <li>
                            <span class="badge bg-<?= $log->badge_class ?> me-1"><?= h($log->action) ?></span>
                            <strong><?= h($log->user_name ?? 'Guest') ?></strong> &ndash; <?= h($log->description) ?>
                            <div class="small text-secondary"><?= $log->created->timeAgoInWords() ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($recentLogs->isEmpty()) : ?><p class="text-secondary mb-0">No activity yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
