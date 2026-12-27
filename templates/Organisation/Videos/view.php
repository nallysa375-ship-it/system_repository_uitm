<?php
/**
 * Organisation > One project: player, info and offer form.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Video $video
 * @var iterable<\App\Model\Entity\Offer> $myOffers
 * @var string $selectedType
 * @var bool $isBookmarked
 */
use App\Model\Entity\Offer;

$this->assign('title', $video->title);
$this->Html->css('projects', ['block' => true]);

$assetUrl = function (?string $path): ?string {
    if (!$path) {
        return null;
    }

    return preg_match('#^https?://#i', $path) === 1 ? $path : $this->Url->build('/' . ltrim($path, '/'));
};

$videoPath = (string)$video->video_path;
$videoUrl = $assetUrl($videoPath);
$thumbUrl = $assetUrl($video->thumbnail_path);
$isExternal = preg_match('#^https?://#i', $videoPath) === 1;

// YouTube links are shown inside the page; other links open in a new tab
$embedUrl = null;
if ($isExternal && preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_-]{11})#', $videoPath, $m) === 1) {
    $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
}

$studentName = $video->student->user->name ?? null;
$lecturerName = $video->classroom->lecturer->user->name ?? null;
?>
<div class="page-header">
    <div>
        <h1><?= h($video->title) ?></h1>
        <div class="subtitle">
            <?= h($video->classroom->course_code ?? '') ?> &middot; <?= h($video->classroom->code ?? '') ?>
            &middot; <?= h($video->submitted_at->format('Y')) ?>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= $this->Form->postLink(
            '<i class="bi ' . ($isBookmarked ? 'bi-bookmark-fill' : 'bi-bookmark') . ' me-1"></i>' . ($isBookmarked ? 'Bookmarked' : 'Bookmark'),
            ['action' => 'bookmark', $video->id],
            ['class' => 'btn btn-outline-primary', 'escape' => false],
        ) ?>
        <?= $this->Html->link('<i class="bi bi-arrow-left me-1"></i>All projects', ['action' => 'index'], ['class' => 'btn btn-outline-primary', 'escape' => false]) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <?php if ($embedUrl) : ?>
                <div class="ratio ratio-16x9 project-video">
                    <iframe src="<?= h($embedUrl) ?>" title="<?= h($video->title) ?>" allowfullscreen loading="lazy"></iframe>
                </div>
            <?php elseif (!$isExternal && $videoUrl) : ?>
                <video class="w-100 project-video" controls preload="metadata"<?= $thumbUrl ? ' poster="' . h($thumbUrl) . '"' : '' ?>>
                    <source src="<?= h($videoUrl) ?>">
                    Your browser cannot play this video.
                </video>
            <?php else : ?>
                <div class="ratio ratio-16x9 project-video">
                    <span class="project-thumb-empty" style="background: #1d1840; color: #fff;">
                        <i class="bi bi-play-circle"></i>
                        <?= $videoUrl
                            ? $this->Html->link('Open video in a new tab', $videoUrl, ['class' => 'btn btn-light btn-sm', 'target' => '_blank', 'rel' => 'noopener'])
                            : '<span>Video not available</span>' ?>
                    </span>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <h2 class="h6 fw-bold">About this project</h2>
                <p class="mb-0"><?= $video->description ? nl2br(h($video->description)) : '<span class="text-secondary">No description.</span>' ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i>Project info</div>
            <div class="card-body">
                <dl class="row details mb-0">
                    <dt class="col-5">Course</dt>
                    <dd class="col-7"><?= h($video->classroom->course_code ?? '-') ?><div class="small text-secondary"><?= h($video->classroom->course_name ?? '') ?></div></dd>
                    <dt class="col-5">Category</dt><dd class="col-7"><?= h($video->category ?: '-') ?></dd>
                    <dt class="col-5">Tech stack</dt><dd class="col-7"><?= h($video->tech_stack ?: '-') ?></dd>
                    <dt class="col-5">Class</dt><dd class="col-7"><?= h($video->classroom->code ?? '-') ?></dd>
                    <dt class="col-5">Semester</dt><dd class="col-7"><?= h($video->classroom->semester ?? '-') ?></dd>
                    <dt class="col-5">Programme</dt><dd class="col-7"><?= h($video->student->programme ?? '-') ?></dd>
                    <dt class="col-5">Student</dt><dd class="col-7"><?= h($studentName ?? 'Group project') ?></dd>
                    <dt class="col-5">Lecturer</dt><dd class="col-7"><?= h($lecturerName ?? '-') ?></dd>
                    <dt class="col-5">Submitted</dt><dd class="col-7"><?= h($video->submitted_at->format('d M Y')) ?></dd>
                </dl>
            </div>
        </div>

        <div class="card" id="offer">
            <div class="card-header"><i class="bi bi-briefcase me-1"></i>Make an offer</div>
            <div class="card-body">
                <?= $this->Form->create(null, ['url' => ['action' => 'offer', $video->id]]) ?>
                <div class="mb-3">
                    <label class="form-label d-block">Offer type</label>
                    <?php foreach (Offer::types() as $value => $label) : ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="offer-type-<?= h($value) ?>"
                                   value="<?= h($value) ?>"<?= $selectedType === $value ? ' checked' : '' ?>>
                            <label class="form-check-label" for="offer-type-<?= h($value) ?>"><?= h($label) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?= $this->Form->control('message', [
                    'type' => 'textarea',
                    'rows' => 4,
                    'maxlength' => 1000,
                    'label' => 'Message (optional)',
                    'placeholder' => 'Introduce your company and what you would like to offer.',
                ]) ?>
                <?= $this->Form->button('<i class="bi bi-send me-1"></i>Send offer', ['class' => 'btn btn-primary w-100', 'escapeTitle' => false]) ?>
                <?= $this->Form->end() ?>

                <?php if (count($myOffers) > 0) : ?>
                    <hr>
                    <div class="small fw-semibold mb-2">Your offers for this project</div>
                    <ul class="list-unstyled small mb-0">
                    <?php foreach ($myOffers as $o) : ?>
                        <li class="d-flex justify-content-between align-items-center py-1">
                            <span><?= h(Offer::types()[$o->type] ?? $o->type) ?>
                                <span class="text-secondary">&middot; <?= $o->created->timeAgoInWords() ?></span></span>
                            <span class="badge bg-secondary"><?= h(Offer::statuses()[$o->status] ?? $o->status) ?></span>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    var v = document.querySelector('video.project-video');
    if (!v) return;

    var box = document.createElement('div');
    box.style.cssText = 'position:relative;background:#000';
    v.before(box);
    box.appendChild(v);
    v.controls = false;

    var bar = document.createElement('div');
    bar.style.cssText = 'position:absolute;left:0;right:0;bottom:0;padding:8px 12px;background:rgba(0,0,0,.75);color:#fff';
    box.appendChild(bar);

    var seek = document.createElement('input');
    seek.type = 'range';
    seek.className = 'form-range';
    seek.min = 0;
    seek.max = 1000;
    seek.value = 0;
    bar.appendChild(seek);

    var row = document.createElement('div');
    row.className = 'd-flex align-items-center gap-2';
    bar.appendChild(row);

    function button(html, label, action) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'btn btn-sm text-white';
        b.innerHTML = html;
        b.title = label;
        b.setAttribute('aria-label', label);
        b.onclick = function () { action(b); };
        row.appendChild(b);
        return b;
    }
    function icon(name) { return '<i class="bi bi-' + name + ' fs-5"></i>'; }
    function toggle() { if (v.paused) v.play(); else v.pause(); }

    var play = button(icon('play-fill'), 'Play', toggle);
    button('-10s', 'Back 10 seconds', function () { v.currentTime -= 10; });
    button('+10s', 'Forward 10 seconds', function () { v.currentTime += 10; });

    var time = document.createElement('span');
    time.className = 'small me-auto';
    row.appendChild(time);

    var speeds = [1, 1.5, 2], i = 0;
    button('1x', 'Speed', function (b) {
        i = (i + 1) % speeds.length;
        v.playbackRate = v.defaultPlaybackRate = speeds[i];
        b.textContent = speeds[i] + 'x';
    });
    var sound = button(icon('volume-up-fill'), 'Sound', function () { v.muted = !v.muted; });
        var vol = document.createElement('input');
    vol.type = 'range';
    vol.className = 'form-range';
    vol.style.width = '90px';
    vol.min = 0;
    vol.max = 1;
    vol.step = 0.05;
    vol.value = 1;
    vol.title = 'Volume';
    vol.oninput = function () { v.volume = vol.value; v.muted = false; };
    row.appendChild(vol);
        vol.oninput = function () { v.volume = vol.value; v.muted = v.volume === 0; };
    v.addEventListener('volumechange', function () { vol.value = v.muted ? 0 : v.volume; });
    sound.onclick = function () {
        if (v.muted || v.volume === 0) { if (v.volume === 0) v.volume = 1; v.muted = false; }
        else v.muted = true;
    };
    document.addEventListener('keydown', function (e) {
        var t = e.target;
        if (t.tagName === 'TEXTAREA' || (t.tagName === 'INPUT' && t.type !== 'range')) return;
        if (e.code === 'Space') toggle();
        else if (e.code === 'ArrowLeft') v.currentTime -= 10;
        else if (e.code === 'ArrowRight') v.currentTime += 10;
        else return;
        e.preventDefault();
    });
    var full = button(icon('fullscreen'), 'Full screen', function () {
        if (document.fullscreenElement) document.exitFullscreen();
        else box.requestFullscreen();
    });

    function clock(s) {
        s = Math.floor(s || 0);
        return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0');
    }
    function update() {
        time.textContent = clock(v.currentTime) + ' / ' + clock(v.duration);
        seek.value = v.duration ? v.currentTime / v.duration * 1000 : 0;
    }
    v.onclick = toggle;
    v.onplay = function () { play.innerHTML = icon('pause-fill'); };
    v.onpause = function () { play.innerHTML = icon('play-fill'); };
    v.onvolumechange = function () { sound.innerHTML = icon(v.muted ? 'volume-mute-fill' : 'volume-up-fill'); };
    v.ontimeupdate = v.onloadedmetadata = update;
    seek.oninput = function () { if (v.duration) v.currentTime = seek.value / 1000 * v.duration; };
    update();

    document.addEventListener('fullscreenchange', function () {
        var on = document.fullscreenElement === box;
        full.innerHTML = icon(on ? 'fullscreen-exit' : 'fullscreen');
        v.style.height = on ? '100vh' : '';
    });

    // load the whole video first so that skipping works
    fetch(v.querySelector('source').src)
        .then(function (r) { if (!r.ok) throw new Error(); return r.blob(); })
        .then(function (blob) { v.src = URL.createObjectURL(blob); });
})();
</script>