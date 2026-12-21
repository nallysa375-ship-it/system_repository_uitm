<?php
/**
 * Layout for login and registration pages (split screen).
 *
 * @var \App\View\AppView $this
 */
use Cake\Core\Configure;

$appTitle = Configure::read('App.title', 'VSES');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($this->fetch('title') . ' | ' . $appTitle) ?></title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css(["/lib/bootstrap/css/bootstrap.min", "/lib/bootstrap-icons/bootstrap-icons.min"]) ?>
    <?= $this->Html->css('app') ?>
</head>
<body class="auth-body">
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Brand panel (hidden on small screens) -->
        <div class="col-lg-5 d-none d-lg-flex auth-brand text-white flex-column justify-content-between p-5">
            <a href="<?= $this->Url->build('/') ?>" class="text-white text-decoration-none fs-4 fw-bold">
                <i class="bi bi-play-btn-fill me-2"></i><?= h($appTitle) ?>
            </a>
            <div>
                <h1 class="display-6 fw-bold mb-3"><?= h(Configure::read('App.fullTitle')) ?></h1>
                <p class="lead opacity-75 mb-4">Students showcase their group assignment videos. Lecturers and industry organisations evaluate them.</p>
                <ul class="list-unstyled auth-points">
                    <li><i class="bi bi-camera-video"></i> Upload and share project videos</li>
                    <li><i class="bi bi-clipboard-check"></i> Fair evaluation by lecturers</li>
                    <li><i class="bi bi-building"></i> Feedback from real organisations</li>
                </ul>
            </div>
            <small class="opacity-50">IMS566 Group Project</small>
        </div>

        <!-- Form panel -->
        <div class="col-lg-7 d-flex align-items-center justify-content-center py-5 px-3">
            <div class="w-100 auth-card-wrap">
                <div class="d-lg-none text-center mb-4">
                    <a href="<?= $this->Url->build('/') ?>" class="text-decoration-none fs-3 fw-bold text-brand">
                        <i class="bi bi-play-btn-fill me-2"></i><?= h($appTitle) ?>
                    </a>
                </div>
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->Html->script("/lib/bootstrap/js/bootstrap.bundle.min") ?>
<?= $this->Html->script('app') ?>
<?= $this->fetch('script') ?>
</body>
</html>
