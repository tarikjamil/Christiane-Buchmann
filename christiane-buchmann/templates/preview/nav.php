<?php
$site = cb_site();
$here = isset($page['template']) ? $page['template'] : '';
$lang = cb_preview_lang();
$links = array(
    array(cb_t('Home', 'Start'), cb_preview_url_l(''), 'home'),
    array(cb_t('Work', 'Arbeit'), cb_preview_url_l('portfolio'), 'portfolio'),
    array(cb_t('About', 'Über mich'), cb_preview_url_l('about'), 'about'),
    array(cb_t('Contact', 'Kontakt'), cb_preview_url_l('contact'), 'contact'),
);
$dark = !empty($pv_nav_dark);
?>
<header class="pv-nav<?php echo $dark ? ' is-dark' : ''; ?>">
  <div class="pv-nav__bar">
    <a class="pv-nav__brand" href="<?php echo esc_url(cb_preview_url_l('')); ?>" aria-label="<?php echo esc_attr('Christiane Buchmann DoP · BVK – ' . cb_t('Home', 'Start')); ?>">
      <span class="pv-nav__name" data-pv-fliptext aria-hidden="true">Christiane Buchmann</span>
      <span class="pv-nav__role" aria-hidden="true">DoP · BVK</span>
    </a>
    <nav class="pv-nav__links" aria-label="<?php echo esc_attr(cb_t('Preview', 'Vorschau')); ?>">
      <?php foreach ($links as $l) : ?>
      <?php cb_preview_hover_link($l[1], $l[0], 'pv-nav__link', $here === $l[2]); ?>
      <?php endforeach; ?>
      <span class="pv-nav__langs" role="group" aria-label="<?php echo esc_attr(cb_t('Language', 'Sprache')); ?>">
        <a class="pv-nav__lang<?php echo $lang === 'en' ? ' is-active' : ''; ?>" href="<?php echo esc_url(cb_preview_lang_url('en')); ?>" hreflang="en" lang="en"<?php echo $lang === 'en' ? ' aria-current="true"' : ''; ?>>EN</a>
        <span class="pv-nav__lang-sep" aria-hidden="true">/</span>
        <a class="pv-nav__lang<?php echo $lang === 'de' ? ' is-active' : ''; ?>" href="<?php echo esc_url(cb_preview_lang_url('de')); ?>" hreflang="de" lang="de"<?php echo $lang === 'de' ? ' aria-current="true"' : ''; ?>>DE</a>
      </span>
    </nav>
    <button type="button" class="pv-nav__menu" aria-expanded="false" aria-controls="pv-drawer" data-pv-menu>
      <span class="pv-nav__menu-label" data-label-open="<?php echo esc_attr(cb_t('Menu', 'Menü')); ?>" data-label-close="<?php echo esc_attr(cb_t('Close', 'Schließen')); ?>"><?php cb_e(cb_t('Menu', 'Menü')); ?></span>
      <span class="pv-nav__menu-plus" aria-hidden="true"></span>
    </button>
  </div>
</header>
<div id="pv-drawer" class="pv-drawer" hidden data-pv-drawer>
  <div class="pv-drawer__scrim" data-pv-drawer-close tabindex="-1" aria-hidden="true"></div>
  <nav class="pv-drawer__panel" aria-label="<?php echo esc_attr(cb_t('Mobile', 'Mobil')); ?>" data-lenis-prevent>
    <ul class="pv-drawer__list">
      <?php foreach ($links as $i => $l) : ?>
      <li class="pv-drawer__item" style="--pv-i: <?php echo (int) ($i + 1); ?>">
        <a class="pv-drawer__link<?php echo $here === $l[2] ? ' is-active' : ''; ?>" href="<?php echo esc_url($l[1]); ?>"<?php echo $here === $l[2] ? ' aria-current="page"' : ''; ?> data-pv-drawer-close><?php cb_e($l[0]); ?></a>
      </li>
      <?php endforeach; ?>
      <li class="pv-drawer__item pv-drawer__item--lang" style="--pv-i: <?php echo (int) (count($links) + 1); ?>">
        <div class="pv-drawer__langs" role="group" aria-label="<?php echo esc_attr(cb_t('Language', 'Sprache')); ?>">
          <a class="pv-nav__lang<?php echo $lang === 'en' ? ' is-active' : ''; ?>" href="<?php echo esc_url(cb_preview_lang_url('en')); ?>" hreflang="en" lang="en">EN</a>
          <span class="pv-nav__lang-sep" aria-hidden="true">/</span>
          <a class="pv-nav__lang<?php echo $lang === 'de' ? ' is-active' : ''; ?>" href="<?php echo esc_url(cb_preview_lang_url('de')); ?>" hreflang="de" lang="de">DE</a>
        </div>
      </li>
    </ul>
  </nav>
</div>
