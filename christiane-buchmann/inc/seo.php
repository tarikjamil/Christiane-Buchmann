<?php
/**
 * Titles, meta descriptions, structured data (schema.org), robots.txt, sitemap.xml and llms.txt.
 */

function cb_page_meta($page)
{
    $site = cb_site();
    $meta = array(
        'title'       => cb_t(
            $site['full_name'] . ' – Director of Photography, Hamburg',
            $site['full_name'] . ' – Bildgestalterin / Kamerafrau, Hamburg'
        ),
        'description' => cb_t($site['description'], isset($site['description_de']) ? $site['description_de'] : null),
        'canonical'   => cb_url_l(''),
        'image'       => cb_asset('images/about-me_retouched.jpg', false),
        'robots'      => 'index, follow, max-image-preview:large',
        'og_type'     => 'website',
    );

    switch ($page['template']) {
        case 'about':
            $meta['title'] = cb_t('About Christiane Buchmann – Director of Photography', 'Über Christiane Buchmann – Bildgestalterin (DoP)');
            $meta['description'] = cb_t(
                'Biography and awards of Christiane Buchmann, BVK: German cinematographer trained at Hamburg Media School, EICTV Cuba and Berlinale Talents.',
                'Biografie und Auszeichnungen von Christiane Buchmann, BVK: Bildgestalterin aus Hamburg, ausgebildet an der Hamburg Media School, der EICTV Kuba und bei den Berlinale Talents.'
            );
            $meta['canonical'] = cb_url_l('about');
            $meta['image'] = cb_asset('images/about.jpg', false);
            $meta['og_type'] = 'profile';
            break;
        case 'portfolio':
            $meta['title'] = cb_t('Filmography & Work – Christiane Buchmann, DoP', 'Filmografie & Arbeiten – Christiane Buchmann, Bildgestalterin');
            $meta['description'] = cb_t(
                'Work by cinematographer Christiane Buchmann: TV series and films (Tatort, SOKO Linz, Ein Fall für Zwei), music videos, commercials, documentaries.',
                'Arbeiten der Bildgestalterin Christiane Buchmann: Spielfilme und TV-Serien (Tatort, SOKO Linz, Ein Fall für Zwei), Dokumentarfilme und Musikvideos.'
            );
            $meta['canonical'] = cb_url_l('portfolio');
            $meta['image'] = cb_asset('images/Feature-bearbeitet.jpg', false);
            break;
        case 'contact':
            $meta['title'] = cb_t('Contact & Agency – Christiane Buchmann, DoP', 'Kontakt & Agentur – Christiane Buchmann, Bildgestalterin');
            $meta['description'] = cb_t(
                'Contact Christiane Buchmann, BVK, Director of Photography in Hamburg / Frankfurt. Represented by ' . $site['agency']['name'] . ' (' . $site['agency']['agent'] . ').',
                'Kontakt zu Christiane Buchmann, BVK, Bildgestalterin in Hamburg / Frankfurt. Vertreten durch ' . $site['agency']['name'] . ' (' . $site['agency']['agent'] . ').'
            );
            $meta['canonical'] = cb_url_l('contact');
            break;
        case 'privacy':
            $meta['title'] = 'GDPR Privacy Notice – ' . $site['name'];
            $meta['description'] = 'GDPR privacy notice for christianebuchmann.com: which data is collected when you visit the site, how it is used and what your rights are.';
            $meta['canonical'] = cb_url('gdpr-privacy-notice/');
            break;
        case 'project':
            $p = $page['project'];
            $name = cb_project_name($p);
            $meta['title'] = cb_fit_title($name);
            $intro = $name . cb_t(' – cinematography by Christiane Buchmann, BVK.', ' – Bildgestaltung: Christiane Buchmann, BVK.');
            $desc = cb_preview_is_de() && !empty($p['description_de']) ? $p['description_de'] : ($p['details'] ? $p['details'] : $p['description']);
            $meta['description'] = cb_excerpt($intro . ' ' . $desc, 160);
            $meta['canonical'] = cb_project_url($p['slug']);
            $meta['image'] = $p['image'] ? cb_upload($p['image']) : $meta['image'];
            $meta['og_type'] = 'video.other';
            if (!empty($p['draft'])) {
                $meta['robots'] = 'noindex, nofollow';
            }
            break;
        case '404':
            $meta['title'] = cb_t('Page not found', 'Seite nicht gefunden') . ' – ' . $site['name'];
            $meta['robots'] = 'noindex, follow';
            break;
    }
    $meta['schema'] = cb_schema($page, $meta);
    return $meta;
}

/** Longest suffix that keeps the title within what Google shows (about 60 characters). */
function cb_fit_title($name)
{
    foreach (array(' – Christiane Buchmann, DoP' => 60, ' – Christiane Buchmann' => 65, '' => 0) as $suffix => $max) {
        $title = $name . $suffix;
        if (!$max || (function_exists('mb_strlen') ? mb_strlen($title) : strlen($title)) <= $max) {
            return $title;
        }
    }
    return $name;
}

function cb_project_name($p)
{
    if (!empty($p['name'])) {
        return $p['name'];
    }
    $title = cb_title_case($p['title']);
    if ($p['subtitle'] && !in_array(strtolower($p['subtitle']), array('trailer'), true)) {
        $title .= ' (' . cb_title_case($p['subtitle']) . ')';
    }
    return $title;
}

function cb_title_case($text)
{
    if (!function_exists('mb_strtoupper') || $text !== mb_strtoupper($text) || !preg_match('/[A-Z]{3}/u', $text)) {
        return $text;
    }
    $small = array('der', 'die', 'das', 'den', 'dem', 'des', 'für', 'an', 'in', 'im', 'von', 'mit', 'und', 'et', 'la', 'le', 'de', 'of', 'the', 'and');
    $words = explode(' ', mb_convert_case(mb_strtolower($text), MB_CASE_TITLE));
    foreach ($words as $i => $word) {
        if ($i > 0 && in_array(mb_strtolower($word), $small, true)) {
            $words[$i] = mb_strtolower($word);
        }
    }
    return implode(' ', $words);
}

function cb_person_schema()
{
    $site = cb_site();
    $same_as = array($site['agency']['url']);
    foreach (array_merge($site['networks'], $site['social']) as $link) {
        $same_as[] = $link['url'];
    }
    return array(
        '@type'           => 'Person',
        '@id'             => cb_url('/#person'),
        'name'            => $site['name'],
        'honorificSuffix' => 'BVK',
        'jobTitle'        => $site['job_title'],
        'description'     => $site['description'],
        'url'             => cb_url('/'),
        'image'           => cb_asset('images/bio.jpg', false),
        'email'           => 'mailto:' . $site['email'],
        'telephone'       => $site['phone'],
        'nationality'     => array('@type' => 'Country', 'name' => 'Germany'),
        'homeLocation'    => array('@type' => 'Place', 'name' => 'Hamburg, Germany'),
        'workLocation'    => array(
            array('@type' => 'Place', 'name' => 'Hamburg, Germany'),
            array('@type' => 'Place', 'name' => 'Frankfurt am Main, Germany'),
        ),
        'knowsLanguage'   => $site['languages'],
        'knowsAbout'      => array('Cinematography', 'Feature film', 'TV series', 'Documentary film', 'Music videos', 'Commercials'),
        'hasOccupation'   => array('@type' => 'Occupation', 'name' => 'Cinematographer', 'alternateName' => array('Director of Photography', 'DoP', 'Kamerafrau', 'Bildgestalterin')),
        'alumniOf'        => array(
            array('@type' => 'CollegeOrUniversity', 'name' => 'Hamburg Media School'),
            array('@type' => 'CollegeOrUniversity', 'name' => 'Fachhochschule Dortmund'),
            array('@type' => 'CollegeOrUniversity', 'name' => 'Escuela Internacional de Cine y Televisión (EICTV)'),
        ),
        'memberOf'        => array(
            array('@type' => 'Organization', 'name' => 'BVK – Berufsverband Kinematografie (German Society of Cinematographers)', 'url' => 'https://kinematografie.org/'),
            array('@type' => 'Organization', 'name' => 'Cinematographinnen – Women Cinematographers Network', 'url' => 'https://cinematographinnen.net/'),
        ),
        'contactPoint'    => array(
            array(
                '@type'       => 'ContactPoint',
                'contactType' => 'agency',
                'name'        => $site['agency']['name'] . ' – ' . $site['agency']['agent'],
                'telephone'   => $site['agency']['phone'],
                'email'       => $site['agency']['email'],
                'url'         => $site['agency']['url'],
            ),
            array(
                '@type'       => 'ContactPoint',
                'contactType' => 'direct',
                'telephone'   => $site['phone'],
                'email'       => $site['email'],
            ),
        ),
        'sameAs'          => $same_as,
    );
}

function cb_project_schema($p, $meta)
{
    $series = preg_match('/series/i', $p['details'] . ' ' . $p['subtitle']);
    $types = array(
        'fiction'     => 'Movie',
        'series'      => 'TVSeries',
        'documentary' => $series ? 'TVSeries' : 'Movie',
        'music-video' => 'MusicVideoObject',
        'commercial'  => 'CreativeWork',
        'narrative'   => $series ? 'TVSeries' : 'Movie',
    );
    $genres = array(
        'fiction' => 'Drama',
        'series' => 'TV series',
        'documentary' => 'Documentary',
        'music-video' => 'Music video',
        'commercial' => 'Commercial',
        'narrative' => 'Drama',
    );
    $type = isset($types[$p['category']]) ? $types[$p['category']] : 'CreativeWork';
    $genre = isset($genres[$p['category']]) ? $genres[$p['category']] : 'Drama';
    $work = array(
        '@type'       => $type,
        '@id'         => $meta['canonical'] . '#work',
        'name'        => cb_project_name($p),
        'url'         => $meta['canonical'],
        'genre'       => $genre,
        'description' => cb_project_l($p, 'description') ? cb_project_l($p, 'description') : $p['details'],
        'inLanguage'  => cb_lang(),
        'image'       => $meta['image'],
        'contributor' => array(
            '@type'       => 'Role',
            'roleName'    => cb_credit($p, 'B- Camera') ? 'B-Camera Operator' : 'Director of Photography',
            'contributor' => array('@id' => cb_url('/#person')),
        ),
    );
    $year = cb_project_year($p);
    if ($year) {
        $work['dateCreated'] = $year;
    }
    $director = cb_credit($p, 'Director');
    if ($director) {
        $work['director'] = array();
        foreach (preg_split('/\s*(?:,|&amp;|&| and )\s*/', $director) as $name) {
            if ($name !== '') {
                $work['director'][] = array('@type' => 'Person', 'name' => $name);
            }
        }
    }
    if ($p['crew_united']) {
        $work['sameAs'] = $p['crew_united'];
    }
    if ($p['videos']) {
        $work['trailer'] = array(
            '@type'        => 'VideoObject',
            'name'         => cb_project_name($p) . ' – Trailer',
            'embedUrl'     => cb_video_embed_url($p['videos'][0]),
            'thumbnailUrl' => $meta['image'],
            'description'  => $work['description'],
        );
    }
    return $work;
}

function cb_schema($page, $meta)
{
    $site = cb_site();
    $graph = array(
        array(
            '@type'      => 'WebSite',
            '@id'        => cb_url('/#website'),
            'url'        => cb_url('/'),
            'name'       => $site['full_name'],
            'inLanguage' => cb_i18n_live() || !empty($page['is_preview']) ? cb_langs() : 'en',
            'publisher'  => array('@id' => cb_url('/#person')),
        ),
        cb_person_schema(),
    );
    $webpage = array(
        '@type'      => 'WebPage',
        '@id'        => $meta['canonical'] . '#webpage',
        'url'        => $meta['canonical'],
        'name'       => $meta['title'],
        'description'=> $meta['description'],
        'isPartOf'   => array('@id' => cb_url('/#website')),
        'about'      => array('@id' => cb_url('/#person')),
        'inLanguage' => cb_lang(),
    );
    if ($page['template'] === 'about') {
        $webpage['@type'] = 'ProfilePage';
        $webpage['mainEntity'] = array('@id' => cb_url('/#person'));
    } elseif ($page['template'] === 'contact') {
        $webpage['@type'] = 'ContactPage';
    } elseif ($page['template'] === 'portfolio') {
        $webpage['@type'] = 'CollectionPage';
        $items = array();
        foreach (cb_projects() as $i => $p) {
            $items[] = array('@type' => 'ListItem', 'position' => $i + 1, 'url' => cb_project_url($p['slug']), 'name' => cb_project_name($p));
        }
        $webpage['mainEntity'] = array('@type' => 'ItemList', 'name' => cb_t('Filmography of Christiane Buchmann', 'Filmografie von Christiane Buchmann'), 'itemListElement' => $items);
    } elseif ($page['template'] === 'project') {
        $graph[] = cb_project_schema($page['project'], $meta);
        $webpage['mainEntity'] = array('@id' => $meta['canonical'] . '#work');
        $webpage['breadcrumb'] = array(
            '@type' => 'BreadcrumbList',
            'itemListElement' => array(
                array('@type' => 'ListItem', 'position' => 1, 'name' => cb_t('Home', 'Start'), 'item' => cb_url_l('')),
                array('@type' => 'ListItem', 'position' => 2, 'name' => cb_t('Work', 'Arbeiten'), 'item' => cb_url_l('portfolio')),
                array('@type' => 'ListItem', 'position' => 3, 'name' => cb_project_name($page['project'])),
            ),
        );
    }
    if ($page['template'] !== '404') {
        $graph[] = $webpage;
    }
    return array('@context' => 'https://schema.org', '@graph' => $graph);
}

function cb_render_robots()
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\n";
    echo "Disallow: /wp-admin/\n";
    echo "Allow: /wp-admin/admin-ajax.php\n";
    echo "Disallow: /preview/\n\n";
    echo 'Sitemap: ' . cb_url('sitemap.xml') . "\n";
}

function cb_render_sitemap()
{
    header('Content-Type: application/xml; charset=utf-8');
    $theme_updated = gmdate('Y-m-d', filemtime(cb_theme_dir() . '/inc/projects.php'));
    $langs = cb_i18n_live() ? cb_langs() : array('en');

    $entries = array();
    foreach (array('', 'about', 'portfolio', 'contact') as $path) {
        $entries[] = array($path, '');
    }
    foreach (cb_projects() as $p) {
        $entries[] = array('all-projects/' . $p['slug'], $p['image'] ? cb_upload($p['image']) : '');
    }

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach ($entries as $entry) {
        list($path, $image) = $entry;
        $alternates = count($langs) > 1 ? cb_alternates($path) : array();
        foreach ($langs as $lang) {
            echo '  <url><loc>' . esc_url(cb_url_l($path, $lang)) . '</loc><lastmod>' . $theme_updated . '</lastmod>';
            foreach ($alternates as $hl => $href) {
                echo '<xhtml:link rel="alternate" hreflang="' . esc_attr($hl) . '" href="' . esc_url($href) . '"/>';
            }
            if ($image) {
                echo '<image:image><image:loc>' . esc_url($image) . '</image:loc></image:image>';
            }
            echo "</url>\n";
        }
    }
    echo "</urlset>\n";
}

function cb_render_llms()
{
    header('Content-Type: text/plain; charset=utf-8');
    $site = cb_site();
    $a = $site['agency'];
    echo '# ' . $site['full_name'] . "\n\n";
    echo '> ' . $site['description'] . "\n\n";
    echo "- Role: Director of Photography (cinematographer), member of the BVK (German Society of Cinematographers)\n";
    echo '- Based in: ' . implode(' and ', $site['locations']) . ", Germany\n";
    echo "- Languages: German, English, French, Spanish\n";
    echo '- Agency: ' . $a['name'] . ', agent ' . $a['agent'] . ', ' . $a['phone_label'] . ', ' . $a['email'] . ' (' . $a['url'] . ")\n";
    echo '- Direct contact: ' . $site['email'] . ', ' . $site['phone_label'] . "\n\n";
    echo "## Pages\n\n";
    echo '- [About](' . cb_url('about/') . "): biography, education, awards and festival recognitions\n";
    echo '- [Work](' . cb_url('portfolio/') . "): all projects by category\n";
    echo '- [Contact](' . cb_url('contact/') . "): agency and direct contact\n";
    if (cb_i18n_live()) {
        echo '- [Über mich (Deutsch)](' . cb_url_l('about', 'de') . "): Biografie und Auszeichnungen auf Deutsch\n";
        echo '- [Arbeiten (Deutsch)](' . cb_url_l('portfolio', 'de') . "): Filmografie auf Deutsch\n";
        echo '- [Kontakt (Deutsch)](' . cb_url_l('contact', 'de') . "): Agentur und Direktkontakt\n";
    }
    echo "\n";
    foreach ($site['categories'] as $key => $cat) {
        $list = cb_projects_in($key);
        if (!$list) {
            continue;
        }
        echo '## ' . $cat['label'] . "\n\n";
        foreach ($list as $p) {
            $line = '- [' . cb_project_name($p) . '](' . cb_project_url($p['slug']) . ')';
            if ($p['details']) {
                $line .= ': ' . $p['details'];
            }
            $director = cb_credit($p, 'Director');
            if ($director) {
                $line .= ' | Director: ' . html_entity_decode($director, ENT_QUOTES, 'UTF-8');
            }
            echo $line . "\n";
        }
        echo "\n";
    }
    echo "## Profiles\n\n";
    foreach ($site['networks'] as $n) {
        echo '- [' . $n['label'] . '](' . $n['url'] . ")\n";
    }
}
