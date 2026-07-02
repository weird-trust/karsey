<section class="zwei-teaser">
  <?php foreach ($page->zwei_teaser_items()->toStructure() as $person): ?>
    <div class="zwei-teaser__item">
      <div class="zwei-teaser__header">
        <?php if ($image = $person->person_image()->toFile()): ?>
          <div class="zwei-teaser__image">
            <img src="<?= $image->url() ?>" alt="<?= $image->alt() ?>">
          </div>
        <?php endif ?>
        <div class="zwei-teaser__identity">
          <h2 class="zwei-teaser__name"><?= $person->person_name() ?></h2>
          <p class="zwei-teaser__role"><?= $person->person_role() ?></p>
        </div>
      </div>
      <p class="zwei-teaser__copy"><?= $person->person_text() ?></p>
    </div>
  <?php endforeach ?>
</section>
