<section class="txt-teaser">
  <?php foreach ($page->txt_teaser_items()->toStructure() as $item): ?>
    <div class="txt-teaser__item">
      <?php if ($image = $item->item_image()->toFile()): ?>
        <div class="txt-teaser__image">
          <img src="<?= $image->url() ?>" alt="<?= $image->alt() ?>">
        </div>
      <?php endif ?>
      <div class="txt-teaser__text">
        <p class="txt-teaser__number"><?= $item->item_number()->html() ?></p>
        <h2 class="txt-teaser__headline"><?= $item->item_headline()->html() ?></h2>
        <p class="txt-teaser__copy"><?= $item->item_text()->html() ?></p>
      </div>
    </div>
  <?php endforeach ?>
</section>
