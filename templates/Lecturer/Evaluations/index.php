<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Video> $videos
 * @var iterable<\App\Model\Entity\Classroom> $classes
 */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Class Video Submissions</h2>
    <?= $this->Html->link('Export PDF', ['action' => 'pdf'], ['class' => 'btn btn-outline-secondary']) ?>
</div>

<?= $this->Form->create(null, ['type' => 'get', 'class' => 'row g-2 mb-4']) ?>
    <div class="col-md-4">
        <?= $this->Form->control('classroom_id', [
            'label' => 'Class',
            'options' => $classes->combine('id', fn($c) => $c->code . ' - ' . $c->course_name)->toArray(),
            'empty' => 'All Classes',
            'value' => $classId,
            'class' => 'form-select',
        ]) ?>
    </div>
    <div class="col-md-3">
        <?= $this->Form->control('status', [
            'label' => 'Status',
            'options' => [
                'submitted' => 'Submitted',
                'under_review' => 'Under Review',
                'correction_requested' => 'Correction Requested',
                'approved' => 'Approved (Locked)',
            ],
            'empty' => 'All Statuses',
            'value' => $status,
            'class' => 'form-select',
        ]) ?>
    </div>
    <div class="col-md-2 align-self-end">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
    </div>
<?= $this->Form->end() ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Video Title</th>
                <th>Class</th>
                <th>Student</th>
                <th>Status</th>
                <th>Submitted At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($videos) === 0): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">No videos to display.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($videos as $video): ?>
                <tr>
                    <td><?= h($video->id) ?></td>
                    <td><?= h($video->title) ?></td>
                    <td><?= h($video->classroom->code ?? '-') ?></td>
                    <td>
                        <?php if (!empty($video->student)): ?>
                            <?= h($video->student->student_no ?? ('Student #' . $video->student_id)) ?>
                        <?php else: ?>
                            <span class="text-muted">Group / None</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $badge = 'bg-secondary';
                        if ($video->status === 'submitted') $badge = 'bg-info text-dark';
                        if ($video->status === 'under_review') $badge = 'bg-warning text-dark';
                        if ($video->status === 'correction_requested') $badge = 'bg-danger';
                        if ($video->status === 'approved') $badge = 'bg-success';
                        ?>
                        <span class="badge <?= $badge ?>"><?= h(str_replace('_', ' ', ucfirst($video->status))) ?></span>
                    </td>
                    <td><?= $video->submitted_at ? h($video->submitted_at->format('d/m/Y H:i')) : '-' ?></td>
                    <td>
                        <?= $this->Html->link(
                            'Review / Evaluate',
                            ['action' => 'view', $video->id],
                            ['class' => 'btn btn-sm btn-primary']
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="paginator mt-3">
    <ul class="pagination justify-content-center">
        <?= $this->Paginator->first('<< ') ?>
        <?= $this->Paginator->prev('< ') ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next(' >') ?>
        <?= $this->Paginator->last(' >>') ?>
    </ul>
    <p class="text-center text-muted">
        <?= $this->Paginator->counter('Page {{page}} of {{pages}}, showing {{current}} of {{count}} records') ?>
    </p>
</div>