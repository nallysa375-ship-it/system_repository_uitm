<?php
/**
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($this->fetch('title')) ?></title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css(["/lib/bootstrap/css/bootstrap.min", "/lib/bootstrap-icons/bootstrap-icons.min"]) ?>
    <?= $this->Html->css('app') ?>
</head>
<body class="bg-body-tertiary d-flex align-items-center min-vh-100">
<div class="container py-5" style="max-width: 720px">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
            <hr>
            <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>Back', 'javascript:history.back()', ['class' => 'btn btn-outline-secondary btn-sm', 'escape' => false]) ?>
            <?= $this->Html->link('<i class="bi bi-house me-1"></i>Home', '/', ['class' => 'btn btn-primary btn-sm', 'escape' => false]) ?>
        </div>
    </div>
</div>
</body>
</html>
