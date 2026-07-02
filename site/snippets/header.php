<?php
// Cache-Busting: hängt die Änderungszeit als ?v= an, damit Browser
// aktualisierte Assets sofort laden.
$rev = fn (string $path): string =>
  file_exists($file = $kirby->root('index') . '/' . $path)
    ? url($path) . '?v=' . filemtime($file)
    : url($path);
?>
<!doctype html>
<html lang="<?= $kirby->language()->code() ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page->title()->html() ?> – <?= $site->title()->html() ?></title>
  <link rel="stylesheet" href="<?= $rev('assets/css/fonts.css') ?>">
  <link rel="stylesheet" href="<?= $rev('assets/css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= $rev('assets/css/base.css') ?>">
  <script defer src="<?= $rev('assets/js/cart.js') ?>"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
  <?php if ($kirby->option('debug')): ?>
  <script async src="https://localhost:3000/browser-sync/browser-sync-client.js"></script>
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
      <a href="<?= $site->url() ?>"<?= $page->isHomePage() ? ' aria-current="page"' : '' ?>>Home</a>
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

      <button type="button" class="cart-toggle" @click="$store.cart.open = true" aria-label="Warenkorb">
        Warenkorb
        <span class="cart-toggle__count" x-show="$store.cart.count > 0" x-text="$store.cart.count" x-cloak></span>
      </button>
    </div>

  </nav>
</header>

<div class="cart-drawer" x-data x-cloak x-show="$store.cart.open" @keydown.escape.window="$store.cart.open = false">
  <div class="cart-drawer__overlay" @click="$store.cart.open = false"></div>
  <aside class="cart-drawer__panel">
    <div class="cart-drawer__head">
      <span class="cart-drawer__title">Warenkorb</span>
      <button type="button" class="cart-drawer__close" @click="$store.cart.open = false" aria-label="Schließen">&times;</button>
    </div>

    <p class="cart-drawer__empty" x-show="$store.cart.count === 0">Dein Warenkorb ist noch leer.</p>

    <ul class="cart-drawer__items" x-show="$store.cart.count > 0">
      <template x-for="item in $store.cart.items" :key="item.key">
        <li class="cart-item">
          <div class="cart-item__img">
            <img :src="item.thumb" x-show="item.thumb" alt="" x-cloak>
          </div>
          <span class="cart-item__title" x-text="item.title"></span>
          <button type="button" class="cart-item__remove" @click="$store.cart.remove(item.key)" aria-label="Entfernen">&times;</button>
          <div class="cart-item__qty">
            <button type="button" @click="$store.cart.setQuantity(item.key, item.quantity - 1)" aria-label="Weniger">&minus;</button>
            <span x-text="item.quantity"></span>
            <button type="button" @click="$store.cart.setQuantity(item.key, item.quantity + 1)" aria-label="Mehr">+</button>
          </div>
          <span class="cart-item__sum" x-text="item.sumFormatted"></span>
        </li>
      </template>
    </ul>

    <div class="cart-drawer__foot" x-show="$store.cart.count > 0">
      <div class="cart-drawer__total">
        <span>Summe</span>
        <span x-text="$store.cart.sumFormatted"></span>
      </div>
      <a class="cart-drawer__checkout" href="<?= url('warenkorb') ?>">Zum Warenkorb</a>
    </div>
  </aside>
</div>
