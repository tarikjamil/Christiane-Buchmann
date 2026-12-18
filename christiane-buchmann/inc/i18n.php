<?php
/**
 * Preview language (EN / DE). Cookie + ?lang= switcher.
 */

function cb_preview_lang()
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }

    $allowed = array('en', 'de');
    if (!empty($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        $lang = $_GET['lang'];
        if (!headers_sent() && function_exists('setcookie')) {
            setcookie('cb_preview_lang', $lang, time() + 31536000, '/');
        }
        return $lang;
    }

    if (!empty($_COOKIE['cb_preview_lang']) && in_array($_COOKIE['cb_preview_lang'], $allowed, true)) {
        $lang = $_COOKIE['cb_preview_lang'];
        return $lang;
    }

    $lang = 'en';
    return $lang;
}

function cb_preview_is_de()
{
    return cb_preview_lang() === 'de';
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

/** Current preview path with lang query for switcher / nav links. */
function cb_preview_lang_url($lang)
{
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/preview/';
    $parts = parse_url($uri);
    $path = isset($parts['path']) ? $parts['path'] : '/preview/';
    $query = array();
    if (!empty($parts['query'])) {
        parse_str($parts['query'], $query);
    }
    $query['lang'] = $lang;
    return $path . '?' . http_build_query($query);
}

function cb_preview_url_l($path = '')
{
    $url = cb_preview_url($path);
    if (cb_preview_lang() === 'en') {
        return $url;
    }
    $join = (strpos($url, '?') === false) ? '?' : '&';
    return $url . $join . 'lang=' . rawurlencode(cb_preview_lang());
}

function cb_preview_project_url_l($slug)
{
    return cb_preview_url_l('all-projects/' . $slug);
}
