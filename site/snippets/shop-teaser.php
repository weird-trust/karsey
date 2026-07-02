<?php
$wines = page('shop')->children()->listed()->filterBy('intendedTemplate', 'wine')->limit(4);
$set   = page('shop')->children()->listed()->filterBy('intendedTemplate', 'set')->first();
?>
<section class="shop-teaser" x-data="{ filter: 'all' }">
  <?php foreach ($wines as $wine): ?>
    <?php snippet('product-card', ['product' => $wine]) ?>
  <?php endforeach ?>
  <?php if ($set): ?>
    <?php snippet('product-set', ['set' => $set]) ?>
  <?php endif ?>
</section>
