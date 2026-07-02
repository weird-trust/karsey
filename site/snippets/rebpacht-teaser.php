<?php
$rebpachten = page('shop')->children()->listed()->filterBy('intendedTemplate', 'rebpacht');
?>
<section class="rebpacht" x-data>
  <div class="rebpacht__intro">
    <h2 class="rebpacht__headline"><?= $page->rebpacht_headline()->or('Rebpacht — ein Stück Steigerwald gehört dir')->html()->nl2br() ?></h2>
    <p class="rebpacht__subline"><?= $page->rebpacht_subline()->html() ?></p>
  </div>
  <div class="rebpacht__grid">
    <?php foreach ($rebpachten as $rebpacht): ?>
      <?php snippet('rebpacht-card', ['rebpacht' => $rebpacht]) ?>
    <?php endforeach ?>
  </div>
</section>
