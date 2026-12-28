<h1 class="h3"><?= $isNew ? 'New project' : 'Edit and resubmit project' ?></h1>
<?= $this->Form->create($video, ['type' => 'file']) ?>
<?= $this->Form->control('title', ['label' => 'Title']) ?>
<?= $this->Form->control('description', ['label' => 'Description', 'type' => 'textarea']) ?>
<?= $this->Form->control('category', ['label' => 'Category', 'list' => 'project-categories', 'help' => 'For example: Mobile App, E-Commerce, Booking']) ?>
<datalist id="project-categories">
    <?php foreach (['Mobile App', 'E-Commerce', 'Booking', 'Community', 'Management', 'Other'] as $c): ?><option value="<?= h($c) ?>"><?php endforeach; ?>
</datalist>
<?= $this->Form->control('tech_stack', ['label' => 'Tech stack', 'help' => 'For example: PHP, MySQL, Bootstrap']) ?>
<?= $this->Form->control('member_ids', ['label' => 'Group members (Ctrl + click to select several)', 'type' => 'select', 'multiple' => true, 'options' => $classmates, 'value' => $selected]) ?>
<?= $this->Form->control('video_url', ['label' => 'Video link', 'value' => $videoUrl, 'help' => 'YouTube links play on the page. Or upload an MP4 file below.']) ?>
<?= $this->Form->control('github_url', ['label' => 'GitHub link']) ?>
<label class="form-label">Files (PDF, Word, PowerPoint, ZIP, MP4; up to 30MB each)</label>
<?= $this->Form->file('attachments[]', ['multiple' => true, 'class' => 'form-control mb-3']) ?>
<label class="form-label">Screenshots (JPG, PNG). The first one becomes the project thumbnail.</label>
<?= $this->Form->file('screenshots[]', ['multiple' => true, 'class' => 'form-control mb-3']) ?>
<?= $this->Form->control('publish_consent', ['type' => 'checkbox', 'label' => 'I agree to let this project be shown to organisations once it is approved']) ?>
<button class="btn btn-primary"><?= $isNew ? 'Submit project' : 'Resubmit project' ?></button>
<?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
<?= $this->Form->end() ?>
