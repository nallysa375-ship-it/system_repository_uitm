<?php
/**
 * Public landing page.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $currentUser
 */
use Cake\Core\Configure;

$this->assign('title', 'Welcome');
?>
<section class="hero p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-light text-dark mb-3">IMS566 Group Project</span>
            <h1 class="display-5 fw-bold mb-3"><?= h(Configure::read('App.fullTitle')) ?></h1>
            <p class="lead opacity-75 mb-4">A place for students to showcase their group assignment videos, and for lecturers and industry organisations to evaluate them.</p>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($currentUser) : ?>
                    <?= $this->Html->link('<i class="bi bi-speedometer2 me-2"></i>Go to my dashboard', ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'btn btn-light btn-lg', 'escape' => false]) ?>
                <?php else : ?>
                    <?= $this->Html->link('<i class="bi bi-box-arrow-in-right me-2"></i>Log in', ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn btn-light btn-lg', 'escape' => false]) ?>
                    <?= $this->Html->link('<i class="bi bi-building-add me-2"></i>Register organisation', ['controller' => 'Users', 'action' => 'register'], ['class' => 'btn btn-outline-light btn-lg', 'escape' => false]) ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <i class="bi bi-collection-play" style="font-size: 9rem; opacity: .85"></i>
        </div>
    </div>
</section>

<div class="row g-4">
    <?php
    $features = [
        ['mortarboard', 'Students', 'Upload your group assignment video and see the feedback you receive.'],
        ['person-video3', 'Lecturers', 'Evaluate the videos from your classes using a consistent rubric.'],
        ['building', 'Organisations', 'Register your company, browse student projects and give industry feedback.'],
        ['shield-check', 'Administrators', 'Manage users, classes and lecturers, approve organisations and review the activity log.'],
    ];
    foreach ($features as [$icon, $title, $text]) : ?>
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="feature-icon mb-3"><i class="bi bi-<?= $icon ?>"></i></div>
                    <h2 class="h6 fw-bold"><?= h($title) ?></h2>
                    <p class="text-secondary small mb-0"><?= h($text) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
