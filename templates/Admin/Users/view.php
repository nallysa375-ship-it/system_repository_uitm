<?php
/**
 * Admin > User details.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var iterable<\App\Model\Entity\ActivityLog> $logs
 * @var \App\Model\Entity\User $currentUser
 */
$this->assign('title', $user->name);
$isSelf = $user->id === $currentUser->id;
?>
<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        <span class="avatar avatar-lg"><?= h($user->initials) ?></span>
        <div>
            <h1><?= h($user->name) ?></h1>
            <div class="subtitle"><?= h($user->email) ?> &middot; <?= $this->roleBadge($user->role) ?> <?= $this->statusBadge($user->status) ?></div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= $this->Html->link('<i class="bi bi-pencil me-1"></i>Edit', ['action' => 'edit', $user->id], ['class' => 'btn btn-primary', 'escape' => false]) ?>
        <?php if ($user->isLocked()) : ?>
            <?= $this->Form->postLink('<i class="bi bi-unlock me-1"></i>Unlock', ['action' => 'unlock', $user->id], ['class' => 'btn btn-warning', 'escapeTitle' => false]) ?>
        <?php endif; ?>
        <?php if (!$isSelf) : ?>
            <?= $this->Form->postLink(
                $user->status === 'active' ? '<i class="bi bi-person-slash me-1"></i>Deactivate' : '<i class="bi bi-person-check me-1"></i>Activate',
                ['action' => 'toggleStatus', $user->id],
                ['class' => 'btn btn-outline-secondary', 'escapeTitle' => false, 'confirm' => __('Change the status of {0}?', $user->name)],
            ) ?>
            <?= $this->Form->postLink('<i class="bi bi-trash me-1"></i>Delete', ['action' => 'delete', $user->id], [
                'class' => 'btn btn-outline-danger', 'escapeTitle' => false,
                'confirm' => __('Delete {0}? This removes the account and its profile permanently.', $user->name),
            ]) ?>
        <?php endif; ?>
        <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Users', ['action' => 'index'], ['class' => 'btn btn-light', 'escape' => false]) ?>
    </div>
</div>

<?php if ($user->isLocked()) : ?>
    <div class="alert alert-danger"><i class="bi bi-lock-fill me-1"></i>This account is locked until <?= $user->locked_until->format('d M Y, h:i A') ?> after too many wrong passwords.</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header">Account</div>
            <div class="card-body">
                <dl class="row details mb-0">
                    <dt class="col-sm-5">Phone</dt><dd class="col-sm-7"><?= h($user->phone ?: '-') ?></dd>
                    <dt class="col-sm-5">Last login</dt><dd class="col-sm-7"><?= $user->last_login ? $user->last_login->format('d M Y, h:i A') : 'Never' ?></dd>
                    <dt class="col-sm-5">Failed attempts</dt><dd class="col-sm-7"><?= (int)$user->failed_attempts ?></dd>
                    <dt class="col-sm-5">Created</dt><dd class="col-sm-7"><?= $user->created->format('d M Y, h:i A') ?></dd>
                    <dt class="col-sm-5">Last updated</dt><dd class="col-sm-7"><?= $user->modified->format('d M Y, h:i A') ?></dd>
                </dl>
            </div>
        </div>

        <?php if ($user->lecturer) : ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Lecturer details</span>
                <?= $this->Html->link('Lecturer page', ['controller' => 'Lecturers', 'action' => 'view', $user->lecturer->id], ['class' => 'small']) ?>
            </div>
            <div class="card-body">
                <dl class="row details mb-0">
                    <dt class="col-sm-5">Staff no.</dt><dd class="col-sm-7"><?= h($user->lecturer->staff_no) ?></dd>
                    <dt class="col-sm-5">Department</dt><dd class="col-sm-7"><?= h($user->lecturer->department ?: '-') ?></dd>
                    <dt class="col-sm-5">Position</dt><dd class="col-sm-7"><?= h($user->lecturer->position ?: '-') ?></dd>
                    <dt class="col-sm-5">Classes</dt><dd class="col-sm-7"><?= count($user->lecturer->classrooms) ?></dd>
                </dl>
            </div>
        </div>
        <?php elseif ($user->student) : ?>
        <div class="card">
            <div class="card-header">Student details</div>
            <div class="card-body">
                <dl class="row details mb-0">
                    <dt class="col-sm-5">Student no.</dt><dd class="col-sm-7"><?= h($user->student->student_no) ?></dd>
                    <dt class="col-sm-5">Programme</dt><dd class="col-sm-7"><?= h($user->student->programme ?: '-') ?></dd>
                    <dt class="col-sm-5">Class</dt><dd class="col-sm-7"><?= $user->student->classroom
                        ? $this->Html->link($user->student->classroom->label, ['controller' => 'Classrooms', 'action' => 'view', $user->student->classroom->id])
                        : '<span class="text-secondary">Not assigned</span>' ?></dd>
                </dl>
            </div>
        </div>
        <?php elseif ($user->organisation) : ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Organisation details</span>
                <?= $this->Html->link('Organisation page', ['controller' => 'Organisations', 'action' => 'view', $user->organisation->id], ['class' => 'small']) ?>
            </div>
            <div class="card-body">
                <dl class="row details mb-0">
                    <dt class="col-sm-5">Company</dt><dd class="col-sm-7"><?= h($user->organisation->company_name) ?></dd>
                    <dt class="col-sm-5">Registration no.</dt><dd class="col-sm-7"><?= h($user->organisation->registration_no) ?></dd>
                    <dt class="col-sm-5">Industry</dt><dd class="col-sm-7"><?= h($user->organisation->industry ?: '-') ?></dd>
                    <dt class="col-sm-5">Approved</dt><dd class="col-sm-7"><?= $user->organisation->approved_at ? $user->organisation->approved_at->format('d M Y') : '-' ?></dd>
                </dl>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-clock-history me-1"></i>Recent activity</span>
                <?= $this->Html->link('See all', ['controller' => 'ActivityLogs', 'action' => 'index', '?' => ['user_id' => $user->id]], ['class' => 'small']) ?>
            </div>
            <div class="card-body">
                <ul class="timeline">
                    <?php foreach ($logs as $log) : ?>
                        <li>
                            <span class="badge bg-<?= $log->badge_class ?> me-1"><?= h($log->action) ?></span><?= h($log->description) ?>
                            <div class="small text-secondary"><?= $log->created->format('d M Y, h:i A') ?> &middot; <?= h($log->ip_address) ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($logs->isEmpty()) : ?><p class="text-secondary mb-0">No activity recorded.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
