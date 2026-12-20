<?php
/**
 * EN / DE. Language comes from the URL: English at the root, German under /de/
 * with German slugs, so each language is its own indexable page (hreflang pairs).
 */

function cb_langs()
{
    return array('en', 'de');
}

/**
 * Launch switch: serve /de/ on the public site and list both languages in the sitemap.
 * Keep off until the preview templates replace the live ones (old templates are English only).
 */
function cb_i18n_live()
{
    return defined('CB_I18N_LIVE') && CB_I18N_LIVE;
}

/** hreflang alternates for an internal path on the public site. */
function cb_alternates($en_path)
{
    $out = array();
    foreach (cb_langs() as $code) {
        $out[$code] = cb_url_l($en_path, $code);
    }
    $out['x-default'] = $out['en'];
    return $out;
}

/** Page slugs per language. Keys are the internal (English) paths. */
function cb_lang_slugs()
{
    return array(
        'about'        => array('en' => 'about', 'de' => 'ueber-mich'),
        'portfolio'    => array('en' => 'portfolio', 'de' => 'arbeiten'),
        'contact'      => array('en' => 'contact', 'de' => 'kontakt'),
        'all-projects' => array('en' => 'all-projects', 'de' => 'projekte'),
    );
}

function cb_set_lang($lang, $en_path = '')
{
    $GLOBALS['cb_lang'] = in_array($lang, cb_langs(), true) ? $lang : 'en';
    $GLOBALS['cb_lang_en_path'] = trim($en_path, '/');
}

function cb_lang()
{
    return isset($GLOBALS['cb_lang']) ? $GLOBALS['cb_lang'] : 'en';
}

/** Internal path of the page being rendered, e.g. "about" or "all-projects/schatten". */
function cb_lang_en_path()
{
    return isset($GLOBALS['cb_lang_en_path']) ? $GLOBALS['cb_lang_en_path'] : '';
}

function cb_preview_lang()
{
    return cb_lang();
}

/** "about" + de → "de/ueber-mich"; "all-projects/x" + de → "de/projekte/x". */
function cb_localize_path($en_path, $lang)
{
    $en_path = trim($en_path, '/');
    if ($lang === 'en') {
        return $en_path;
    }
    $parts = $en_path === '' ? array() : explode('/', $en_path);
    $slugs = cb_lang_slugs();
    if ($parts && isset($slugs[$parts[0]][$lang])) {
        $parts[0] = $slugs[$parts[0]][$lang];
    }
    array_unshift($parts, $lang);
    return implode('/', $parts);
}

/**
 * Splits a request path into language + internal path.
 * Returns array(lang, en_path). Unknown German slugs pass through unchanged (they 404 later).
 */
function cb_parse_lang_path($path)
{
    $path = trim($path, '/');
    $lang = 'en';
    foreach (cb_langs() as $code) {
        if ($code === 'en') {
            continue;
        }
        if ($path === $code || strpos($path, $code . '/') === 0) {
            $lang = $code;
            $path = (string) substr($path, strlen($code) + 1);
            break;
        }
    }
    if ($lang !== 'en' && $path !== '') {
        $parts = explode('/', $path);
        foreach (cb_lang_slugs() as $en => $by_lang) {
            if (isset($by_lang[$lang]) && $by_lang[$lang] === $parts[0]) {
                $parts[0] = $en;
                break;
            }
        }
        $path = implode('/', $parts);
    }
    return array($lang, $path);
}

function cb_preview_is_de()
{
    return cb_lang() === 'de';
}

/** UI string: English default, optional German. */
function cb_t($en, $de = null)
{
    if (cb_preview_is_de() && $de !== null && $de !== '') {
        return $de;
    }
    return $en;
}

/**
 * Site field with optional `_de` counterpart.
 * Arrays (bio) swap to bio_de when present.
 */
function cb_site_l($key)
{
    $site = cb_site();
    if (cb_preview_is_de()) {
        $de_key = $key . '_de';
        if (isset($site[$de_key]) && $site[$de_key] !== '' && $site[$de_key] !== null) {
            return $site[$de_key];
        }
        if ($key === 'categories' && isset($site['categories'])) {
            return $site['categories'];
        }
    }
    return isset($site[$key]) ? $site[$key] : null;
}

function cb_category_label($key)
{
    $cats = cb_site('categories');
    if (!isset($cats[$key])) {
        return $key;
    }
    $cat = $cats[$key];
    if (cb_preview_is_de() && !empty($cat['label_de'])) {
        return $cat['label_de'];
    }
    return $cat['label'];
}

function cb_category_statement($key)
{
    $cats = cb_site('categories');
    if (!isset($cats[$key])) {
        return '';
    }
    $cat = $cats[$key];
    if (cb_preview_is_de() && !empty($cat['statement_de'])) {
        return $cat['statement_de'];
    }
    return isset($cat['statement']) ? $cat['statement'] : '';
}

/** Project field with optional `_de` override. */
function cb_project_l($project, $field)
{
    if (cb_preview_is_de()) {
        $de = $field . '_de';
        if (isset($project[$de]) && $project[$de] !== '' && $project[$de] !== null) {
            return $project[$de];
        }
    }
    return isset($project[$field]) ? $project[$field] : '';
}

/** Same page in another language (language switch + hreflang). */
function cb_preview_lang_url($lang)
{
    return cb_preview_url(cb_localize_path(cb_lang_en_path(), $lang));
}

/** Preview link to an internal path, in the current language. */
function cb_preview_url_l($path = '')
{
    return cb_preview_url(cb_localize_path($path, cb_lang()));
}

function cb_preview_project_url_l($slug)
{
    return cb_preview_url_l('all-projects/' . $slug);
}

/** hreflang alternates for the current preview page: lang => URL, plus x-default. */
function cb_preview_alternates()
{
    $out = array();
    foreach (cb_langs() as $code) {
        $out[$code] = cb_preview_lang_url($code);
    }
    $out['x-default'] = $out['en'];
    return $out;
}
