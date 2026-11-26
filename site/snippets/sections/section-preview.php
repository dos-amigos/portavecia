<?php
$dishes = $page->featured_dishes()->toStructure();
$wines = $page->featured_wines()->toStructure();
$menuPage = $site->find('menu');
$winesPage = $site->find('wines');
?>
<section class="section-padding bg-primary">
  <div class="container-site">
    <h2 class="font-heading text-4xl md:text-5xl text-dark text-center mb-12">
      <?= t('home.featured') ?>
    </h2>

    <!-- Featured Dishes -->
    <?php if ($dishes->count()): ?>
      <div class="mb-28">
        <h3 class="font-script text-3xl md:text-4xl text-dark/70 text-center mb-8"><?= t('home.featured_dishes') ?></h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <?php foreach ($dishes as $dish): ?>
            <?php $img = $dish->image()->toFile(); ?>
            <div class="text-center">
              <?php if ($img): ?>
                <?php snippet('components/responsive-image', [
                    'image' => $img,
                    'preset' => 'card',
                    'sizes' => '(min-width: 768px) 33vw, 50vw',
                    'alt' => $dish->name()->value(),
                    'class' => 'rounded-lg object-cover w-full aspect-square mb-4',
                ]) ?>
              <?php else: ?>
                <div class="rounded-lg bg-dark/10 w-full aspect-square mb-4 flex items-center justify-center">
                  <span class="text-dark/30 text-sm"><?= Str::esc($dish->name()->value()) ?></span>
                </div>
              <?php endif ?>
              <h4 class="font-heading text-xl text-dark mb-2"><?= $dish->name()->html() ?></h4>
              <p class="text-dark/60 text-sm"><?= $dish->description()->html() ?></p>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    <?php endif ?>

    <!-- Featured Wines -->
    <?php if ($wines->count()): ?>
      <div>
        <h3 class="font-script text-3xl md:text-4xl text-dark/70 text-center mb-8"><?= t('home.featured_wines') ?></h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <?php foreach ($wines as $wine): ?>
            <?php $img = $wine->image()->toFile(); ?>
            <div class="text-center">
              <?php if ($img): ?>
                <?php snippet('components/responsive-image', [
                    'image' => $img,
                    'preset' => 'card',
                    'sizes' => '(min-width: 768px) 33vw, 50vw',
                    'alt' => $wine->name()->value(),
                    'class' => 'rounded-lg object-cover w-full aspect-square mb-4',
                ]) ?>
              <?php else: ?>
                <div class="rounded-lg bg-dark/10 w-full aspect-square mb-4 flex items-center justify-center">
                  <span class="text-dark/30 text-sm"><?= Str::esc($wine->name()->value()) ?></span>
                </div>
              <?php endif ?>
              <h4 class="font-heading text-xl text-dark mb-2"><?= $wine->name()->html() ?></h4>
              <p class="text-dark/60 text-sm"><?= $wine->description()->html() ?></p>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    <?php endif ?>

    <!-- CTA buttons side by side -->
    <div class="flex flex-wrap justify-center gap-4 mt-12">
      <?php if ($menuPage): ?>
        <a href="<?= $menuPage->url() ?>" class="px-6 py-3 border border-dark text-dark text-xs uppercase tracking-widest hover:bg-dark hover:text-primary transition-all" style="letter-spacing:0.12em"><?= t('home.discover_menu') ?></a>
      <?php endif ?>
      <?php if ($winesPage): ?>
        <a href="<?= $winesPage->url() ?>" class="px-6 py-3 border border-dark text-dark text-xs uppercase tracking-widest hover:bg-dark hover:text-primary transition-all" style="letter-spacing:0.12em"><?= t('home.discover_wines') ?></a>
      <?php endif ?>
    </div>
  </div>
</section>
