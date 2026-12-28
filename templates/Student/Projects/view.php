<?php $label = fn($s) => ucwords(str_replace('_', ' ', $s)); ?>
<h1 class="h3"><?= h($project->title) ?></h1>
<p><span class="badge text-bg-secondary"><?= h($label($project->status)) ?></span></p>
<p><?= nl2br(h($project->description)) ?></p>
<?php foreach (['video_url' => 'Video', 'github_url' => 'GitHub'] as $field => $text): ?>
    <?php if ($project->$field): ?><p><?= $this->Html->link($text, $project->$field, ['target' => '_blank', 'rel' => 'noopener']) ?></p><?php endif; ?>
<?php endforeach; ?>
<?php if ($project->project_members): ?>
    <p>Members: <?= h(implode(', ', array_map(fn($m) => $m->student->student_no, $project->project_members))) ?></p>
<?php endif; ?>

<h2 class="h5">Files and screenshots</h2>
<ul class="list-group mb-3">
<?php foreach ($project->project_files as $f): ?>
    <li class="list-group-item d-flex justify-content-between">
        <?= $this->Html->link($f->original_name, ['action' => 'download', $project->id, $f->id]) ?>
        <?php if ($editable): ?>
            <?= $this->Form->postLink('Remove', ['action' => 'removeFile', $project->id, $f->id], ['confirm' => 'Remove this file?']) ?>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
<?php if ($editable): ?><?= $this->Html->link('Edit and submit', ['action' => 'edit', $project->id], ['class' => 'btn btn-primary mb-3']) ?><?php endif; ?>

<h2 class="h5">Status</h2>
<ol class="list-group list-group-numbered mb-3">
<?php foreach ($project->status_history as $s): ?>
    <li class="list-group-item"><?= h($label($s->status)) ?>, <?= h($s->created?->format('d/m/Y H:i')) ?>
        <?php if ($s->comment): ?><div class="text-muted"><?= h($s->comment) ?></div><?php endif; ?>
    </li>
<?php endforeach; ?>
</ol>

<?php foreach ($project->change_requests as $r): ?>
    <div class="alert alert-light border">Change request (<?= h($r->status) ?>): <?= h($r->reason) ?></div>
<?php endforeach; ?>
<?php if ($isOwner && $project->status === 'approved'): ?>
    <?= $this->Form->create(null, ['url' => ['action' => 'requestChange', $project->id]]) ?>
    <?= $this->Form->control('reason', ['type' => 'textarea', 'label' => 'Why do you need to change this project?', 'required' => true]) ?>
    <?= $this->Form->button('Send request', ['class' => 'btn btn-warning']) ?>
    <?= $this->Form->end() ?>
<?php endif; ?>
