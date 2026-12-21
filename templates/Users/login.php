<?php
/**
 * Login page - ONE form for every role.
 * The role is detected automatically after login (see UsersController::login).
 *
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Login');
?>
<div class="card shadow-sm">
    <div class="card-body p-4 p-md-5">
        <h2 class="h3 fw-bold mb-1">Welcome back</h2>
        <p class="text-secondary mb-4">Log in with your email. We'll take you to the right dashboard automatically.</p>

        <?= $this->Form->create(null, ['novalidate' => true, 'id' => 'login-form']) ?>
            <?= $this->Form->control('email', [
                'type' => 'email',
                'label' => 'Email address',
                'placeholder' => 'you@example.com',
                'required' => true,
                'autofocus' => true,
                'autocomplete' => 'username',
                'value' => $this->getRequest()->getData('email'),
            ]) ?>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <?= $this->Form->password('password', [
                        'id' => 'password', 'class' => 'form-control', 'required' => true,
                        'autocomplete' => 'current-password', 'placeholder' => 'Your password', 'value' => '',
                    ]) ?>
                    <button class="btn btn-outline-secondary password-toggle" type="button" data-toggle-password="#password" aria-label="Show password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <?= $this->Form->button('<i class="bi bi-box-arrow-in-right me-2"></i>Log in', [
                'class' => 'btn btn-primary w-100 py-2', 'escapeTitle' => false,
            ]) ?>
        <?= $this->Form->end() ?>

        <div class="d-flex align-items-center my-4 text-secondary small">
            <hr class="flex-grow-1"><span class="px-2">Representing a company?</span><hr class="flex-grow-1">
        </div>
        <?= $this->Html->link('<i class="bi bi-building-add me-2"></i>Register your organisation',
            ['action' => 'register'],
            ['class' => 'btn btn-outline-primary w-100', 'escape' => false]) ?>

        <p class="small text-secondary mt-4 mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Students and lecturers: your account is created by the administrator.
            After 5 wrong passwords the account is locked for 15 minutes.
        </p>
    </div>
</div>
