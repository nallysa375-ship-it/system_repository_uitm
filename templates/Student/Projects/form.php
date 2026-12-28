<h1 class="h3"><?= $project->isNew() ? 'New project' : 'Edit project' ?></h1>
<?= $this->Form->create($project, ['type' => 'file']) ?>
<?= $this->Form->control('title', ['label' => 'Title']) ?>
<?= $this->Form->control('description', ['label' => 'Description', 'type' => 'textarea']) ?>
<?= $this->Form->control('member_ids', ['label' => 'Group members (Ctrl + click to select several)', 'type' => 'select', 'multiple' => true, 'options' => $classmates, 'value' => $selected]) ?>
<?= $this->Form->control('video_url', ['label' => 'Video link', 'help' => 'Or upload an MP4 file below']) ?>
<?= $this->Form->control('github_url', ['label' => 'GitHub link']) ?>
<label class="form-label">Files (PDF, Word, PowerPoint, ZIP, MP4; up to 30MB each)</label>
<?= $this->Form->file('attachments[]', ['multiple' => true, 'class' => 'form-control mb-3']) ?>
<label class="form-label">Screenshots (JPG, PNG)</label>
<?= $this->Form->file('screenshots[]', ['multiple' => true, 'class' => 'form-control mb-3']) ?>
<?= $this->Form->control('publish_consent', ['type' => 'checkbox', 'label' => 'I agree to let this project be shown to the public']) ?>
<button name="do" value="draft" class="btn btn-outline-secondary">Save draft</button>
<button name="do" value="submit" class="btn btn-primary">Submit project</button>
<?= $this->Form->end() ?>
