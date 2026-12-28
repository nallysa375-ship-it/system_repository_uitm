<?php
$labels = ['submitted' => 'Submitted', 'under_review' => 'Under review', 'correction_requested' => 'Correction requested', 'approved' => 'Approved', 'resubmitted' => 'Resubmitted'];
$decisions = ['comment' => 'Comment', 'request_correction' => 'Correction requested', 'approve' => 'Approved'];
$path = (string)$video->video_path;
$isLink = str_starts_with($path, 'http');
?>
<h1 class="h3"><?= h($video->title) ?></h1>
<p>
<?php foreach (['submitted', 'under_review', 'correction_requested', 'approved'] as $step): ?>
    <span class="badge <?= $video->status === $step ? 'text-bg-primary' : 'text-bg-light border' ?>"><?= h($labels[$step]) ?></span>
<?php endforeach; ?>
</p>
<?php if ($video->status === 'correction_requested' && $editable): ?>
    <div class="alert alert-warning">Your lecturer asked for corrections. Read the feedback below, then edit and resubmit.</div>
<?php endif; ?>
<p><?= nl2br(h($video->description)) ?></p>
<p class="text-muted"><?= h(implode(' · ', array_filter([$video->category, $video->tech_stack]))) ?></p>
<p>
    <?= $this->Html->link('Video', $isLink ? $path : '/' . ltrim($path, '/'), ['target' => '_blank', 'rel' => 'noopener']) ?>
    <?php if ($video->github_url): ?> | <?= $this->Html->link('GitHub', $video->github_url, ['target' => '_blank', 'rel' => 'noopener']) ?><?php endif; ?>
</p>
<?php if ($video->thumbnail_path): ?>
    <img src="<?= $this->Url->build('/' . ltrim($video->thumbnail_path, '/')) ?>" alt="Thumbnail" class="img-fluid rounded mb-3" style="max-width:360px">
<?php endif; ?>
<?php if (!$members->isEmpty()): ?>
    <p>Members: <?= h(implode(', ', array_map(fn($m) => $m->student->student_no, $members->toList()))) ?></p>
<?php endif; ?>
<p>Shown to organisations after approval: <strong><?= $video->publish_consent ? 'Yes' : 'No' ?></strong></p>

<h2 class="h5">Other files</h2>
<ul class="list-group mb-3">
<?php foreach ($files as $f): ?>
    <li class="list-group-item d-flex justify-content-between">
        <?= $this->Html->link($f->original_name, ['action' => 'download', $video->id, $f->id]) ?>
        <?php if ($editable): ?>
            <?= $this->Form->postLink('Remove', ['action' => 'removeFile', $video->id, $f->id], ['confirm' => 'Remove this file?']) ?>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
<?php if ($editable): ?><?= $this->Html->link('Edit and resubmit', ['action' => 'edit', $video->id], ['class' => 'btn btn-primary mb-3']) ?><?php endif; ?>

<h2 class="h5">Lecturer feedback</h2>
<?php if ($feedback->isEmpty()): ?><p class="text-muted">No feedback yet.</p><?php endif; ?>
<?php foreach ($feedback as $e): ?>
    <div class="border rounded p-2 mb-2">
        <strong><?= h($decisions[$e->decision] ?? $e->decision) ?></strong>
        <span class="text-muted"><?= h($e->created?->format('d/m/Y H:i')) ?></span>
        <div><?= nl2br(h($e->comment)) ?></div>
    </div>
<?php endforeach; ?>

<h2 class="h5 mt-3">Status history</h2>
<ol class="list-group list-group-numbered mb-3">
<?php foreach ($history as $s): ?>
    <li class="list-group-item"><?= h($labels[$s->status] ?? $s->status) ?>, <?= h($s->created?->format('d/m/Y H:i')) ?></li>
<?php endforeach; ?>
</ol>

<?php foreach ($requests as $r): ?>
    <div class="alert alert-light border">Change request (<?= h($r->status) ?>): <?= h($r->reason) ?></div>
<?php endforeach; ?>
<?php if ($isOwner && $video->status === 'approved'): ?>
    <?= $this->Form->create(null, ['url' => ['action' => 'requestChange', $video->id]]) ?>
    <?= $this->Form->control('reason', ['type' => 'textarea', 'label' => 'Why do you need to change this project?', 'required' => true]) ?>
    <?= $this->Form->button('Send request', ['class' => 'btn btn-warning']) ?>
    <?= $this->Form->end() ?>
<?php endif; ?>
