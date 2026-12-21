<h1 class="h3"><?= $project->isNew() ? 'Projek baru' : 'Edit projek' ?></h1>
<?= $this->Form->create($project, ['type' => 'file']) ?>
<?= $this->Form->control('title', ['label' => 'Tajuk']) ?>
<?= $this->Form->control('description', ['label' => 'Deskripsi', 'type' => 'textarea']) ?>
<?= $this->Form->control('member_ids', ['label' => 'Ahli kumpulan (Ctrl + klik)', 'type' => 'select', 'multiple' => true, 'options' => $classmates, 'value' => $selected]) ?>
<?= $this->Form->control('video_url', ['label' => 'Link video', 'help' => 'Atau upload MP4 di bawah']) ?>
<?= $this->Form->control('github_url', ['label' => 'Link GitHub']) ?>
<label class="form-label">Fail (PDF, Word, PowerPoint, ZIP, MP4; 30MB setiap satu)</label>
<?= $this->Form->file('attachments[]', ['multiple' => true, 'class' => 'form-control mb-3']) ?>
<label class="form-label">Screenshot (JPG, PNG)</label>
<?= $this->Form->file('screenshots[]', ['multiple' => true, 'class' => 'form-control mb-3']) ?>
<?= $this->Form->control('publish_consent', ['type' => 'checkbox', 'label' => 'Saya bersetuju projek ini dipaparkan kepada umum']) ?>
<button name="do" value="draft" class="btn btn-outline-secondary">Simpan draf</button>
<button name="do" value="submit" class="btn btn-primary">Hantar projek</button>
<?= $this->Form->end() ?>
