<?php
/**
 * PDF: activity log (respects the filters).
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ActivityLog> $logs
 * @var array{q: string, action: string, from: string, to: string, userId: string} $filters
 * @var array<string, string> $actions
 */
$parts = [];
if ($filters['q'] !== '') { $parts[] = 'Search: "' . h($filters['q']) . '"'; }
if ($filters['action'] !== '') { $parts[] = 'Action: ' . h($actions[$filters['action']] ?? $filters['action']); }
if ($filters['from'] !== '') { $parts[] = 'From: ' . h($filters['from']); }
if ($filters['to'] !== '') { $parts[] = 'To: ' . h($filters['to']); }
if ($filters['userId'] !== '') { $parts[] = 'User ID: ' . h($filters['userId']); }
?>
<h1>Activity Log Report</h1>
<div class="meta">
    <?= $logs->count() ?> record(s)<?= $parts ? ' &middot; ' . implode(' &middot; ', $parts) : ' &middot; all activity' ?>
    <?= $logs->count() >= 1000 ? ' &middot; (limited to the latest 1000)' : '' ?>
</div>
<table>
    <thead><tr><th style="width:95px">Date / time</th><th style="width:120px">User</th><th style="width:80px">Action</th><th style="width:80px">Module</th><th>Description</th><th style="width:85px">IP address</th></tr></thead>
    <tbody>
    <?php foreach ($logs as $log) : ?>
        <tr>
            <td><?= $log->created->format('d/m/Y H:i:s') ?></td>
            <td><?= h($log->user_name ?? 'Guest') ?></td>
            <td><span class="badge"><?= h($actions[$log->action] ?? $log->action) ?></span></td>
            <td><?= h($log->module) ?></td>
            <td><?= h($log->description) ?></td>
            <td><?= h($log->ip_address) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if ($logs->count() === 0) : ?><tr><td colspan="6" class="muted">No activity found.</td></tr><?php endif; ?>
    </tbody>
</table>
