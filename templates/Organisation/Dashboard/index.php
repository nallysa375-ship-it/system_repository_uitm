<?php
/**
 * Organisation dashboard.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $currentUser
 * @var \App\Model\Entity\Organisation|null $organisation
 */
$this->assign('title', 'Organisation Dashboard');
?>
<div class="page-header">
    <div>
        <h1><?= h($organisation->company_name ?? $currentUser->name) ?></h1>
        <div class="subtitle">Organisation dashboard &middot; contact person: <?= h($currentUser->name) ?></div>
    </div>
    <?= $this->Html->link('<i class="bi bi-pencil me-1"></i>Update company profile', ['prefix' => false, 'controller' => 'Users', 'action' => 'editProfile'], ['class' => 'btn btn-outline-primary', 'escape' => false]) ?>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-building me-1"></i>Company profile</div>
            <div class="card-body">
                <?php if ($organisation) : ?>
                <dl class="row details mb-0">
                    <dt class="col-5">Registration no.</dt><dd class="col-7"><?= h($organisation->registration_no) ?></dd>
                    <dt class="col-5">Industry</dt><dd class="col-7"><?= h($organisation->industry ?: '-') ?></dd>
                    <dt class="col-5">Website</dt><dd class="col-7"><?= $organisation->website ? $this->Html->link($organisation->website, $organisation->website, ['target' => '_blank', 'rel' => 'noopener']) : '-' ?></dd>
                    <dt class="col-5">Approved on</dt><dd class="col-7"><?= $organisation->approved_at ? $organisation->approved_at->format('d M Y') : '-' ?></dd>
                </dl>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <div class="feature-icon mx-auto mb-3"><i class="bi bi-collection-play"></i></div>
                <h2 class="h5">Thank you for supporting our students</h2>
                <p class="text-secondary mb-0">Your account is approved. You can browse student project videos and give your evaluation from the menu above.</p>
            </div>
        </div>
    </div>
</div>
