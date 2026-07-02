<div class="set-card" x-show="filter === 'all'">
  <div class="set-card__left">
    <div class="set-card__image">
      <?php if ($image = $set->set_image()->toFile()): ?>
        <img src="<?= $image->url() ?>" alt="<?= $image->alt() ?>">
      <?php endif ?>
    </div>
    <p class="set-card__title"><?= $set->title() ?></p>
    <p class="set-card__price"><?= $set->price() ?> €</p>
    <p class="set-card__descriptor"><?= $set->set_descriptor() ?></p>
    <button type="button" class="set-card__btn" @click="$store.cart.add('<?= $set->id() ?>')">Hinzufügen</button>
  </div>
  <div class="set-card__right">
    <p class="set-card__headline"><?= $set->set_headline() ?></p>
    <ul class="set-card__wines">
      <?php foreach ($set->set_wines()->toStructure() as $item): ?>
        <li class="set-card__wine-item">
          <span class="set-card__qty">1x</span>
          <span><?= $item->wine_name() ?> · <?= $item->wine_price() ?> € · <?= $item->wine_details() ?> <?= $item->wine_description() ?></span>
        </li>
      <?php endforeach ?>
    </ul>
  </div>
</div>
