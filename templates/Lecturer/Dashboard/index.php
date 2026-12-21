<?php
/**
 * Lecturer dashboard.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $currentUser
 * @var \App\Model\Entity\Lecturer|null $lecturer
 */
$this->assign('title', 'Lecturer Dashboard');
$classes = $lecturer ? $lecturer->classrooms : [];
$totalStudents = array_sum(array_map(fn($c) => count($c->students), $classes));
?>
<div class="page-header">
    <div>
        <h1>Hello, <?= h($currentUser->name) ?></h1>
        <div class="subtitle">Lecturer dashboard<?= $lecturer ? ' &middot; Staff no. ' . h($lecturer->staff_no) : '' ?></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card"><div class="card-body d-flex gap-3 align-items-center">
            <div class="icon bg-primary-subtle text-primary"><i class="bi bi-easel"></i></div>
            <div><div class="value"><?= count($classes) ?></div><div class="small text-secondary">My classes</div></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card"><div class="card-body d-flex gap-3 align-items-center">
            <div class="icon bg-info-subtle text-info"><i class="bi bi-people"></i></div>
            <div><div class="value"><?= $totalStudents ?></div><div class="small text-secondary">Students</div></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-easel me-1"></i>My classes</div>
    <div class="card-body p-0">
        <?php if (!$classes) : ?>
            <p class="text-secondary p-4 mb-0">You have not been assigned to any class yet. Please contact the administrator.</p>
        <?php else : ?>
        <div class="accordion accordion-flush" id="classAccordion">
            <?php foreach ($classes as $i => $c) : ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?= $i ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#class-<?= $c->id ?>">
                            <strong class="me-2"><?= h($c->code) ?></strong>
                            <span class="text-secondary me-auto"><?= h($c->course_code . ' - ' . $c->course_name) ?> (<?= h($c->semester) ?>)</span>
                            <span class="badge bg-primary-subtle text-primary me-2"><?= count($c->students) ?> students</span>
                        </button>
                    </h2>
                    <div id="class-<?= $c->id ?>" class="accordion-collapse collapse <?= $i ? '' : 'show' ?>" data-bs-parent="#classAccordion">
                        <div class="accordion-body p-0">
                            <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead><tr><th>#</th><th>Student no.</th><th>Name</th><th>Email</th></tr></thead>
                                <tbody>
                                <?php foreach ($c->students as $n => $s) : ?>
                                    <tr><td><?= $n + 1 ?></td><td><?= h($s->student_no) ?></td><td><?= h($s->user->name) ?></td><td><?= h($s->user->email) ?></td></tr>
                                <?php endforeach; ?>
                                <?php if (!$c->students) : ?><tr><td colspan="4" class="text-secondary">No students yet.</td></tr><?php endif; ?>
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
