<?php
$site = cb_site();
$pv_nav_dark = true;
$panels = array(
    array(
        'id' => 'enter',
        'kind' => 'intro',
        'kicker' => cb_t('Director of Photography · BVK', 'Bildgestalterin · BVK'),
        'title' => 'Christiane\nBuchmann',
        'copy' => cb_site_l('home_tagline'),
        'cta' => array(cb_t('Enter', 'Eintreten'), cb_preview_url_l('portfolio'), cb_t('Explore', 'Entdecken')),
        'cta_secondary' => array(cb_t('Featured Work', 'Ausgewählte Arbeiten'), '#featured-work', cb_t('View', 'Ansehen')),
        'image' => null,
        'video' => $site['hero_video'],
    ),
    array(
        'id' => 'about',
        'kind' => 'story',
        'kicker' => cb_t('About', 'Über mich'),
        'title' => cb_t("Stories\nthat change\nthe *frame*", "Geschichten,\ndie den *Blick*\nverändern"),
        'copy' => cb_site_l('about_teaser'),
        'cta' => array(cb_t('About', 'Über mich'), cb_preview_url_l('about')),
        'image' => 'images/about-me_retouched.jpg',
    ),
    array(
        'id' => 'fiction',
        'kind' => 'work',
        'kicker' => cb_category_label('fiction'),
        'title' => cb_t("Features\n& films", "Kinofilme\n& Features"),
        'copy' => cb_category_statement('fiction'),
        'cta' => array(cb_t('View fiction', 'Fiktion ansehen'), cb_preview_url_l('portfolio') . '#fiction'),
        'image' => 'images/Feature-bearbeitet.jpg',
    ),
    array(
        'id' => 'series',
        'kind' => 'work',
        'kicker' => cb_category_label('series'),
        'title' => cb_t("Series\n& episodes", "Serien\n& Episoden"),
        'copy' => cb_category_statement('series'),
        'cta' => array(cb_t('View series', 'Serien ansehen'), cb_preview_url_l('portfolio') . '#series'),
        'image' => 'images/whatido.jpg',
    ),
    array(
        'id' => 'documentary',
        'kind' => 'work',
        'kicker' => cb_category_label('documentary'),
        'title' => cb_t("Presence\n& truth", "Präsenz\n& Wahrheit"),
        'copy' => cb_category_statement('documentary'),
        'cta' => array(cb_t('View documentary', 'Dokumentarfilme'), cb_preview_url_l('portfolio') . '#documentary'),
        'image' => 'images/Documentaries-bearbeitet.jpg',
    ),
    array(
        'id' => 'music',
        'kind' => 'work',
        'kicker' => cb_category_label('music-video'),
        'title' => cb_t("Rhythm\n& image", "Rhythmus\n& Bild"),
        'copy' => cb_category_statement('music-video'),
        'cta' => array(cb_t('View music', 'Musikvideos'), cb_preview_url_l('portfolio') . '#music-video'),
        'image' => 'images/aboutpage.jpg',
    ),
);
$showcase_slugs = !empty($site['featured_slugs']) ? $site['featured_slugs'] : array();
$by_slug = array();
foreach (cb_projects(true) as $p) {
    $by_slug[$p['slug']] = $p;
}
$featured = array();
foreach ($showcase_slugs as $slug) {
    if (!empty($by_slug[$slug])) {
        $featured[] = $by_slug[$slug];
    }
}
include cb_theme_dir() . '/templates/preview/nav.php';
?>
<main id="pv-main" class="pv-home">
  <div class="pv-scroll" data-pv-scroll>
    <?php foreach ($panels as $i => $panel) : ?>
    <section class="pv-panel pv-panel--<?php echo esc_attr($panel['kind']); ?><?php echo $i === 0 ? ' is-inview' : ''; ?>" id="<?php echo esc_attr($panel['id']); ?>" data-pv-panel data-pv-parallax data-pv-parallax-travel="12">
      <?php if (!empty($panel['video'])) : ?>
      <div class="pv-panel__media" data-pv-parallax-layer aria-hidden="true">
        <video class="pv-panel__video" autoplay muted loop playsinline poster="">
          <?php foreach ($panel['video'] as $src) : ?>
          <source src="<?php echo esc_url($src); ?>" type="video/<?php echo substr($src, -4) === 'webm' ? 'webm' : 'mp4'; ?>">
          <?php endforeach; ?>
        </video>
        <div class="pv-panel__shade"></div>
      </div>
      <?php elseif (!empty($panel['image'])) : ?>
      <div class="pv-panel__media" data-pv-parallax-layer aria-hidden="true">
        <img class="pv-panel__img"<?php echo cb_img_attrs($panel['image'], '100vw'); ?> alt="" loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>"<?php echo $i === 0 ? ' fetchpriority="high"' : ''; ?> decoding="async">
        <div class="pv-panel__shade"></div>
      </div>
      <?php endif; ?>
      <div class="pv-panel__content">
        <p class="pv-kicker"><?php cb_e($panel['kicker']); ?></p>
        <h1 class="pv-panel__title"><?php
          $pv_lines = preg_split("/\n/", str_replace('\n', "\n", $panel['title']));
          foreach ($pv_lines as $pv_line) {
            $pv_line = esc_html($pv_line);
            $pv_line = preg_replace('/\*(.+?)\*/u', '<span class="pv-panel__em">$1</span>', $pv_line);
            echo '<span class="pv-panel__line">' . $pv_line . '</span>';
          }
        ?></h1>
        <?php if (!empty($panel['copy'])) : ?>
        <p class="pv-panel__copy"><?php cb_e($panel['copy']); ?></p>
        <?php endif; ?>
        <div class="pv-panel__actions">
          <?php cb_preview_ticket($panel['cta'][1], $panel['cta'][0], isset($panel['cta'][2]) ? $panel['cta'][2] : cb_t('Explore', 'Entdecken')); ?>
          <?php if (!empty($panel['cta_secondary'])) : ?>
          <?php cb_preview_ticket($panel['cta_secondary'][1], $panel['cta_secondary'][0], isset($panel['cta_secondary'][2]) ? $panel['cta_secondary'][2] : cb_t('View', 'Ansehen'), 'ink'); ?>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php endforeach; ?>

    <section class="pv-panel pv-panel--showcase" id="featured-work" data-pv-panel>
      <div class="pv-showcase" data-pv-showcase>
        <div class="pv-showcase__head">
          <h2 class="pv-showcase__title"><?php cb_e(cb_t('Featured Work', 'Ausgewählte Arbeiten')); ?></h2>
          <div class="pv-showcase__nav" role="group" aria-label="<?php echo esc_attr(cb_t('Featured work slides', 'Ausgewählte Arbeiten')); ?>">
            <button type="button" class="pv-chip pv-chip--start pv-showcase__btn" data-pv-showcase-prev aria-label="<?php echo esc_attr(cb_t('Previous', 'Zurück')); ?>">
              <?php cb_preview_chip_shell('start'); ?>
              <span class="pv-chip__text" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="14" height="14"><path fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" d="M12 8 H3.75 M7.75 4 L3.25 8 L7.75 12"/></svg>
              </span>
            </button>
            <button type="button" class="pv-chip pv-chip--end pv-showcase__btn" data-pv-showcase-next aria-label="<?php echo esc_attr(cb_t('Next', 'Weiter')); ?>">
              <?php cb_preview_chip_shell('end'); ?>
              <span class="pv-chip__text" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="14" height="14"><path fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" d="M3 8 H12.25 M8.25 4 L12.75 8 L8.25 12"/></svg>
              </span>
            </button>
          </div>
        </div>
        <div class="pv-showcase__rail" data-pv-showcase-rail tabindex="0">
          <?php foreach ($featured as $i => $project) :
            $img_path = !empty($project['image']) ? $project['image'] : 'images/corious_retouched.jpg';
            $cat = cb_category_label($project['category']);
            $year = cb_project_year($project);
          ?>
          <a class="pv-showcase__card" href="<?php echo esc_url(cb_preview_project_url_l($project['slug'])); ?>">
            <div class="pv-showcase__visual">
              <img<?php echo cb_img_attrs($img_path, '(max-width: 899px) 85vw, 28vw'); ?> alt="<?php echo esc_attr(cb_project_alt($project)); ?>" loading="lazy" decoding="async">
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
        </div>
        <div class="pv-showcase__foot">
          <?php cb_preview_ticket(cb_preview_url_l('portfolio'), cb_t('All work', 'Alle Arbeiten'), cb_t('Explore', 'Entdecken'), 'ink'); ?>
        </div>
      </div>
    </section>
  </div>
</main>
<?php include cb_theme_dir() . '/templates/preview/footer.php'; ?>
