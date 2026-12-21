<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Organisation $organisation
 */
use App\Model\Entity\User;

$this->assign('title', $organisation->company_name);
$status = $organisation->user->status;
?>
<div class="page-header">
    <div>
        <h1><?= h($organisation->company_name) ?></h1>
        <div class="subtitle"><?= h($organisation->registration_no) ?> &middot; <?= $this->statusBadge($status) ?></div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($status !== User::STATUS_ACTIVE) : ?>
            <?= $this->Form->postLink('<i class="bi bi-check-lg me-1"></i>Approve', ['action' => 'approve', $organisation->id], ['class' => 'btn btn-success', 'escapeTitle' => false, 'confirm' => __('Approve {0}?', $organisation->company_name)]) ?>
        <?php endif; ?>
        <?php if ($status !== User::STATUS_INACTIVE) : ?>
            <?= $this->Form->postLink('<i class="bi bi-x-lg me-1"></i>' . ($status === User::STATUS_PENDING ? 'Reject' : 'Deactivate'), ['action' => 'reject', $organisation->id], ['class' => 'btn btn-outline-danger', 'escapeTitle' => false, 'confirm' => __('Block {0} from logging in?', $organisation->company_name)]) ?>
        <?php endif; ?>
        <?= $this->Html->link('<i class="bi bi-pencil me-1"></i>Edit', ['controller' => 'Users', 'action' => 'edit', $organisation->user_id], ['class' => 'btn btn-outline-primary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="bi bi-trash me-1"></i>Delete', ['action' => 'delete', $organisation->id], ['class' => 'btn btn-outline-danger', 'escapeTitle' => false, 'confirm' => __('Delete {0} and its login account permanently?', $organisation->company_name)]) ?>
        <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Organisations', ['action' => 'index'], ['class' => 'btn btn-light', 'escape' => false]) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Company</div>
            <div class="card-body">
                <dl class="row details mb-0">
                    <dt class="col-sm-4">Company name</dt><dd class="col-sm-8"><?= h($organisation->company_name) ?></dd>
                    <dt class="col-sm-4">Registration no.</dt><dd class="col-sm-8"><?= h($organisation->registration_no) ?></dd>
                    <dt class="col-sm-4">Industry</dt><dd class="col-sm-8"><?= h($organisation->industry ?: '-') ?></dd>
                    <dt class="col-sm-4">Website</dt><dd class="col-sm-8"><?= $organisation->website ? $this->Html->link($organisation->website, $organisation->website, ['target' => '_blank', 'rel' => 'noopener']) : '-' ?></dd>
                    <dt class="col-sm-4">Address</dt><dd class="col-sm-8"><?= nl2br(h($organisation->address ?: '-')) ?></dd>
                    <dt class="col-sm-4">Registered on</dt><dd class="col-sm-8"><?= $organisation->created->format('d M Y, h:i A') ?></dd>
                    <dt class="col-sm-4">Approved on</dt><dd class="col-sm-8"><?= $organisation->approved_at ? $organisation->approved_at->format('d M Y, h:i A') : '-' ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Contact person</div>
            <div class="card-body">
                <dl class="details mb-0">
                    <dt>Name</dt><dd><?= $this->Html->link($organisation->user->name, ['controller' => 'Users', 'action' => 'view', $organisation->user_id]) ?></dd>
                    <dt>Email</dt><dd><?= h($organisation->user->email) ?></dd>
                    <dt>Phone</dt><dd><?= h($organisation->user->phone ?: '-') ?></dd>
                    <dt>Last login</dt><dd><?= $organisation->user->last_login ? $organisation->user->last_login->format('d M Y, h:i A') : 'Never' ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
