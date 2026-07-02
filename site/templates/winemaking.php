<?php
$splitLines = fn ($field) => $field->isNotEmpty()
  ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $field->value())), fn ($l) => $l !== ''))
  : [];

$pia = [
  'name'          => $page->pia_name(),
  'role'          => $page->pia_role(),
  'image'         => $page->pia_image()->toFile(),
  'color'         => $page->pia_color()->or('green'),
  'description'   => $page->pia_description(),
  'ausbildung'    => $page->pia_ausbildung(),
  'heimat'        => $page->pia_heimat(),
  'schwerpunkt'   => $page->pia_schwerpunkt(),
  'process_title' => $page->pia_process_title(),
  'process'       => $splitLines($page->pia_process()),
];

$cris = [
  'name'          => $page->cris_name(),
  'role'          => $page->cris_role(),
  'image'         => $page->cris_image()->toFile(),
  'color'         => $page->cris_color()->or('pink'),
  'description'   => $page->cris_description(),
  'ausbildung'    => $page->cris_ausbildung(),
  'heimat'        => $page->cris_heimat(),
  'schwerpunkt'   => $page->cris_schwerpunkt(),
  'process_title' => $page->cris_process_title(),
  'process'       => $splitLines($page->cris_process()),
];

$featured = $page->featured_wines()->toPages();
if ($featured->count() === 0 && page('shop')) {
  $featured = page('shop')->children()->listed()->filterBy('intendedTemplate', 'wine')->limit(3);
}
?>
<?php snippet('header') ?>

<main class="site-main">

  <section class="wm-intro">
    <h1 class="wm-intro__headline"><?= $page->intro_headline()->html() ?></h1>
    <?php if ($page->intro_text()->isNotEmpty()): ?>
      <p class="wm-intro__text"><?= $page->intro_text()->html()->nl2br() ?></p>
    <?php endif ?>
  </section>

  <?php if ($page->hero_images()->toFiles()->count()): ?>
    <section class="wm-hero">
      <?php foreach ($page->hero_images()->toFiles() as $img): ?>
        <div class="wm-hero__img"><img src="<?= $img->url() ?>" alt="<?= $img->alt() ?>"></div>
      <?php endforeach ?>
    </section>
  <?php endif ?>

  <section class="wm-people">
    <?php snippet('person-panel', ['person' => $pia]) ?>
    <?php snippet('person-panel', ['person' => $cris]) ?>
  </section>

  <?php snippet('slideshow', [
    'images'   => $page->slideshow_images()->toFiles(),
    'headline' => $page->slideshow_headline(),
  ]) ?>

  <?php if ($featured->count()): ?>
    <section class="wm-featured">
      <div class="wm-featured__head">
        <h2 class="wm-featured__headline"><?= $page->featured_headline()->or('Weine von Pia & Cris') ?></h2>
      </div>
      <div class="wm-featured__grid" x-data="{ filter: 'all' }">
        <?php foreach ($featured as $wine): ?>
          <?php snippet('product-card', ['product' => $wine]) ?>
        <?php endforeach ?>
      </div>
      <?php snippet('shop-cta') ?>
    </section>
  <?php endif ?>

  <?php snippet('newsletter') ?>
</main>

<?php snippet('footer') ?>
