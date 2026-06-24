<section class="stage">
  <div class="stage__text">
    <h1 class="stage__headline"><?= $page->headline()->html() ?></h1>
    <p class="stage__subline"><?= $page->subline()->html() ?></p>
  </div>
  <div class="stage__image">
    <?php if ($image = $page->stage_image()->toFile()): ?>
      <img src="<?= $image->url() ?>" alt="<?= $image->alt() ?>">
    <?php endif ?>
  </div>
</section>