<?php snippet('layout/header') ?>
<main>
  <?php snippet('sections/page-hero', ['page' => $page]) ?>

  <section class="section-padding">
    <div class="container-site space-y-16">
    <?php
    $categories = [
      'antipasti' => t('menu.antipasti'),
      'primi' => t('menu.primi'),
      'contorni' => t('menu.contorni'),
      'taglieri' => t('menu.taglieri'),
      'snack' => t('menu.snack'),
      'cicheti' => t('menu.cicheti'),
      'dolci' => t('menu.dolci'),
    ];
    foreach ($categories as $cat => $label):
      $dishes = $page->$cat()->toStructure();
      if ($dishes->count()):
    ?>
      <div>
        <h2 class="font-heading text-3xl text-primary mb-8 reveal" style="opacity:0; transform:translateY(30px)"><?= $label ?></h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 stagger-children">
          <?php foreach ($dishes as $dish): ?>
            <?php snippet('sections/dish-card', ['dish' => $dish]) ?>
          <?php endforeach ?>
        </div>
      </div>
    <?php
      endif;
    endforeach;
    ?>
    </div>
  </section>
</main>
<?php snippet('layout/footer') ?>
