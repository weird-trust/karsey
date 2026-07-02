<div class="product-card"
     data-tags="<?= $product->rebsorte() ?> <?= $product->weintyp() ?>"
     x-show="filter === 'all' || $el.dataset.tags.split(' ').includes(filter)">
  <a class="product-card__link" href="<?= $product->url() ?>">
    <div class="product-card__image">
      <?php if ($product->low_intervention()->isTrue()): ?>
        <span class="product-card__badge">Low Intervention</span>
      <?php endif ?>
      <?php if ($image = $product->wine_image()->toFile()): ?>
        <img src="<?= $image->url() ?>" alt="<?= $image->alt() ?>">
      <?php endif ?>
    </div>
    <div class="product-card__text">
      <h3 class="product-card__headline"><?= $product->title() ?></h3>
      <h3 class="product-card__price"><?= $product->price() ?> €</h3>
      <p class="product-card__copy"><?= $product->weintyp()->toDisplay() ?> · Jahrgang <?= $product->jahrgang() ?></p>
    </div>
  </a>
  <button type="button" class="product-card__btn" @click="$store.cart.add('<?= $product->id() ?>')">Hinzufügen</button>
</div>
