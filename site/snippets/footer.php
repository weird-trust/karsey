<footer class="site-footer">
  <div class="site-footer__inner">

    <div class="site-footer__col">
      <h3>Versand deutschlandweit</h3>
      <p>Sicher verpackt, kühl verschickt.</p>
    </div>

    <div class="site-footer__col">
      <h3>Selbstabholung</h3>
      <p>Im Steigerwald abholen —<br>persönlich, mit Voranmeldung.<br>Manchmal gibts eine Kostprobe dazu. ;)</p>
    </div>

    <div class="site-footer__col">
      <h3>Fragen?</h3>
      <p>Direkt an Pia oder Cris – kein Ticketsystem, kein Bot</p>
      <a class="site-footer__email" href="mailto:hallo@karsey-winemaking.de">hallo@karsey-winemaking.de</a>
    </div>

  </div>

  <div class="site-footer__bottom">
    <div class="site-footer__bottom-left">
      <a href="<?= $site->url() ?>">
        <img src="<?= url('assets/svg/logo.svg') ?>" alt="<?= $site->title()->html() ?>" height="40">
      </a>
      <p>© <?= $site->title()->html() ?>, <?= date('Y') ?></p>
    </div>
    <nav class="site-footer__legal">
      <a href="#">Impressum</a>
      <a href="#">Datenschutz</a>
      <a href="#">AGB</a>
      <a href="#">Widerruf</a>
    </nav>
  </div>
</footer>

</body>
</html>
