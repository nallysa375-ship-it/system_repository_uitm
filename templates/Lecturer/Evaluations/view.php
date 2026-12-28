<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Video $video
 * @var bool $isLocked
 */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><?= h($video->title) ?></h2>
    <?= $this->Html->link('Back to List', ['action' => 'index'], ['class' => 'btn btn-secondary btn-sm']) ?>
</div>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Class:</strong> <?= h($video->classroom->code ?? '-') ?> — <?= h($video->classroom->course_name ?? '') ?></p>
        <p><strong>Status:</strong> <span class="badge bg-dark"><?= h(str_replace('_', ' ', ucfirst($video->status))) ?></span></p>
        <p><strong>Description:</strong> <?= nl2br(h($video->description ?? '-')) ?></p>
     <p>
    <strong>Video File:</strong>
    <?php if (!empty($video->video_path)): ?>
        <?php
        $videoPath = $video->video_path;
        $isExternal = str_starts_with($videoPath, 'http://') || str_starts_with($videoPath, 'https://');
        ?>
        <?php if ($isExternal): ?>
            <a href="<?= h($videoPath) ?>" target="_blank" rel="noopener">Open Video / Link</a>
        <?php else: ?>
            <a href="<?= $this->Url->build('/' . ltrim($videoPath, '/')) ?>" target="_blank">Open Video / Link</a>
        <?php endif; ?>
    <?php else: ?>
        -
    <?php endif; ?>
</p>

        </p>
    </div>
</div>

<?php if ($isLocked): ?>
    <div class="alert alert-success">
        <strong>This project has been approved and locked.</strong>
        <?php if ($video->locked_at): ?>
            <br>Locked at: <?= h($video->locked_at->format('d/m/Y H:i')) ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<h4>Evaluation History & Comments</h4>
<?php if (empty($video->evaluations)): ?>
    <p class="text-muted">No comments or evaluations yet.</p>
<?php else: ?>
    <?php foreach ($video->evaluations as $e): ?>
        <div class="card mb-2">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between">
                    <strong>
                        <?= h($e->evaluator->name ?? ('User #' . $e->evaluator_id)) ?>
                        <span class="badge bg-secondary"><?= h(str_replace('_', ' ', ucfirst($e->decision))) ?></span>
                    </strong>
                    <small class="text-muted"><?= $e->created ? h($e->created->format('d/m/Y H:i')) : '' ?></small>
                </div>
                <p class="mb-0 mt-1"><?= nl2br(h($e->comment)) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!$isLocked): ?>
    <hr class="my-4">
    <h4>Comment / Action</h4>

    <div class="card mb-3">
        <div class="card-body">
            <h5>1. Add Comment Only</h5>
            <?= $this->Form->create(null, ['url' => ['action' => 'addComment', $video->id]]) ?>
                <?= $this->Form->control('comment', [
                    'type' => 'textarea',
                    'label' => 'Comment',
                    'required' => true,
                    'rows' => 2,
                ]) ?>
                <button type="submit" class="btn btn-primary btn-sm">Save Comment</button>
            <?= $this->Form->end() ?>
        </div>
    </div>

    <div class="card mb-3 border-warning">
        <div class="card-body">
            <h5>2. Request Correction</h5>
            <?= $this->Form->create(null, ['url' => ['action' => 'requestCorrection', $video->id]]) ?>
                <?= $this->Form->control('comment', [
                    'type' => 'textarea',
                    'label' => 'Correction Comment (required)',
                    'required' => true,
                    'rows' => 2,
                ]) ?>
                <button type="submit" class="btn btn-warning btn-sm">Send Correction Request</button>
            <?= $this->Form->end() ?>
        </div>
    </div>

    <div class="card mb-3 border-success">
        <div class="card-body">
            <h5>3. Approve & Lock Project</h5>
            <?= $this->Form->create(null, ['url' => ['action' => 'approve', $video->id]]) ?>
                <?= $this->Form->control('comment', [
                    'type' => 'textarea',
                    'label' => 'Approval Comment (required)',
                    'required' => true,
                    'rows' => 2,
                ]) ?>
                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve and lock this video? This action cannot be undone.');">
                    Approve & Lock
                </button>
            <?= $this->Form->end() ?>
        </div>
    </div>
<?php endif; ?>
<div class="card mb-3 border-info mt-4">
    <div class="card-body">
        <h5>Allow Student Resubmission (Unlock / Reopen)</h5>
        <p class="text-muted small">
            Use this if a student requests a change or you want to reopen the video for correction.
        </p>
        <?= $this->Form->create(null, ['url' => ['action' => 'allowResubmit', $video->id]]) ?>
            <?= $this->Form->control('comment', [
                'type' => 'textarea',
                'label' => 'Reason / Comment (required)',
                'required' => true,
                'rows' => 2,
            ]) ?>
            <button type="submit" class="btn btn-info btn-sm"
                onclick="return confirm('Allow this student to resubmit the video?');">
                Allow Resubmission
            </button>
        <?= $this->Form->end() ?>
    </div>
</div>