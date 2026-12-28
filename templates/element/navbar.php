<?php
/**
 * Top navigation bar. Menu items change with the user's role.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $currentUser
 * @var int|null $pendingOrgCount
 */
use Cake\Core\Configure;

$controller = $this->getRequest()->getParam('controller');
$prefix = $this->getRequest()->getParam('prefix');

/** Mark the current menu item */
$active = fn(string $c, ?string $p = null): string => ($controller === $c && ($p === null || $prefix === $p)) ? ' active' : '';

// Menu per role: [label, icon, url, controller name for "active"]
// Teammates: add your module links to the right role below.
$menus = [
    'admin' => [
        ['Dashboard', 'speedometer2', ['prefix' => 'Admin', 'controller' => 'Dashboard', 'action' => 'index'], 'Dashboard'],
        ['Users', 'people', ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'index'], 'Users'],
        ['Lecturers', 'person-video3', ['prefix' => 'Admin', 'controller' => 'Lecturers', 'action' => 'index'], 'Lecturers'],
        ['Classes', 'easel', ['prefix' => 'Admin', 'controller' => 'Classrooms', 'action' => 'index'], 'Classrooms'],
        ['Organisations', 'building', ['prefix' => 'Admin', 'controller' => 'Organisations', 'action' => 'index'], 'Organisations'],
        ['Activity Log', 'clock-history', ['prefix' => 'Admin', 'controller' => 'ActivityLogs', 'action' => 'index'], 'ActivityLogs'],
    ],
    'lecturer' => [
        ['Dashboard', 'speedometer2', ['prefix' => 'Lecturer', 'controller' => 'Dashboard', 'action' => 'index'], 'Dashboard'],
        ['Evaluate Videos', 'clipboard-check', ['prefix' => 'Lecturer', 'controller' => 'Evaluations', 'action' => 'index'], 'Evaluations'],
    ],
    'student' => [
        ['Dashboard', 'speedometer2', ['prefix' => 'Student', 'controller' => 'Dashboard', 'action' => 'index'], 'Dashboard'],
        ['Projects', 'folder2-open', ['prefix' => 'Student', 'controller' => 'Projects', 'action' => 'index'], 'Projects'],
        // e.g. ['My Videos', 'camera-video', ['prefix' => 'Student', 'controller' => 'Videos', 'action' => 'index'], 'Videos'],
    ],
    'organisation' => [
        ['Dashboard', 'speedometer2', ['prefix' => 'Organisation', 'controller' => 'Dashboard', 'action' => 'index'], 'Dashboard'],
        // e.g.
        ['Browse Projects', 'collection-play', ['prefix' => 'Organisation', 'controller' => 'Videos', 'action' => 'index'], 'Videos'],
    ],
];
$items = $currentUser ? ($menus[$currentUser->role] ?? []) : [];
?>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top shadow-sm">
    <div class="container-xl">
        <?= $this->Html->link(
            '<i class="bi bi-play-btn-fill me-2"></i>' . h(Configure::read('App.title')),
            $currentUser ? ['prefix' => false, 'controller' => 'Dashboard', 'action' => 'index'] : '/',
            ['class' => 'navbar-brand fw-bold', 'escape' => false],
        ) ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php foreach ($items as [$label, $icon, $url, $ctrl]) : ?>
                    <li class="nav-item">
                        <?php
                        $badge = '';
                        if ($ctrl === 'Organisations' && !empty($pendingOrgCount)) {
                            $badge = ' <span class="badge rounded-pill bg-warning text-dark">' . (int)$pendingOrgCount . '</span>';
                        }
                        echo $this->Html->link(
                            '<i class="bi bi-' . $icon . ' me-1"></i>' . h($label) . $badge,
                            $url,
                            ['class' => 'nav-link' . $active($ctrl, $url['prefix'] ?? null), 'escape' => false],
                        );
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <ul class="navbar-nav ms-auto">
            <?php if ($currentUser) : ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar avatar-sm"><?= h($currentUser->initials) ?></span>
                        <span class="d-lg-none d-xl-inline"><?= h($currentUser->name) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="px-3 py-2">
                            <div class="fw-semibold"><?= h($currentUser->name) ?></div>
                            <div class="small text-secondary mb-1"><?= h($currentUser->email) ?></div>
                            <?= $this->roleBadge($currentUser->role) ?>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><?= $this->Html->link('<i class="bi bi-person-circle me-2"></i>My Profile',
                            ['prefix' => false, 'controller' => 'Users', 'action' => 'profile'],
                            ['class' => 'dropdown-item', 'escape' => false]) ?></li>
                        <li><?= $this->Html->link('<i class="bi bi-key me-2"></i>Change Password',
                            ['prefix' => false, 'controller' => 'Users', 'action' => 'changePassword'],
                            ['class' => 'dropdown-item', 'escape' => false]) ?></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><?= $this->Html->link('<i class="bi bi-box-arrow-right me-2"></i>Logout',
                            ['prefix' => false, 'controller' => 'Users', 'action' => 'logout'],
                            ['class' => 'dropdown-item text-danger', 'escape' => false]) ?></li>
                    </ul>
                </li>
            <?php else : ?>
                <li class="nav-item"><?= $this->Html->link('Login', ['prefix' => false, 'controller' => 'Users', 'action' => 'login'], ['class' => 'nav-link']) ?></li>
                <li class="nav-item"><?= $this->Html->link('Register Organisation', ['prefix' => false, 'controller' => 'Users', 'action' => 'register'], ['class' => 'nav-link']) ?></li>
            <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
