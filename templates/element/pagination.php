<?php
/**
 * Bootstrap pagination bar + record counter. Usage: <?= $this->element('pagination') ?>
 *
 * @var \App\View\AppView $this
 */
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 px-3 py-3 border-top">
    <div class="small text-secondary"><?= $this->Paginator->counter('Showing {{start}}-{{end}} of {{count}} record(s)') ?></div>
    <?php if ($this->Paginator->hasPage(2)) : ?>
    <nav aria-label="Pagination">
        <ul class="pagination pagination-sm mb-0">
            <?= $this->Paginator->first('<i class="bi bi-chevron-double-left"></i>', ['escape' => false]) ?>
            <?= $this->Paginator->prev('<i class="bi bi-chevron-left"></i>', ['escape' => false]) ?>
            <?= $this->Paginator->numbers(['modulus' => 4]) ?>
            <?= $this->Paginator->next('<i class="bi bi-chevron-right"></i>', ['escape' => false]) ?>
            <?= $this->Paginator->last('<i class="bi bi-chevron-double-right"></i>', ['escape' => false]) ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>
