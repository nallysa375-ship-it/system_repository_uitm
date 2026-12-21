<?php
/**
 * Student dashboard.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $currentUser
 * @var \App\Model\Entity\Student|null $student
 * @var iterable<\App\Model\Entity\Student> $classmates
 */
$this->assign('title', 'Student Dashboard');
$class = $student?->classroom;
?>
<div class="page-header">
    <div>
        <h1>Hello, <?= h($currentUser->name) ?></h1>
        <div class="subtitle">Student dashboard<?= $student ? ' &middot; ' . h($student->student_no) : '' ?></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-easel me-1"></i>My class</div>
            <div class="card-body">
                <?php if ($class) : ?>
                    <dl class="row details mb-0">
                        <dt class="col-5">Class</dt><dd class="col-7"><?= h($class->code) ?></dd>
                        <dt class="col-5">Course</dt><dd class="col-7"><?= h($class->course_code) ?><br><span class="small text-secondary"><?= h($class->course_name) ?></span></dd>
                        <dt class="col-5">Semester</dt><dd class="col-7"><?= h($class->semester) ?></dd>
                        <dt class="col-5">Lecturer</dt><dd class="col-7"><?= h($class->lecturer?->user?->name ?? 'Not assigned') ?></dd>
                        <dt class="col-5">Programme</dt><dd class="col-7"><?= h($student->programme ?: '-') ?></dd>
                    </dl>
                <?php else : ?>
                    <p class="text-secondary mb-0">You have not been placed in a class yet. Please contact the administrator.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-people me-1"></i>Classmates</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($classmates as $m) : ?>
                        <li class="list-group-item d-flex align-items-center gap-2">
                            <span class="avatar"><?= h($m->user->initials) ?></span>
                            <div><div><?= h($m->user->name) ?></div><div class="small text-secondary"><?= h($m->student_no) ?></div></div>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$classmates || (is_object($classmates) && $classmates->isEmpty())) : ?>
                        <li class="list-group-item text-secondary">No classmates to show.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
