<?php
/**
 * Main layout for logged-in pages (all roles).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $currentUser
 */
use Cake\Core\Configure;

$appTitle = Configure::read('App.title', 'VSES');
$pageTitle = $this->fetch('title');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle ? $pageTitle . ' | ' . $appTitle : $appTitle) ?></title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css(["/lib/bootstrap/css/bootstrap.min", "/lib/bootstrap-icons/bootstrap-icons.min"]) ?>
    <?= $this->Html->css('app') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

<?= $this->element('navbar') ?>

<main class="flex-grow-1 py-4">
    <div class="container-xl">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>

<footer class="border-top bg-white py-3 mt-auto">
    <div class="container-xl d-flex flex-column flex-sm-row justify-content-between small text-secondary gap-1">
        <span>&copy; <?= date('Y') ?> <?= h(Configure::read('App.fullTitle')) ?></span>
        <span>IMS566 Group Project</span>
    </div>
</footer>

<?= $this->Html->script("/lib/bootstrap/js/bootstrap.bundle.min") ?>
<?= $this->Html->script('app') ?>
<?= $this->fetch('script') ?>
</body>
</html>
