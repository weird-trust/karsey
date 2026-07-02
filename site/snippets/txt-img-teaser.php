<section class="txt-img-teaser">
  <div class="txt-img-teaser__text">
    <h2 class="txt-img-teaser__headline"><?= $page->teaser_headline()->html() ?></h2>
   <ul class="teaser__contrasts">
    <?php foreach ($page->teaser_contrasts()->toStructure() as $item): ?>
      <li>
        <s><?= $item->before()->html() ?></s> → <?= $item->after()->html() ?>
      </li>
    <?php endforeach ?>
  </ul>
    <a href="<?= $page->teaser_link()->url() ?>"><?= $page->teaser_label()?></a>
  </div>
  <div class="txt-img-teaser__image">
    <?php if ($image = $page->txt_image()->toFile()): ?>
      <img src="<?= $image->url() ?>" alt="<?= $image->alt() ?>">
    <?php endif ?>
  </div>
</section>