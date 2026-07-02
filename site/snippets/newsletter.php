<section class="newsletter">
  <div class="newsletter__inner">
    <span class="newsletter__badge"><?= $site->newsletter_badge()->or('immer bestens informiert') ?></span>
    <h2 class="newsletter__headline"><?= $site->newsletter_headline()->or("Neue Weine?\nAls erstes wissen.")->html()->nl2br() ?></h2>
    <p class="newsletter__subtext"><?= $site->newsletter_subtext()->or("Kein wöchentlicher Newsletter, kein Spam.\nNur eine Mail wenn etwas Neues in den Shop kommt — oder wenn etwas fast ausverkauft ist.")->html()->nl2br() ?></p>
    <form class="newsletter__form" action="" method="post">
      <input class="newsletter__input" type="email" name="email" placeholder="deine@email.de" required>
      <button class="newsletter__btn" type="submit"><?= $site->newsletter_button()->or('Eintragen') ?></button>
    </form>
    <p class="newsletter__disclaimer"><?= $site->newsletter_disclaimer()->or('Kein Abo, jederzeit abbestellbar. Wir hassen Spam genauso wie du.') ?></p>
  </div>
</section>
