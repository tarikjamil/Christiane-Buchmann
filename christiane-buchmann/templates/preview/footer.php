<?php
$site = cb_site();
?>
<footer class="pv-footer">
  <div class="pv-footer__inner">
    <div class="pv-footer__top">
      <a class="pv-footer__brand" href="<?php echo esc_url(cb_preview_url_l('')); ?>" aria-label="<?php echo esc_attr('Christiane Buchmann Director of Photography · BVK – ' . cb_t('Home', 'Start')); ?>">
        <span class="pv-footer__wordmark" data-pv-fliptext aria-hidden="true">Christiane<br>Buchmann</span>
        <span class="pv-footer__tag" aria-hidden="true"><?php echo esc_html(cb_t('Director of Photography · BVK', 'Bildgestalterin · BVK')); ?></span>
      </a>
      <?php cb_preview_ticket(cb_preview_url_l('contact'), cb_t('Get in touch', 'Kontakt aufnehmen'), cb_t('Contact', 'Kontakt'), 'light'); ?>
    </div>
  </div>

  <span class="pv-ruled__line pv-footer__rule" aria-hidden="true"></span>

  <div class="pv-footer__inner">
    <div class="pv-footer__grid">
      <div class="pv-footer__col">
        <h2 class="pv-footer__heading"><?php cb_e(cb_t('Menu', 'Menü')); ?></h2>
        <?php cb_preview_hover_link(cb_preview_url_l(''), cb_t('Home', 'Start')); ?>
        <?php cb_preview_hover_link(cb_preview_url_l('portfolio'), cb_t('Work', 'Arbeit')); ?>
        <?php cb_preview_hover_link(cb_preview_url_l('about'), cb_t('About', 'Über mich')); ?>
        <?php cb_preview_hover_link(cb_preview_url_l('contact'), cb_t('Contact', 'Kontakt')); ?>
        <?php $pv_lang = cb_preview_lang(); ?>
        <div class="pv-nav__langs pv-footer__langs" role="group" aria-label="<?php echo esc_attr(cb_t('Language', 'Sprache')); ?>">
          <a class="pv-nav__lang<?php echo $pv_lang === 'en' ? ' is-active' : ''; ?>" href="<?php echo esc_url(cb_preview_lang_url('en')); ?>" hreflang="en" lang="en"<?php echo $pv_lang === 'en' ? ' aria-current="true"' : ''; ?>>EN</a>
          <span class="pv-nav__lang-sep" aria-hidden="true">/</span>
          <a class="pv-nav__lang<?php echo $pv_lang === 'de' ? ' is-active' : ''; ?>" href="<?php echo esc_url(cb_preview_lang_url('de')); ?>" hreflang="de" lang="de"<?php echo $pv_lang === 'de' ? ' aria-current="true"' : ''; ?>>DE</a>
        </div>
      </div>
      <div class="pv-footer__col">
        <h2 class="pv-footer__heading"><?php cb_e(cb_t('Work', 'Arbeit')); ?></h2>
        <?php foreach ($site['categories'] as $key => $cat) : ?>
        <?php cb_preview_hover_link(cb_preview_url_l('portfolio') . '#' . $key, cb_category_label($key)); ?>
        <?php endforeach; ?>
      </div>
      <div class="pv-footer__col">
        <h2 class="pv-footer__heading"><?php cb_e(cb_t('Connect', 'Vernetzt')); ?></h2>
        <?php foreach ($site['social'] as $link) : ?>
        <?php cb_preview_hover_link($link['url'], $link['label']); ?>
        <?php endforeach; ?>
      </div>
      <div class="pv-footer__col">
        <h2 class="pv-footer__heading"><?php cb_e(cb_t('Studio', 'Studio')); ?></h2>
        <?php cb_preview_hover_link('mailto:' . $site['email'], $site['email']); ?>
        <?php cb_preview_hover_link('tel:' . $site['phone'], $site['phone_label']); ?>
        <span><?php cb_e(implode(' / ', $site['locations'])); ?></span>
        <?php cb_preview_hover_link($site['agency']['url'], $site['agency']['name']); ?>
      </div>
    </div>
  </div>

  <span class="pv-ruled__line pv-footer__rule" aria-hidden="true"></span>

  <div class="pv-footer__inner">
    <div class="pv-footer__bottom">
      <p>©<?php echo esc_html(gmdate('Y')); ?> <?php cb_e($site['full_name']); ?> — <?php cb_e(cb_t('All rights reserved', 'Alle Rechte vorbehalten')); ?></p>
      <p class="pv-footer__credit"><?php cb_e(cb_t('Design preview by', 'Designvorschau von')); ?> <a href="https://www.novatail.co" target="_blank" rel="noopener">Novatail</a></p>
    </div>
  </div>
</footer>
