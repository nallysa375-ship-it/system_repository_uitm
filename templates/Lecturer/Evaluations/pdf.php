<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Evaluation> $evaluations
 */
?>
<h3>Video Evaluation Report (VSES)</h3>
<table border="1" cellpadding="6" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 12px;">
    <thead>
        <tr style="background-color: #eee;">
            <th>ID</th>
            <th>Video</th>
            <th>Class</th>
            <th>Evaluator</th>
            <th>Decision</th>
            <th>Comment</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($evaluations as $e): ?>
            <tr>
                <td><?= h($e->id) ?></td>
                <td><?= h($e->video->title ?? '-') ?></td>
                <td><?= h($e->video->classroom->code ?? '-') ?></td>
                <td><?= h($e->evaluator->name ?? ('User #' . $e->evaluator_id)) ?></td>
                <td><?= h(str_replace('_', ' ', ucfirst($e->decision))) ?></td>
                <td><?= nl2br(h($e->comment)) ?></td>
                <td><?= $e->created ? h($e->created->format('d/m/Y H:i')) : '-' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>