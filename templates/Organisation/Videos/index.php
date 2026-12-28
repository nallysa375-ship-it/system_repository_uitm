<?php
/**
 * Organisation > Browse student projects (cards + search + filters + bookmark).
 * Also used for "My bookmarks" ($onlyBookmarks = true).
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Video> $videos
 * @var array{q: string, year: string, category: string, tech: string, programme: string, susun: string} $filters
 * @var bool $hasFilters
 * @var bool $onlyBookmarks
 * @var int $bookmarkCount
 * @var array<int|string, int> $bookmarked
 * @var array<int|string, string> $years
 * @var array<string, string> $categories
 * @var array<string, string> $techs
 * @var array<string, string> $programmes
 * @var array<string, string> $sorts
 */
$this->assign('title', $onlyBookmarks ? 'My Bookmarks' : 'Browse Projects');
$this->Html->css('projects', ['block' => true]);
// keep the search / filter values in the pagination links
$this->Paginator->options(['url' => ['?' => array_filter($filters)]]);

// Thumbnail: full web address, or a path inside webroot
$assetUrl = function (?string $path): ?string {
    if (!$path) {
        return null;
    }

    return preg_match('#^https?://#i', $path) === 1 ? $path : $this->Url->build('/' . ltrim($path, '/'));
};
?>
<div class="page-header">
    <div>
        <h1><?= $onlyBookmarks ? 'My Bookmarks' : 'Explore Student Projects' ?></h1>
        <div class="subtitle">
            <?= $onlyBookmarks ? 'Projects you saved for later' : 'Discover student talent for internships or contract work' ?>
        </div>
    </div>
    <?php if ($onlyBookmarks) : ?>
        <?= $this->Html->link('<i class="bi bi-grid me-1"></i>All projects', ['action' => 'index'], ['class' => 'btn btn-outline-primary', 'escape' => false]) ?>
    <?php else : ?>
        <?= $this->Html->link(
            '<i class="bi bi-bookmark-heart me-1"></i>Bookmarks (' . (int)$bookmarkCount . ')',
            ['action' => 'bookmarks'],
            ['class' => 'btn btn-outline-primary', 'escape' => false],
        ) ?>
    <?php endif; ?>
</div>

<?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query'], 'class' => 'filter-bar']) ?>
<div class="row g-2 align-items-end">
    <div class="col-6 col-md-4 col-lg"><?= $this->Form->control('year', ['label' => 'Year', 'options' => $years, 'empty' => 'All']) ?></div>
    <div class="col-6 col-md-4 col-lg"><?= $this->Form->control('category', ['label' => 'Category', 'options' => $categories, 'empty' => 'All']) ?></div>
    <div class="col-6 col-md-4 col-lg"><?= $this->Form->control('tech', ['label' => 'Tech stack', 'options' => $techs, 'empty' => 'All']) ?></div>
    <div class="col-6 col-md-6 col-lg"><?= $this->Form->control('programme', ['label' => 'Programme', 'options' => $programmes, 'empty' => 'All']) ?></div>
    <div class="col-12 col-md-6 col-lg"><?= $this->Form->control('susun', ['label' => 'Sort by', 'options' => $sorts]) ?></div>
    <div class="col-12 col-md-8"><?= $this->Form->control('q', ['label' => 'Search', 'placeholder' => 'Search by title, category or tech stack']) ?></div>
    <div class="col-12 col-md-4 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit"><i class="bi bi-search me-1"></i>Search</button>
        <?php if ($hasFilters) : ?>
            <?= $this->Html->link('Clear', ['action' => $onlyBookmarks ? 'bookmarks' : 'index'], ['class' => 'btn btn-light']) ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->Form->end() ?>

<?php if (count($videos) === 0) : ?>
    <div class="card">
        <div class="card-body text-center p-5">
            <div class="feature-icon mx-auto mb-3"><i class="bi bi-collection-play"></i></div>
            <h2 class="h5">No projects found</h2>
            <p class="text-secondary mb-3">
                <?php if ($hasFilters) : ?>
                    Try a different search or clear the filters.
                <?php elseif ($onlyBookmarks) : ?>
                    You have not bookmarked any project yet.
                <?php else : ?>
                    No project has been published yet. Please check again later.
                <?php endif; ?>
            </p>
            <?php if ($hasFilters) : ?>
                <?= $this->Html->link('Clear filters', ['action' => $onlyBookmarks ? 'bookmarks' : 'index'], ['class' => 'btn btn-outline-primary']) ?>
            <?php endif; ?>
        </div>
    </div>
<?php else : ?>
    <div class="small text-secondary mb-3"><?= (int)$this->Paginator->param('count') ?> project(s) found</div>

    <div class="row g-4">
    <?php foreach ($videos as $video) : ?>
        <?php
        $thumb = $assetUrl($video->thumbnail_path);
        $isSaved = isset($bookmarked[$video->id]);
        ?>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card project-card h-100">
                <?= $this->Form->postLink(
                    '<i class="bi ' . ($isSaved ? 'bi-bookmark-fill' : 'bi-bookmark') . '"></i>',
                    ['action' => 'bookmark', $video->id],
                    [
                        'class' => 'btn btn-light btn-sm project-bookmark',
                        'escape' => false,
                        'title' => $isSaved ? 'Remove bookmark' : 'Bookmark this project',
                        'aria-label' => $isSaved ? 'Remove bookmark' : 'Bookmark this project',
                    ],
                ) ?>
                <?= $this->Html->link(
                    $thumb
                        ? '<img src="' . h($thumb) . '" alt="' . h($video->title) . '" loading="lazy">'
                        : '<span class="project-thumb-empty"><i class="bi bi-film"></i><span>No screenshot</span></span>',
                    ['action' => 'view', $video->id],
                    ['class' => 'project-thumb ratio ratio-16x9', 'escape' => false, 'aria-label' => 'Open ' . $video->title],
                ) ?>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        <span class="badge bg-primary-subtle text-primary-emphasis"><?= h($video->classroom->course_code ?? '-') ?></span>
                        <span class="badge bg-light text-dark border"><?= h($video->submitted_at->format('Y')) ?></span>
                    </div>
                    <h2 class="h6 fw-bold project-title">
                        <?= $this->Html->link($video->title, ['action' => 'view', $video->id]) ?>
                    </h2>
                    <div class="small text-secondary mb-3">
                        <?= h($video->category ?: 'Uncategorised') ?>
                        <?php if (!empty($video->tech_stack)) : ?>
                            &middot; <?= h($video->tech_stack) ?>
                        <?php endif; ?>
                    </div>
                    <div class="mt-auto d-flex flex-wrap gap-2">
                        <?= $this->Html->link(
                            '<i class="bi bi-briefcase me-1"></i>Offer Internship',
                            ['action' => 'view', $video->id, '?' => ['type' => 'internship'], '#' => 'offer'],
                            ['class' => 'btn btn-primary btn-sm rounded-pill', 'escape' => false],
                        ) ?>
                        <?= $this->Html->link(
                            'Contract',
                            ['action' => 'view', $video->id, '?' => ['type' => 'contract'], '#' => 'offer'],
                            ['class' => 'btn btn-outline-primary btn-sm rounded-pill'],
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <div class="card mt-4"><?= $this->element('pagination') ?></div>
<?php endif; ?>
