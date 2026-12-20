<?php
$site = cb_site();
$pv_lang = cb_preview_lang();
$pv_locale = $pv_lang === 'de' ? 'de_DE' : 'en_US';
?><!DOCTYPE html>
<html lang="<?php echo esc_attr($pv_lang); ?>">
<head>
  <meta charset="utf-8">
  <title><?php cb_e($page['title']); ?></title>
  <meta name="description" content="<?php echo esc_attr($page['description']); ?>">
  <meta name="robots" content="noindex, nofollow">
<?php if ($page['status'] === 200) : ?>
  <link rel="canonical" href="<?php echo esc_url($page['canonical']); ?>">
<?php if (!empty($page['alternates'])) : foreach ($page['alternates'] as $hl => $href) : ?>
  <link rel="alternate" hreflang="<?php echo esc_attr($hl); ?>" href="<?php echo esc_url($href); ?>">
<?php endforeach; endif; ?>
<?php endif; ?>
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta name="theme-color" content="#0a0a0a">
  <meta property="og:site_name" content="<?php echo esc_attr($site['full_name']); ?>">
  <meta property="og:locale" content="<?php echo esc_attr($pv_locale); ?>">
  <meta property="og:locale:alternate" content="<?php echo esc_attr($pv_lang === 'de' ? 'en_US' : 'de_DE'); ?>">
  <meta property="og:type" content="<?php echo esc_attr($page['og_type']); ?>">
  <meta property="og:title" content="<?php echo esc_attr($page['title']); ?>">
  <meta property="og:description" content="<?php echo esc_attr($page['description']); ?>">
  <meta property="og:url" content="<?php echo esc_url($page['canonical']); ?>">
  <meta property="og:image" content="<?php echo esc_url($page['image']); ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo esc_attr($page['title']); ?>">
  <meta name="twitter:description" content="<?php echo esc_attr($page['description']); ?>">
  <meta name="twitter:image" content="<?php echo esc_url($page['image']); ?>">
  <link rel="icon" href="<?php echo esc_url(cb_asset('images/favicon.jpg', false)); ?>">
  <link rel="stylesheet" href="<?php echo esc_url(cb_asset('css/preview.css')); ?>">
<?php
$pv_trailer = cb_project_l(isset($page['project']) ? $page['project'] : array(), 'trailer_link');
if (!is_array($pv_trailer)) {
    $pv_trailer = array();
}
$pv_has_trailer = $page['template'] === 'project'
    && (!empty($page['project']['videos']) || !empty($pv_trailer));
if ($pv_has_trailer) :
?>
  <link rel="stylesheet" href="<?php echo esc_url(cb_asset('css/theme.css')); ?>">
<?php endif; ?>
<?php if (!empty($page['schema'])) : ?>
  <script type="application/ld+json"><?php echo wp_json_encode($page['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php endif; ?>
</head>
<body class="pv pv-page-<?php echo esc_attr($page['template']); ?>" data-pv-lang="<?php echo esc_attr($pv_lang); ?>">
  <a class="pv-skip" href="#pv-main"><?php cb_e(cb_t('Skip to content', 'Zum Inhalt springen')); ?></a>
<?php include cb_theme_dir() . '/templates/preview/pages/' . $page['template'] . '.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
  <script src="<?php echo esc_url(cb_asset('js/preview.js')); ?>" defer></script>
<?php if ($pv_has_trailer && !empty($page['project']['videos'])) : ?>
  <script src="<?php echo esc_url(cb_asset('js/trailer-player.js')); ?>" defer></script>
<?php endif; ?>
</body>
</html>
