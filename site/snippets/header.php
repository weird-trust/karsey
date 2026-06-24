<!doctype html>
<html lang="<?= $kirby->language()->code() ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page->title()->html() ?> – <?= $site->title()->html() ?></title>
  <link rel="stylesheet" href="<?= url('assets/css/fonts.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/base.css') ?>">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
  <?php if ($kirby->option('debug')): ?>
  <script async src="http://localhost:3000/browser-sync/browser-sync-client.js"></script>
  <?php endif ?>
</head>
<body>

<header class="site-header">
  <nav class="site-nav" x-data="{ open: false }" :data-open="open">

    <button class="site-nav__burger" @click="open = !open" :aria-expanded="open" aria-label="Menü">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <div class="site-nav__links">
      <a href="<?= page('winemaking') ? page('winemaking')->url() : '#' ?>">Winemaking</a>
      <a href="<?= page('shop') ? page('shop')->url() : '#' ?>">Shop</a>
      <a href="<?= page('contact') ? page('contact')->url() : '#' ?>">Contact</a>
    </div>

    <a href="<?= $site->url() ?>" class="site-nav__logo">
      <img src="<?= url('assets/svg/logo.svg') ?>" alt="<?= $site->title()->html() ?>" width="179" height="56">
    </a>

    <div class="site-nav__meta">
      <?php foreach ($kirby->languages() as $language): ?>
        <a
          href="<?= $page->url($language->code()) ?>"
          class="lang-switch<?= $language->code() === $kirby->language()->code() ? ' is-active' : '' ?>"
          hreflang="<?= $language->code() ?>"
        ><?= strtoupper($language->code()) ?></a>
      <?php endforeach ?>
    </div>

  </nav>
</header>
