<?php
$wine = $page;

// Eckdaten als beschriftete Werte für die Aufzählung
$eckdaten = [];
if ($wine->weintyp()->isNotEmpty())        $eckdaten['Weintyp']          = $wine->weintyp()->toDisplay();
if ($wine->rebsorte()->isNotEmpty())       $eckdaten['Rebsorte']         = $wine->rebsorte()->toDisplay();
if ($wine->jahrgang_label()->isNotEmpty())  $eckdaten['Jahrgang']         = (string)$wine->jahrgang_label();
elseif ($wine->jahrgang()->isNotEmpty())    $eckdaten['Jahrgang']         = (string)$wine->jahrgang();
if ($wine->groesse()->isNotEmpty())         $eckdaten['Füllmenge']        = (string)$wine->groesse();
if ($wine->alkohol()->isNotEmpty())         $eckdaten['Alkohol']          = (string)$wine->alkohol();
if ($wine->restzucker()->isNotEmpty())      $eckdaten['Restzucker']       = (string)$wine->restzucker();
if ($wine->saeure()->isNotEmpty())          $eckdaten['Säure']            = (string)$wine->saeure();
if ($wine->maische()->isNotEmpty())         $eckdaten['Maischestandzeit'] = (string)$wine->maische();
if ($wine->ausbau()->isNotEmpty())          $eckdaten['Ausbau']           = (string)$wine->ausbau();
if ($wine->verschluss()->isNotEmpty())      $eckdaten['Verschluss']       = (string)$wine->verschluss();

// Kurz-Meta für die Sticky-Leiste
$bandSpecs = array_filter([
  $wine->weintyp()->isNotEmpty() ? $wine->weintyp()->toDisplay() : null,
  $wine->jahrgang_label()->isNotEmpty() ? (string)$wine->jahrgang_label() : null,
  $wine->groesse()->isNotEmpty() ? (string)$wine->groesse() : null,
  $wine->alkohol()->isNotEmpty() ? 'Alkohol ' . $wine->alkohol() : null,
]);

$emoji = [
  'apfel' => '🍏', 'birne' => '🍐', 'kirsche' => '🍒', 'zitrone' => '🍋',
  'wassermelone' => '🍉', 'pfirsich' => '🍑', 'beere' => '🫐', 'honig' => '🍯',
];

$koerper  = $wine->koerper()->toInt();
$related  = page('shop')->children()->listed()->filterBy('intendedTemplate', 'wine')->not($wine)->limit(4);
$relatedSet = page('shop')->children()->listed()->filterBy('intendedTemplate', 'set')->first();
?>
<?php snippet('header') ?>

<main class="site-main">

  <section class="wine-detail">
    <div class="wine-detail__hero">

      <div class="wine-detail__media">
        <?php if ($image = $wine->wine_image()->toFile()): ?>
          <img src="<?= $image->url() ?>" alt="<?= $image->alt() ?>">
        <?php endif ?>
      </div>

      <div class="wine-detail__info">
        <?php if ($wine->natural_wine()->isTrue()): ?>
          <span class="wine-detail__badge">Natural Wine</span>
        <?php endif ?>

        <h1 class="wine-detail__title"><?= $wine->title() ?></h1>
        <p class="wine-detail__price"><?= $wine->price() ?> €</p>

        <?php if ($wine->zum_wein()->isNotEmpty()): ?>
          <p class="wine-detail__prose"><?= $wine->zum_wein()->html()->nl2br() ?></p>
        <?php endif ?>

        <dl class="wine-detail__facts">
          <?php if ($koerper): ?>
            <div class="wine-detail__fact">
              <dt>Körper</dt>
              <dd>
                <div class="wine-detail__scale">
                  <span>Light</span>
                  <div class="wine-detail__dots">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                      <span class="wine-detail__dot<?= $i <= $koerper ? ' is-filled' : '' ?>"></span>
                    <?php endfor ?>
                  </div>
                  <span>Full</span>
                </div>
              </dd>
            </div>
          <?php endif ?>
          <?php if ($wine->tastes_like()->isNotEmpty()): ?>
            <div class="wine-detail__fact">
              <dt>Tastes Like</dt>
              <dd class="wine-detail__tastes">
                <?php foreach ($wine->tastes_like()->split(',') as $slug): ?>
                  <span class="wine-detail__taste" title="<?= $slug ?>"><?= $emoji[$slug] ?? '•' ?></span>
                <?php endforeach ?>
              </dd>
            </div>
          <?php endif ?>
          <?php if ($wine->tasting_notes()->isNotEmpty()): ?>
            <div class="wine-detail__fact">
              <dt>Tasting Notes</dt>
              <dd><?= $wine->tasting_notes()->html()->nl2br() ?></dd>
            </div>
          <?php endif ?>
          <?php if ($wine->trinktemperatur()->isNotEmpty()): ?>
            <div class="wine-detail__fact">
              <dt>Trinktemperatur</dt>
              <dd><?= $wine->trinktemperatur() ?></dd>
            </div>
          <?php endif ?>
          <?php if ($wine->speisebegleitung()->isNotEmpty()): ?>
            <div class="wine-detail__fact">
              <dt>Speisebegleitung</dt>
              <dd><?= $wine->speisebegleitung()->html()->nl2br() ?></dd>
            </div>
          <?php endif ?>
          <?php if ($wine->jahrgang_text()->isNotEmpty()): ?>
            <div class="wine-detail__fact">
              <dt>Jahrgang</dt>
              <dd><?= $wine->jahrgang_text()->html()->nl2br() ?></dd>
            </div>
          <?php endif ?>
          <?php foreach ($eckdaten as $label => $value): ?>
            <div class="wine-detail__fact">
              <dt><?= $label ?></dt>
              <dd><?= $value ?></dd>
            </div>
          <?php endforeach ?>
        </dl>
      </div>

    </div>

    <div class="wine-band"
         x-data="{ visible: false }"
         @scroll.window.throttle.100ms="visible = window.scrollY > 240 && (window.innerHeight + window.scrollY) < document.body.offsetHeight - 160"
         :class="{ 'is-visible': visible }">
      <div class="wine-band__inner">
        <div class="wine-band__info">
          <span class="wine-band__title"><?= $wine->title() ?></span>
          <?php if ($bandSpecs): ?>
            <span class="wine-band__meta"><?= implode(' · ', $bandSpecs) ?></span>
          <?php endif ?>
        </div>
        <div class="wine-band__actions">
          <span class="wine-band__price"><?= $wine->price() ?> €</span>
          <button type="button" class="wine-band__btn" @click="$store.cart.add('<?= $wine->id() ?>')">Hinzufügen</button>
          <a class="wine-band__btn wine-band__btn--ghost" href="<?= page('contact') ? page('contact')->url() : '#' ?>">Persönlich Probieren</a>
        </div>
      </div>
    </div>
  </section>

  <section class="related">
    <div class="related__head">
      <h2 class="related__headline">Ebenfalls aus dem Steigerwald</h2>
      <p class="related__subline">Weitere Weine von KarSey</p>
    </div>
    <div class="shop-teaser" x-data="{ filter: 'all' }">
      <?php foreach ($related as $item): ?>
        <?php snippet('product-card', ['product' => $item]) ?>
      <?php endforeach ?>
      <?php if ($relatedSet): ?>
        <?php snippet('product-set', ['set' => $relatedSet]) ?>
      <?php endif ?>
    </div>
    <?php snippet('shop-cta') ?>
  </section>

  <?php snippet('testimonials', ['source' => page('shop')]) ?>
  <?php snippet('newsletter') ?>
</main>

<?php snippet('footer') ?>
