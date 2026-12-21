<?php
/**
 * Organisation (company) registration.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Register Organisation');
$this->append('script', '<script>document.querySelector(".auth-card-wrap").classList.add("wide");</script>');
?>
<div class="card shadow-sm">
    <div class="card-body p-4 p-md-5">
        <h2 class="h3 fw-bold mb-1">Register your organisation</h2>
        <p class="text-secondary mb-4">Organisations can view and evaluate student project videos. Your registration will be reviewed by the admin before you can log in.</p>

        <?= $this->Form->create($user, ['novalidate' => true]) ?>
            <?php if ($user->getError('company_details')) : ?>
                <div class="alert alert-danger py-2"><?= h(implode(' ', (array)$user->getError('company_details'))) ?></div>
            <?php endif; ?>

            <div class="form-section-title"><i class="bi bi-building me-1"></i>Company details</div>
            <div class="row">
                <div class="col-md-7"><?= $this->Form->control('organisation.company_name', ['label' => 'Company name', 'placeholder' => 'e.g. TechMaju Sdn. Bhd.', 'required' => true]) ?></div>
                <div class="col-md-5"><?= $this->Form->control('organisation.registration_no', ['label' => 'Registration no. (SSM)', 'placeholder' => 'e.g. 202301012345', 'required' => true]) ?></div>
                <div class="col-md-6"><?= $this->Form->control('organisation.industry', ['label' => 'Industry', 'placeholder' => 'e.g. Software Development']) ?></div>
                <div class="col-md-6"><?= $this->Form->control('organisation.website', ['label' => 'Website', 'type' => 'url', 'placeholder' => 'https://']) ?></div>
                <div class="col-12"><?= $this->Form->control('organisation.address', ['label' => 'Address', 'type' => 'textarea', 'rows' => 2]) ?></div>
            </div>

            <div class="form-section-title mt-2"><i class="bi bi-person-badge me-1"></i>Contact person &amp; login</div>
            <div class="row">
                <div class="col-md-6"><?= $this->Form->control('name', ['label' => 'Contact person name', 'required' => true]) ?></div>
                <div class="col-md-6"><?= $this->Form->control('phone', ['label' => 'Phone', 'placeholder' => 'e.g. 012-3456789']) ?></div>
                <div class="col-12"><?= $this->Form->control('email', ['type' => 'email', 'label' => 'Email (used to log in)', 'required' => true, 'autocomplete' => 'username']) ?></div>
                <div class="col-md-6"><?= $this->Form->control('password', ['type' => 'password', 'value' => '', 'required' => true, 'autocomplete' => 'new-password', 'help' => 'At least 8 characters with a letter and a number.']) ?></div>
                <div class="col-md-6"><?= $this->Form->control('confirm_password', ['type' => 'password', 'value' => '', 'label' => 'Confirm password', 'required' => true, 'autocomplete' => 'new-password']) ?></div>
            </div>

            <div class="form-check mb-3 <?= $user->getError('agree') ? 'has-error' : '' ?>">
                <input type="hidden" name="agree" value="0">
                <input class="form-check-input <?= $user->getError('agree') ? 'is-invalid' : '' ?>" type="checkbox" name="agree" value="1" id="agree"
                    <?= $this->getRequest()->getData('agree') ? 'checked' : '' ?>>
                <label class="form-check-label" for="agree">I confirm the information is correct and the organisation agrees to evaluate student work fairly and confidentially.</label>
                <?php if ($user->getError('agree')) : ?>
                    <div class="invalid-feedback d-block"><?= h(implode(' ', (array)$user->getError('agree'))) ?></div>
                <?php endif; ?>
            </div>

            <?= $this->Form->button('<i class="bi bi-send me-2"></i>Submit registration', ['class' => 'btn btn-primary w-100 py-2', 'escapeTitle' => false]) ?>
        <?= $this->Form->end() ?>

        <p class="text-center small mt-4 mb-0">Already registered? <?= $this->Html->link('Log in here', ['action' => 'login']) ?></p>
    </div>
</div>
