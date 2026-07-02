<section class="faq" x-data="{ open: 0 }">
  <div class="faq__head">
    <h2 class="faq__headline"><?= $page->faq_headline()->or('Was ihr uns immer wieder fragt') ?></h2>
    <?php if ($page->faq_subline()->isNotEmpty()): ?>
      <p class="faq__subline"><?= $page->faq_subline() ?></p>
    <?php endif ?>
  </div>
  <ul class="faq__list">
    <?php $i = 0; foreach ($page->faq_items()->toStructure() as $item): ?>
      <li class="faq__item">
        <button type="button" class="faq__question" @click="open = (open === <?= $i ?> ? null : <?= $i ?>)" :class="{ 'is-open': open === <?= $i ?> }">
          <span><?= $item->question() ?></span>
          <span class="faq__icon" x-text="open === <?= $i ?> ? '×' : '+'">+</span>
        </button>
        <div class="faq__answer" x-show="open === <?= $i ?>">
          <p><?= $item->answer()->html()->nl2br() ?></p>
        </div>
      </li>
    <?php $i++; endforeach ?>
  </ul>
</section>
