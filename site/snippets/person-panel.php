<div class="person-panel person-panel--<?= $person['color'] ?>">
  <div class="person-panel__head">
    <div class="person-panel__avatar">
      <?php if ($person['image']): ?>
        <img src="<?= $person['image']->url() ?>" alt="<?= $person['image']->alt() ?>">
      <?php endif ?>
    </div>
    <h2 class="person-panel__name">
      <?= $person['name']->html() ?><br><span class="person-panel__role"><?= $person['role']->html() ?></span>
    </h2>
  </div>

  <?php if ($person['description']->isNotEmpty()): ?>
    <div class="person-panel__desc"><?= $person['description']->html()->nl2br() ?></div>
  <?php endif ?>

  <dl class="person-panel__facts">
    <?php foreach (['Ausbildung' => $person['ausbildung'], 'Heimat' => $person['heimat'], 'Schwerpunkt' => $person['schwerpunkt']] as $label => $val): ?>
      <?php if ($val->isNotEmpty()): ?>
        <dt><?= $label ?></dt>
        <dd><?= $val->html() ?></dd>
      <?php endif ?>
    <?php endforeach ?>
  </dl>

  <?php if (!empty($person['process'])): ?>
    <div class="person-panel__process">
      <?php if ($person['process_title']->isNotEmpty()): ?>
        <h3 class="person-panel__process-title"><?= $person['process_title']->html() ?></h3>
      <?php endif ?>
      <ol class="person-panel__steps">
        <?php foreach ($person['process'] as $step): ?>
          <li><?= esc($step) ?></li>
        <?php endforeach ?>
      </ol>
    </div>
  <?php endif ?>
</div>
