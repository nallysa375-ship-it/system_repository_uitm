<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

/**
 * Application View
 *
 * Loads Bootstrap 5 styled helpers for the whole application.
 */
class AppView extends View
{
    /**
     * @return void
     */
    public function initialize(): void
    {
        // App\View\Helper\FormHelper (Bootstrap form markup)
        $this->loadHelper('Form', ['className' => 'Form']);

        // Bootstrap pagination markup
        $this->loadHelper('Paginator', [
            'templates' => [
                'nextActive' => '<li class="page-item"><a class="page-link" rel="next" href="{{url}}">{{text}}</a></li>',
                'nextDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
                'prevActive' => '<li class="page-item"><a class="page-link" rel="prev" href="{{url}}">{{text}}</a></li>',
                'prevDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
                'first' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                'last' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                'current' => '<li class="page-item active" aria-current="page"><span class="page-link">{{text}}</span></li>',
                'ellipsis' => '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>',
                'sort' => '<a class="sort-link" href="{{url}}">{{text}} <i class="bi bi-arrow-down-up small opacity-50"></i></a>',
                'sortAsc' => '<a class="sort-link active" href="{{url}}">{{text}} <i class="bi bi-sort-up"></i></a>',
                'sortDesc' => '<a class="sort-link active" href="{{url}}">{{text}} <i class="bi bi-sort-down"></i></a>',
                'counterRange' => 'Showing {{start}}-{{end}} of {{count}}',
            ],
        ]);
    }

    /**
     * Coloured badge for a user status.
     *
     * @param string|null $status active|pending|inactive
     * @return string HTML
     */
    public function statusBadge(?string $status): string
    {
        $map = [
            'active' => ['success', 'Active'],
            'pending' => ['warning text-dark', 'Pending'],
            'inactive' => ['secondary', 'Inactive'],
        ];
        [$cls, $label] = $map[$status] ?? ['light text-dark', (string)$status];

        return sprintf('<span class="badge bg-%s">%s</span>', $cls, h($label));
    }

    /**
     * Coloured badge for a role.
     *
     * @param string|null $role Role
     * @return string HTML
     */
    public function roleBadge(?string $role): string
    {
        $map = [
            'admin' => ['danger', 'shield-lock', 'Admin'],
            'lecturer' => ['primary', 'person-video3', 'Lecturer'],
            'student' => ['info text-dark', 'mortarboard', 'Student'],
            'organisation' => ['dark', 'building', 'Organisation'],
        ];
        [$cls, $icon, $label] = $map[$role] ?? ['light text-dark', 'person', (string)$role];

        return sprintf('<span class="badge bg-%s"><i class="bi bi-%s me-1"></i>%s</span>', $cls, $icon, h($label));
    }
}
