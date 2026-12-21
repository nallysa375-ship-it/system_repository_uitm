<?php
/**
 * My profile.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var iterable<\App\Model\Entity\ActivityLog> $recentLogs
 */
$this->assign('title', 'My Profile');
?>
<div class="page-header">
    <div>
        <h1>My Profile</h1>
        <div class="subtitle">Your account details</div>
    </div>
    <div class="d-flex gap-2">
        <?= $this->Html->link('<i class="bi bi-pencil me-1"></i>Edit Profile', ['action' => 'editProfile'], ['class' => 'btn btn-primary', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="bi bi-key me-1"></i>Change Password', ['action' => 'changePassword'], ['class' => 'btn btn-outline-secondary', 'escape' => false]) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body p-4">
                <span class="avatar avatar-lg mb-3"><?= h($user->initials) ?></span>
                <h2 class="h5 mb-1"><?= h($user->name) ?></h2>
                <div class="text-secondary small mb-2"><?= h($user->email) ?></div>
                <?= $this->roleBadge($user->role) ?> <?= $this->statusBadge($user->status) ?>
            </div>
            <ul class="list-group list-group-flush text-start small">
                <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Phone</span><span><?= h($user->phone ?: '-') ?></span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Last login</span><span><?= $user->last_login ? $user->last_login->format('d M Y, h:i A') : '-' ?></span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Member since</span><span><?= $user->created->format('d M Y') ?></span></li>
            </ul>
        </div>
    </div>

    <div class="col-lg-8">
        <?php if ($user->lecturer) : ?>
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-person-video3 me-1"></i>Lecturer details</div>
                <div class="card-body">
                    <dl class="row details mb-0">
                        <dt class="col-sm-4">Staff no.</dt><dd class="col-sm-8"><?= h($user->lecturer->staff_no) ?></dd>
                        <dt class="col-sm-4">Department</dt><dd class="col-sm-8"><?= h($user->lecturer->department ?: '-') ?></dd>
                        <dt class="col-sm-4">Position</dt><dd class="col-sm-8"><?= h($user->lecturer->position ?: '-') ?></dd>
                        <dt class="col-sm-4">Classes</dt>
                        <dd class="col-sm-8">
                            <?php foreach ($user->lecturer->classrooms as $c) : ?>
                                <span class="badge text-bg-light border me-1"><?= h($c->label) ?></span>
                            <?php endforeach; ?>
                            <?= $user->lecturer->classrooms ? '' : '<span class="text-secondary">No class assigned yet</span>' ?>
                        </dd>
                    </dl>
                </div>
            </div>
        <?php elseif ($user->student) : ?>
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-mortarboard me-1"></i>Student details</div>
                <div class="card-body">
                    <dl class="row details mb-0">
                        <dt class="col-sm-4">Student no.</dt><dd class="col-sm-8"><?= h($user->student->student_no) ?></dd>
                        <dt class="col-sm-4">Programme</dt><dd class="col-sm-8"><?= h($user->student->programme ?: '-') ?></dd>
                        <dt class="col-sm-4">Class</dt><dd class="col-sm-8"><?= $user->student->classroom ? h($user->student->classroom->label) : '<span class="text-secondary">Not assigned yet</span>' ?></dd>
                        <dt class="col-sm-4">Lecturer</dt><dd class="col-sm-8"><?= h($user->student->classroom?->lecturer?->user?->name ?? '-') ?></dd>
                    </dl>
                </div>
            </div>
        <?php elseif ($user->organisation) : ?>
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-building me-1"></i>Organisation details</div>
                <div class="card-body">
                    <dl class="row details mb-0">
                        <dt class="col-sm-4">Company</dt><dd class="col-sm-8"><?= h($user->organisation->company_name) ?></dd>
                        <dt class="col-sm-4">Registration no.</dt><dd class="col-sm-8"><?= h($user->organisation->registration_no) ?></dd>
                        <dt class="col-sm-4">Industry</dt><dd class="col-sm-8"><?= h($user->organisation->industry ?: '-') ?></dd>
                        <dt class="col-sm-4">Website</dt><dd class="col-sm-8"><?= $user->organisation->website ? $this->Html->link($user->organisation->website, $user->organisation->website, ['target' => '_blank', 'rel' => 'noopener']) : '-' ?></dd>
                        <dt class="col-sm-4">Address</dt><dd class="col-sm-8"><?= nl2br(h($user->organisation->address ?: '-')) ?></dd>
                    </dl>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-1"></i>My recent activity</div>
            <div class="card-body">
                <?php if ($recentLogs->isEmpty()) : ?>
                    <p class="text-secondary mb-0">No activity yet.</p>
                <?php else : ?>
                    <ul class="timeline">
                        <?php foreach ($recentLogs as $log) : ?>
                            <li>
                                <span class="badge bg-<?= $log->badge_class ?> me-1"><?= h($log->action) ?></span>
                                <?= h($log->description) ?>
                                <div class="small text-secondary"><?= $log->created->format('d M Y, h:i A') ?> &middot; <?= h($log->ip_address) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
