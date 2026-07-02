<?php if (($images ?? null) && $images->count()): ?>
<section class="slideshow" x-data="{ active: 0, count: <?= $images->count() ?> }">
  <?php if (($headline ?? null) && $headline->isNotEmpty()): ?>
    <h2 class="slideshow__headline"><?= $headline->html() ?></h2>
  <?php endif ?>

  <div class="slideshow__viewport">
    <?php $i = 0; foreach ($images as $img): ?>
      <div class="slideshow__slide" x-show="active === <?= $i ?>"<?= $i > 0 ? ' x-cloak' : '' ?>>
        <img src="<?= $img->url() ?>" alt="<?= $img->alt() ?>">
      </div>
    <?php $i++; endforeach ?>

    <?php if ($images->count() > 1): ?>
      <button type="button" class="slideshow__nav slideshow__nav--prev" @click="active = (active - 1 + count) % count" aria-label="Zurück">&larr;</button>
      <button type="button" class="slideshow__nav slideshow__nav--next" @click="active = (active + 1) % count" aria-label="Weiter">&rarr;</button>
    <?php endif ?>
  </div>

  <?php if ($images->count() > 1): ?>
    <div class="slideshow__dots">
      <?php for ($d = 0; $d < $images->count(); $d++): ?>
        <button type="button" class="slideshow__dot" :class="{ 'is-active': active === <?= $d ?> }" @click="active = <?= $d ?>" aria-label="Bild <?= $d + 1 ?>"></button>
      <?php endfor ?>
    </div>
  <?php endif ?>
</section>
<?php endif ?>
