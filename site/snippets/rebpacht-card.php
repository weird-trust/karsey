<div class="rebpacht-card">
  <?php if ($rebpacht->rebpacht_badge()->isNotEmpty()): ?>
    <span class="rebpacht-card__badge"><?= $rebpacht->rebpacht_badge() ?></span>
  <?php endif ?>
  <h3 class="rebpacht-card__title"><?= $rebpacht->title() ?></h3>
  <p class="rebpacht-card__price"><?= $rebpacht->price() ?> €</p>
  <?php if ($rebpacht->rebpacht_meta()->isNotEmpty()): ?>
    <p class="rebpacht-card__meta"><?= $rebpacht->rebpacht_meta() ?></p>
  <?php endif ?>
  <ul class="rebpacht-card__features">
    <?php foreach ($rebpacht->rebpacht_features()->toStructure() as $item): ?>
      <li class="rebpacht-card__feature"><?= $item->feature() ?></li>
    <?php endforeach ?>
  </ul>
  <button type="button" class="rebpacht-card__btn" @click="$store.cart.add('<?= $rebpacht->id() ?>')">Hinzufügen</button>
</div>
