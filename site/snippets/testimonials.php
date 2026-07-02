<?php $source = $source ?? $page; ?>
<section class="testimonials">
  <div class="testimonials__head">
    <h2 class="testimonials__headline"><?= $source->testimonials_headline()->or('Was unsere Kunden sagen') ?></h2>
    <?php if ($source->testimonials_subline()->isNotEmpty()): ?>
      <p class="testimonials__subline"><?= $source->testimonials_subline() ?></p>
    <?php endif ?>
  </div>
  <div class="testimonials__grid">
    <?php foreach ($source->testimonials_items()->toStructure() as $item): ?>
      <figure class="testimonials__item">
        <blockquote class="testimonials__quote"><?= $item->quote()->html()->nl2br() ?></blockquote>
        <figcaption class="testimonials__author">
          <span class="testimonials__name"><?= $item->author() ?></span>
          <?php if ($item->author_meta()->isNotEmpty()): ?>
            <span class="testimonials__meta"><?= $item->author_meta() ?></span>
          <?php endif ?>
        </figcaption>
      </figure>
    <?php endforeach ?>
  </div>
</section>
