<?php snippet('header') ?>

<main class="site-main">
  <section class="cart-page" x-data>
    <h1 class="cart-page__title">Warenkorb</h1>

    <p class="cart-page__empty" x-show="$store.cart.count === 0" x-cloak>
      Dein Warenkorb ist noch leer. <a href="<?= url('shop') ?>">Weiter zum Shop</a>
    </p>

    <div class="cart-page__inner" x-show="$store.cart.count > 0" x-cloak>
      <ul class="cart-page__items">
        <template x-for="item in $store.cart.items" :key="item.key">
          <li class="cart-line">
            <div class="cart-line__img">
              <img :src="item.thumb" x-show="item.thumb" alt="" x-cloak>
            </div>
            <span class="cart-line__title" x-text="item.title"></span>
            <div class="cart-line__qty">
              <button type="button" @click="$store.cart.setQuantity(item.key, item.quantity - 1)" aria-label="Weniger">&minus;</button>
              <span x-text="item.quantity"></span>
              <button type="button" @click="$store.cart.setQuantity(item.key, item.quantity + 1)" aria-label="Mehr">+</button>
            </div>
            <span class="cart-line__sum" x-text="item.sumFormatted"></span>
            <button type="button" class="cart-line__remove" @click="$store.cart.remove(item.key)" aria-label="Entfernen">&times;</button>
          </li>
        </template>
      </ul>

      <div class="cart-page__summary">
        <div class="cart-page__total">
          <span>Summe</span>
          <span x-text="$store.cart.sumFormatted"></span>
        </div>
        <p class="cart-page__note">Versand und Bezahlung folgen im nächsten Schritt.</p>
      </div>
    </div>
  </section>
</main>

<?php snippet('footer') ?>
