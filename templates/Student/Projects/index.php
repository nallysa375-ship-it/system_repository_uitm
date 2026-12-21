<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Projek saya</h1>
    <?= $this->Html->link('Projek baru', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
</div>
<?php if ($projects->isEmpty()): ?>
    <p class="text-muted">Belum ada projek. Tekan "Projek baru" untuk mula.</p>
<?php else: ?>
    <div class="table-responsive"><table class="table align-middle">
        <tr><th>Tajuk</th><th>Status</th><th>Kemas kini</th></tr>
        <?php foreach ($projects as $p): ?>
        <tr>
            <td><?= $this->Html->link($p->title, ['action' => 'view', $p->id]) ?></td>
            <td><span class="badge text-bg-secondary"><?= h(ucwords(str_replace('_', ' ', $p->status))) ?></span></td>
            <td><?= h($p->modified?->format('d/m/Y H:i')) ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
<?php endif; ?>
