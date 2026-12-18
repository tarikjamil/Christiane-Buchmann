<?php
$site = cb_site();
$projects = cb_projects(true);
$pv_nav_dark = true;
include cb_theme_dir() . '/templates/preview/nav.php';
?>
<main id="pv-main" class="pv-work">
  <section class="pv-whero" data-pv-parallax data-pv-parallax-travel="14">
    <div class="pv-whero__media" data-pv-parallax-layer aria-hidden="true">
      <img<?php echo cb_img_attrs('images/Feature-bearbeitet.jpg', '100vw'); ?> alt="" class="pv-whero__img" fetchpriority="high" decoding="async">
      <div class="pv-whero__shade"></div>
    </div>
    <div class="pv-whero__content">
      <h1 class="pv-whero__title"><?php cb_e(cb_t('Work', 'Arbeit')); ?></h1>
      <p class="pv-whero__copy"><?php cb_e(cb_t(
          'Selected cinematography across fiction, series, documentary, and music videos. Frames built for story, atmosphere, and character.',
          'Ausgewählte Bildgestaltung in Fiktion, Serien, Dokumentarfilm und Musikvideos. Bilder für Geschichte, Atmosphäre und Figur.'
      )); ?></p>
    </div>
  </section>

  <section class="pv-wintro">
    <span class="pv-ruled__line" aria-hidden="true"></span>
    <div class="pv-wintro__inner">
      <h2 class="pv-wintro__title"><?php
        echo cb_preview_is_de()
          ? 'Im Dienst der Geschichte,<br><em>mit Absicht gerahmt</em>'
          : 'In service of the story,<br><em>framed with intent</em>';
      ?></h2>
    </div>
    <span class="pv-ruled__line" aria-hidden="true"></span>
  </section>

  <section class="pv-wtools" aria-label="<?php echo esc_attr(cb_t('Filter work', 'Arbeit filtern')); ?>">
    <div class="pv-filters" role="tablist" data-pv-filters>
      <?php
      $pv_filters = array_merge(array(array('all', cb_t('All', 'Alle'))), array_map(function ($key) {
          return array($key, cb_category_label($key));
      }, array_keys($site['categories'])));
      $pv_filter_n = count($pv_filters);
      foreach ($pv_filters as $i => $f) {
          if ($pv_filter_n === 1) {
              $pos = 'solo';
          } elseif ($i === 0) {
              $pos = 'start';
          } elseif ($i === $pv_filter_n - 1) {
              $pos = 'end';
          } else {
              $pos = 'middle';
          }
          cb_preview_filter($f[0], $f[1], $i === 0, $pos);
      }
      ?>
    </div>
    <?php cb_preview_search(cb_t('Search titles…', 'Titel suchen…')); ?>
  </section>

  <section class="pv-wgrid" data-pv-grid>
    <?php foreach ($projects as $i => $project) :
      $img_path = !empty($project['image']) ? $project['image'] : 'images/corious_retouched.jpg';
      $cat = cb_category_label($project['category']);
      $year = cb_project_year($project);
      $search = strtolower(cb_project_name($project) . ' ' . $project['title'] . ' ' . $project['subtitle'] . ' ' . $cat . ' ' . $year);
      $is_draft = !empty($project['draft']);
    ?>
    <a class="pv-showcase__card pv-wcard<?php echo $is_draft ? ' is-draft' : ''; ?>" href="<?php echo esc_url(cb_preview_project_url_l($project['slug'])); ?>" data-category="<?php echo esc_attr($project['category']); ?>" data-search="<?php echo esc_attr($search); ?>">
      <div class="pv-showcase__visual">
        <img<?php echo cb_img_attrs($img_path, '(max-width: 899px) 100vw, 33vw'); ?> alt="<?php echo esc_attr(cb_project_alt($project)); ?>" loading="lazy" decoding="async">
        <?php if ($is_draft) : ?>
        <span class="pv-wcard__draft"><?php cb_e(cb_t('Draft', 'Entwurf')); ?></span>
        <?php endif; ?>
      </div>
      <div class="pv-showcase__content">
        <div class="pv-showcase__top">
          <?php if ($year) : ?><span class="pv-showcase__num">[<?php echo esc_html($year); ?>]</span><?php endif; ?>
          <span class="pv-showcase__cat"><?php cb_e($cat); ?></span>
        </div>
        <h3 class="pv-showcase__name"><?php cb_e(cb_project_name($project)); ?></h3>
      </div>
    </a>
    <?php endforeach; ?>
    <p class="pv-wempty" data-pv-empty hidden><?php cb_e(cb_t('No projects match that filter.', 'Keine Projekte entsprechen diesem Filter.')); ?></p>
  </section>
</main>
<?php include cb_theme_dir() . '/templates/preview/footer.php'; ?>
