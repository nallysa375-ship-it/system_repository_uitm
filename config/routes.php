<?php
/**
 * Routes configuration.
 *
 * Login, User & Admin module routes:
 *   /                 public landing page
 *   /login            one login form for every role (auto role detection)
 *   /logout
 *   /register         organisation (company) self-registration
 *   /dashboard        sends the logged-in user to the right dashboard
 *   /profile          own profile, edit profile, change password
 *   /admin/...        admin area (users, lecturers, classes, organisations, activity log)
 *   /lecturer/...     lecturer area   (teammates add their controllers here)
 *   /student/...      student area    (teammates add their controllers here)
 *   /organisation/... organisation area (teammates add their controllers here)
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        // Authentication
        $builder->connect('/login', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);
        $builder->connect('/register', ['controller' => 'Users', 'action' => 'register']);

        // Role-based landing (auto role detection)
        $builder->connect('/dashboard', ['controller' => 'Dashboard', 'action' => 'index']);

        // Own profile (any logged-in role)
        $builder->connect('/profile', ['controller' => 'Users', 'action' => 'profile']);
        $builder->connect('/profile/edit', ['controller' => 'Users', 'action' => 'editProfile']);
        $builder->connect('/profile/password', ['controller' => 'Users', 'action' => 'changePassword']);

        $builder->connect('/pages/*', 'Pages::display');
        $builder->fallbacks();
    });

    // One URL prefix per role. Each prefix has its own AppController that
    // only lets that role in (see src/Controller/<Prefix>/AppController.php).
    foreach (['Admin', 'Lecturer', 'Student', 'Organisation'] as $prefix) {
        $routes->prefix($prefix, function (RouteBuilder $builder): void {
            $builder->connect('/', ['controller' => 'Dashboard', 'action' => 'index']);
            $builder->fallbacks(DashedRoute::class);
        });
    }
};
