<?php
/**
 * PDF: class list.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Classroom $classroom
 */
?>
<h1>Class List: <?= h($classroom->code) ?></h1>
<table class="summary" style="width:auto; margin-bottom: 10px">
    <tr><td class="muted">Course</td><td><strong><?= h($classroom->course_code) ?></strong> - <?= h($classroom->course_name) ?></td></tr>
    <tr><td class="muted">Semester</td><td><?= h($classroom->semester) ?></td></tr>
    <tr><td class="muted">Lecturer</td><td><?= h($classroom->lecturer?->user?->name ?? 'Not assigned') ?></td></tr>
    <tr><td class="muted">Total students</td><td><?= count($classroom->students) ?></td></tr>
</table>
<table>
    <thead><tr><th style="width:30px">#</th><th>Student no.</th><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
    <tbody>
    <?php foreach ($classroom->students as $i => $s) : ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= h($s->student_no) ?></td>
            <td><?= h($s->user->name) ?></td>
            <td><?= h($s->user->email) ?></td>
            <td><?= h($s->user->phone ?: '-') ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$classroom->students) : ?><tr><td colspan="5" class="muted">No students in this class.</td></tr><?php endif; ?>
    </tbody>
</table>
