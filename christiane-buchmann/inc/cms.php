<?php
/**
 * Simple content store for client self-edits.
 * Falls back to inc/projects.php and inc/site.php until something is saved in WP admin.
 */

define('CB_CMS_PROJECTS_OPTION', 'cb_cms_projects');
define('CB_CMS_SITE_OPTION', 'cb_cms_site');

function cb_cms_available()
{
    return function_exists('get_option') && function_exists('update_option');
}

function cb_cms_default_projects()
{
    static $defaults = null;
    if ($defaults === null) {
        $defaults = require __DIR__ . '/projects.php';
    }
    return $defaults;
}

function cb_cms_default_site()
{
    static $defaults = null;
    if ($defaults === null) {
        $defaults = require __DIR__ . '/site.php';
    }
    return $defaults;
}

/** @return array<int, array<string, mixed>> */
function cb_cms_load_projects()
{
    if (cb_cms_available()) {
        $stored = get_option(CB_CMS_PROJECTS_OPTION, null);
        if (is_array($stored)) {
            return array_values($stored);
        }
    }
    return cb_cms_default_projects();
}

/**
 * @param array<int, array<string, mixed>> $projects
 */
function cb_cms_save_projects($projects)
{
    if (!cb_cms_available()) {
        return false;
    }
    return update_option(CB_CMS_PROJECTS_OPTION, array_values($projects), false);
}

function cb_cms_reset_projects()
{
    if (!cb_cms_available()) {
        return false;
    }
    return delete_option(CB_CMS_PROJECTS_OPTION);
}

/**
 * Editable site fields overlay the PHP defaults.
 *
 * @return array<string, mixed>
 */
function cb_cms_load_site()
{
    $site = cb_cms_default_site();
    if (!cb_cms_available()) {
        return $site;
    }
    $stored = get_option(CB_CMS_SITE_OPTION, null);
    if (!is_array($stored)) {
        return $site;
    }
    foreach ($stored as $key => $value) {
        $site[$key] = $value;
    }
    return $site;
}

/**
 * @param array<string, mixed> $partial
 */
function cb_cms_save_site_partial($partial)
{
    if (!cb_cms_available()) {
        return false;
    }
    $current = get_option(CB_CMS_SITE_OPTION, array());
    if (!is_array($current)) {
        $current = array();
    }
    foreach ($partial as $key => $value) {
        $current[$key] = $value;
    }
    return update_option(CB_CMS_SITE_OPTION, $current, false);
}

function cb_cms_reset_site()
{
    if (!cb_cms_available()) {
        return false;
    }
    return delete_option(CB_CMS_SITE_OPTION);
}

function cb_cms_categories()
{
    return array(
        'fiction'     => 'Fiction',
        'series'      => 'Series',
        'documentary' => 'Documentary',
        'music-video' => 'Music Videos',
        'commercial'  => 'Commercial',
    );
}

function cb_cms_slugify($text)
{
    $text = strtolower(trim((string) $text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string) $text, '-');
    return $text !== '' ? $text : 'project';
}

/**
 * @param array<string, mixed> $input
 * @return array<string, mixed>
 */
function cb_cms_sanitize_project($input, $existing = array())
{
    $project = is_array($existing) ? $existing : array();

    $slug = cb_cms_slugify(isset($input['slug']) ? $input['slug'] : (isset($input['title']) ? $input['title'] : 'project'));
    $project['slug'] = $slug;

    $text_fields = array(
        'name', 'title', 'subtitle', 'tagline', 'description', 'details',
        'image', 'image_credit', 'crew_united',
        'title_de', 'subtitle_de', 'tagline_de', 'description_de', 'details_de',
    );
    foreach ($text_fields as $field) {
        if (array_key_exists($field, $input)) {
            $project[$field] = sanitize_textarea_field(wp_unslash($input[$field]));
            // keep empty optional DE fields unset when blank
            if (substr($field, -3) === '_de' && $project[$field] === '') {
                unset($project[$field]);
            }
        }
    }

    // Single-line fields should not keep newlines
    foreach (array('name', 'title', 'subtitle', 'tagline', 'image', 'image_credit', 'crew_united', 'title_de', 'subtitle_de', 'tagline_de') as $field) {
        if (isset($project[$field])) {
            $project[$field] = sanitize_text_field($project[$field]);
        }
    }

    $cats = cb_cms_categories();
    $category = isset($input['category']) ? sanitize_key($input['category']) : (isset($project['category']) ? $project['category'] : 'fiction');
    $project['category'] = isset($cats[$category]) ? $category : 'fiction';

    $project['draft'] = !empty($input['draft']);

    $credits_raw = isset($input['credits']) ? (string) wp_unslash($input['credits']) : '';
    $credits = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $credits_raw))));
    $project['credits'] = array_map('sanitize_text_field', $credits);

    if (isset($input['credits_de'])) {
        $credits_de_raw = (string) wp_unslash($input['credits_de']);
        $credits_de = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $credits_de_raw))));
        if ($credits_de) {
            $project['credits_de'] = array_map('sanitize_text_field', $credits_de);
        } else {
            unset($project['credits_de']);
        }
    }

    $video_provider = isset($input['video_provider']) ? sanitize_key($input['video_provider']) : '';
    $video_id = isset($input['video_id']) ? sanitize_text_field(wp_unslash($input['video_id'])) : '';
    if ($video_id !== '' && in_array($video_provider, array('vimeo', 'youtube'), true)) {
        $project['videos'] = array(
            array(
                'provider' => $video_provider,
                'id' => $video_id,
            ),
        );
    } elseif (array_key_exists('video_id', $input) && $video_id === '') {
        $project['videos'] = array();
    }

    $trailer_label = isset($input['trailer_label']) ? sanitize_text_field(wp_unslash($input['trailer_label'])) : '';
    $trailer_url = isset($input['trailer_url']) ? esc_url_raw(wp_unslash($input['trailer_url'])) : '';
    if ($trailer_label !== '' || $trailer_url !== '') {
        $project['trailer_link'] = array(
            'label' => $trailer_label,
            'url' => $trailer_url,
        );
    } elseif (array_key_exists('trailer_label', $input)) {
        unset($project['trailer_link']);
    }

    $gallery_raw = isset($input['gallery']) ? (string) wp_unslash($input['gallery']) : null;
    if ($gallery_raw !== null) {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $gallery_raw))));
        $gallery = array();
        foreach ($lines as $line) {
            $gallery[] = array(
                'src' => esc_url_raw($line),
                'caption' => '',
            );
        }
        $project['gallery'] = $gallery;
    }

    if (!isset($project['notes']) || !is_array($project['notes'])) {
        $project['notes'] = array();
    }

    return $project;
}

/**
 * @param array<string, mixed> $input
 * @return array<string, mixed>
 */
function cb_cms_sanitize_site_content($input)
{
    $out = array();

    foreach (array('job_title', 'description', 'quote', 'email', 'phone', 'phone_label', 'job_title_de', 'description_de', 'quote_de') as $field) {
        if (array_key_exists($field, $input)) {
            $value = sanitize_textarea_field(wp_unslash($input[$field]));
            if (in_array($field, array('job_title', 'email', 'phone', 'phone_label', 'job_title_de'), true)) {
                $value = sanitize_text_field($value);
            }
            if (substr($field, -3) === '_de' && $value === '') {
                continue;
            }
            $out[$field] = $value;
        }
    }

    if (isset($input['bio'])) {
        $paras = array_values(array_filter(array_map('trim', preg_split('/\r\n\s*\r\n/', (string) wp_unslash($input['bio'])))));
        $out['bio'] = array_map('sanitize_textarea_field', $paras);
    }

    if (isset($input['bio_de'])) {
        $paras = array_values(array_filter(array_map('trim', preg_split('/\r\n\s*\r\n/', (string) wp_unslash($input['bio_de'])))));
        $out['bio_de'] = array_map('sanitize_textarea_field', $paras);
    }

    if (isset($input['locations'])) {
        $locs = array_values(array_filter(array_map('trim', explode(',', (string) wp_unslash($input['locations'])))));
        $out['locations'] = array_map('sanitize_text_field', $locs);
    }

    if (isset($input['awards_raw'])) {
        $blocks = preg_split('/\r\n\s*\r\n/', (string) wp_unslash($input['awards_raw']));
        $awards = array();
        foreach ($blocks as $block) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $block))));
            if (!$lines) {
                continue;
            }
            $awards[] = array(
                'label' => sanitize_text_field(isset($lines[0]) ? $lines[0] : ''),
                'title' => sanitize_text_field(isset($lines[1]) ? $lines[1] : ''),
                'detail' => sanitize_text_field(isset($lines[2]) ? $lines[2] : ''),
            );
        }
        $out['awards'] = $awards;
    }

    if (isset($input['agency_name']) || isset($input['agency_agent']) || isset($input['agency_email']) || isset($input['agency_phone']) || isset($input['agency_phone_label']) || isset($input['agency_url'])) {
        $agency = isset(cb_cms_default_site()['agency']) ? cb_cms_default_site()['agency'] : array();
        $stored_site = get_option(CB_CMS_SITE_OPTION, array());
        if (is_array($stored_site) && isset($stored_site['agency']) && is_array($stored_site['agency'])) {
            $agency = array_merge($agency, $stored_site['agency']);
        }
        foreach (array(
            'agency_name' => 'name',
            'agency_agent' => 'agent',
            'agency_email' => 'email',
            'agency_phone' => 'phone',
            'agency_phone_label' => 'phone_label',
            'agency_url' => 'url',
        ) as $in_key => $out_key) {
            if (array_key_exists($in_key, $input)) {
                $val = sanitize_text_field(wp_unslash($input[$in_key]));
                if ($out_key === 'url') {
                    $val = esc_url_raw(wp_unslash($input[$in_key]));
                }
                $agency[$out_key] = $val;
            }
        }
        $out['agency'] = $agency;
    }

    return $out;
}

function cb_cms_awards_to_raw($awards)
{
    if (!is_array($awards)) {
        return '';
    }
    $blocks = array();
    foreach ($awards as $award) {
        $blocks[] = implode("\n", array(
            isset($award['label']) ? $award['label'] : '',
            isset($award['title']) ? $award['title'] : '',
            isset($award['detail']) ? $award['detail'] : '',
        ));
    }
    return implode("\n\n", $blocks);
}

function cb_cms_find_project_index($projects, $slug)
{
    foreach ($projects as $i => $project) {
        if (isset($project['slug']) && $project['slug'] === $slug) {
            return (int) $i;
        }
    }
    return -1;
}
