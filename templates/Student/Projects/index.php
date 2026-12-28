<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">My projects</h1>
    <?= $this->Html->link('New project', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
</div>
<?php if ($projects->isEmpty()): ?>
    <p class="text-muted">No projects yet. Select "New project" to start.</p>
<?php else: ?>
    <div class="table-responsive"><table class="table align-middle">
        <tr><th>Title</th><th>Status</th><th>Last updated</th></tr>
        <?php foreach ($projects as $p): ?>
        <tr>
            <td><?= $this->Html->link($p->title, ['action' => 'view', $p->id]) ?></td>
            <td><span class="badge text-bg-secondary"><?= h(ucwords(str_replace('_', ' ', $p->status))) ?></span></td>
            <td><?= h($p->modified?->format('d/m/Y H:i')) ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
<?php endif; ?>
