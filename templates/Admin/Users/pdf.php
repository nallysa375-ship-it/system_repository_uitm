<?php
/**
 * PDF: user list (respects the search filters).
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 * @var array{q: string, role: string, status: string} $filters
 */
use App\Model\Entity\User;

?>
<h1>User List</h1>
<div class="meta">
    Total: <strong><?= $users->count() ?></strong> user(s)
    <?php if ($filters['q'] !== '') : ?> &middot; Search: "<?= h($filters['q']) ?>"<?php endif; ?>
    <?php if ($filters['role'] !== '') : ?> &middot; Role: <?= h(User::roles()[$filters['role']] ?? $filters['role']) ?><?php endif; ?>
    <?php if ($filters['status'] !== '') : ?> &middot; Status: <?= h(User::statuses()[$filters['status']] ?? $filters['status']) ?><?php endif; ?>
</div>
<table>
    <thead>
        <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>ID / Company</th><th>Status</th><th>Last login</th></tr>
    </thead>
    <tbody>
    <?php $i = 0; foreach ($users as $u) : $i++; ?>
        <tr>
            <td><?= $i ?></td>
            <td><?= h($u->name) ?></td>
            <td><?= h($u->email) ?></td>
            <td><?= h($u->phone ?: '-') ?></td>
            <td><?= h($u->role_label) ?></td>
            <td><?= h($u->lecturer->staff_no ?? $u->student->student_no ?? $u->organisation->company_name ?? '-') ?></td>
            <td><span class="badge"><?= h($u->status_label) ?></span></td>
            <td><?= $u->last_login ? $u->last_login->format('d/m/Y H:i') : '<span class="muted">Never</span>' ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if ($i === 0) : ?><tr><td colspan="8" class="muted">No users found.</td></tr><?php endif; ?>
    </tbody>
</table>
