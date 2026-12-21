<?php
/**
 * Layout for PDF exports (rendered by dompdf - keep CSS simple, no Bootstrap).
 *
 * @var \App\View\AppView $this
 * @var string $title
 */
use Cake\Core\Configure;
use Cake\I18n\DateTime;

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title><?= h($title ?? 'Report') ?></title>
<style>
    @page { margin: 22mm 14mm 18mm 14mm; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5pt; color: #222; }
    header { position: fixed; top: -16mm; left: 0; right: 0; height: 12mm; border-bottom: 2px solid #3b2f8f; }
    header .brand { font-size: 12pt; font-weight: bold; color: #3b2f8f; }
    header .sub { font-size: 8pt; color: #666; }
    footer { position: fixed; bottom: -12mm; left: 0; right: 0; height: 8mm; font-size: 8pt; color: #888; border-top: 1px solid #ddd; padding-top: 2mm; }
    footer .page:after { content: counter(page); }
    h1 { font-size: 15pt; margin: 0 0 4px 0; }
    .meta { color: #555; font-size: 8.5pt; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #3b2f8f; color: #fff; text-align: left; padding: 5px 6px; font-size: 8.5pt; }
    td { padding: 4px 6px; border-bottom: 1px solid #e3e3e3; vertical-align: top; }
    tr:nth-child(even) td { background: #f6f5fb; }
    .badge { display: inline-block; padding: 1px 6px; border-radius: 8px; font-size: 7.5pt; background: #eee; }
    .muted { color: #888; }
    .summary td { border: none; padding: 2px 8px 2px 0; background: none !important; }
</style>
</head>
<body>
<header>
    <div class="brand"><?= h(Configure::read('App.title')) ?> &mdash; <?= h(Configure::read('App.fullTitle')) ?></div>
    <div class="sub">Generated <?= DateTime::now()->format('d M Y, h:i A') ?></div>
</header>
<footer>
    <span>Confidential - for internal use only</span>
    <span style="float:right">Page <span class="page"></span></span>
</footer>
<?= $this->fetch('content') ?>
</body>
</html>
