<?php
$products = page('shop')->children()->listed()->filterBy('intendedTemplate', 'in', ['wine', 'set']);

// Rebsorten-Pills: slug => [Label, Hintergrund, Textfarbe]
$rebsorten = [
  'domina'          => ['Domina',         'var(--c-bordeaux)',  'var(--c-white)'],
  'silvaner'        => ['Silvaner',        'var(--c-green)',     'var(--c-white)'],
  'riesling'        => ['Riesling',        'var(--c-green-mid)', 'var(--c-white)'],
  'mueller-thurgau' => ['Müller-Thurgau',  'var(--c-blue)',      'var(--c-white)'],
  'gruenfraenkisch' => ['Grünfränkisch',   'var(--c-green-dark)','var(--c-white)'],
  'regent'          => ['Regent',          'var(--c-bordeaux-dark)','var(--c-white)'],
  'bacchus'         => ['Bacchus',         'var(--c-yellow-warm)','var(--c-ink)'],
  'muscaris'        => ['Muscaris',        'var(--c-amber-light)','var(--c-white)'],
  'piet-cuvee'      => ['Piet-Cuvée',      'var(--c-red)',       'var(--c-white)'],
];

// Weintyp-Pills
$weintypen = [
  'weisswein' => ['Weißwein',    'var(--c-cream-light)', 'var(--c-ink)'],
  'rotwein'   => ['Rotwein',     'var(--c-red)',         'var(--c-white)'],
  'petnat'    => ['PetNat',      'var(--c-pink)',        'var(--c-white)'],
  'orange'    => ['Orange Wine', 'var(--c-orange)',      'var(--c-white)'],
];
?>
<section class="shop-products" x-data="{ filter: 'all' }">

  <div class="shop-filter">
    <div class="shop-filter__row">
      <button type="button" class="shop-filter__pill shop-filter__pill--all" :class="{ 'is-active': filter === 'all' }" @click="filter = 'all'">Alle</button>
      <?php foreach ($rebsorten as $slug => $data): ?>
        <button type="button" class="shop-filter__pill" style="--pill-bg: <?= $data[1] ?>; --pill-text: <?= $data[2] ?>" :class="{ 'is-active': filter === '<?= $slug ?>' }" @click="filter = '<?= $slug ?>'"><?= $data[0] ?></button>
      <?php endforeach ?>
    </div>
    <div class="shop-filter__row">
      <?php foreach ($weintypen as $slug => $data): ?>
        <button type="button" class="shop-filter__pill" style="--pill-bg: <?= $data[1] ?>; --pill-text: <?= $data[2] ?>" :class="{ 'is-active': filter === '<?= $slug ?>' }" @click="filter = '<?= $slug ?>'"><?= $data[0] ?></button>
      <?php endforeach ?>
    </div>
  </div>

  <div class="shop-products__grid">
    <?php foreach ($products as $product): ?>
      <?php if ($product->intendedTemplate() == 'set'): ?>
        <?php snippet('product-set', ['set' => $product]) ?>
      <?php else: ?>
        <?php snippet('product-card', ['product' => $product]) ?>
      <?php endif ?>
    <?php endforeach ?>
  </div>

</section>
