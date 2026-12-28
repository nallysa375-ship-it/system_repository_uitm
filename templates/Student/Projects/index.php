<?php
$labels = ['submitted' => 'Submitted', 'under_review' => 'Under review', 'correction_requested' => 'Correction requested', 'approved' => 'Approved'];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">My projects</h1>
    <?php if ($videos->isEmpty()): ?><?= $this->Html->link('New project', ['action' => 'add'], ['class' => 'btn btn-primary']) ?><?php endif; ?>
</div>
<?php if ($videos->isEmpty()): ?>
    <p class="text-muted">No projects yet. Select "New project" to start.</p>
<?php else: ?>
    <div class="table-responsive"><table class="table align-middle">
        <tr><th>Title</th><th>Status</th><th>Last updated</th></tr>
        <?php foreach ($videos as $v): ?>
        <tr>
            <td><?= $this->Html->link($v->title, ['action' => 'view', $v->id]) ?></td>
            <td><span class="badge text-bg-secondary"><?= h($labels[$v->status] ?? $v->status) ?></span></td>
            <td><?= h($v->modified?->format('d/m/Y H:i')) ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
<?php endif; ?>
