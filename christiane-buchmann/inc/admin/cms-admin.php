<?php
/**
 * WordPress admin: simple “Edit site” screens for Christiane.
 */

add_action('admin_menu', 'cb_cms_admin_menu');
add_action('admin_enqueue_scripts', 'cb_cms_admin_assets');
add_action('admin_post_cb_cms_save_project', 'cb_cms_handle_save_project');
add_action('admin_post_cb_cms_delete_project', 'cb_cms_handle_delete_project');
add_action('admin_post_cb_cms_move_project', 'cb_cms_handle_move_project');
add_action('admin_post_cb_cms_save_about', 'cb_cms_handle_save_about');
add_action('admin_post_cb_cms_save_contact', 'cb_cms_handle_save_contact');
add_action('admin_post_cb_cms_reset_projects', 'cb_cms_handle_reset_projects');
add_action('admin_post_cb_cms_reset_site', 'cb_cms_handle_reset_site');

function cb_cms_admin_menu()
{
    add_menu_page(
        'Edit site',
        'Edit site',
        'edit_theme_options',
        'cb-cms',
        'cb_cms_render_projects_page',
        'dashicons-edit-large',
        3
    );

    add_submenu_page('cb-cms', 'Projects', 'Projects', 'edit_theme_options', 'cb-cms', 'cb_cms_render_projects_page');
    add_submenu_page('cb-cms', 'Edit project', 'Add project', 'edit_theme_options', 'cb-cms-project', 'cb_cms_render_project_edit_page');
    add_submenu_page('cb-cms', 'About & awards', 'About & awards', 'edit_theme_options', 'cb-cms-about', 'cb_cms_render_about_page');
    add_submenu_page('cb-cms', 'Contact', 'Contact', 'edit_theme_options', 'cb-cms-contact', 'cb_cms_render_contact_page');
}

function cb_cms_admin_assets($hook)
{
    if (strpos((string) $hook, 'cb-cms') === false) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_style(
        'cb-cms-admin',
        get_template_directory_uri() . '/inc/admin/cms-admin.css',
        array(),
        '1.0.0'
    );
    wp_enqueue_script(
        'cb-cms-admin',
        get_template_directory_uri() . '/inc/admin/cms-admin.js',
        array('jquery'),
        '1.0.0',
        true
    );
}

function cb_cms_require_cap()
{
    if (!current_user_can('edit_theme_options')) {
        wp_die('You do not have permission to edit this site.');
    }
}

function cb_cms_notice_query()
{
    if (empty($_GET['cb_cms_msg'])) {
        return;
    }
    $msg = sanitize_key(wp_unslash($_GET['cb_cms_msg']));
    $map = array(
        'saved' => array('updated', 'Saved.'),
        'deleted' => array('updated', 'Project deleted.'),
        'moved' => array('updated', 'Order updated.'),
        'reset' => array('updated', 'Restored theme defaults.'),
        'error' => array('error', 'Something went wrong. Please try again.'),
    );
    if (!isset($map[$msg])) {
        return;
    }
    echo '<div class="notice notice-' . esc_attr($map[$msg][0]) . ' is-dismissible"><p>' . esc_html($map[$msg][1]) . '</p></div>';
}

function cb_cms_redirect($page, $msg = 'saved', $args = array())
{
    $url = add_query_arg(array_merge(array(
        'page' => $page,
        'cb_cms_msg' => $msg,
    ), $args), admin_url('admin.php'));
    wp_safe_redirect($url);
    exit;
}

function cb_cms_render_projects_page()
{
    cb_cms_require_cap();
    $projects = cb_cms_load_projects();
    $cats = cb_cms_categories();
    $using_cms = cb_cms_available() && is_array(get_option(CB_CMS_PROJECTS_OPTION, null));
    ?>
    <div class="wrap cb-cms">
        <h1>Projects</h1>
        <?php cb_cms_notice_query(); ?>
        <p class="cb-cms__lead">
            Add, hide, or edit projects. Changes go live on the site after you save.
            <?php if (!$using_cms) : ?>
                <br><span class="description">You are still on the theme defaults. Saving any project starts your editable copy.</span>
            <?php endif; ?>
        </p>
        <p>
            <a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=cb-cms-project')); ?>">Add project</a>
        </p>
        <table class="widefat striped cb-cms__table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$projects) : ?>
                <tr><td colspan="5">No projects yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($projects as $i => $project) :
                $slug = isset($project['slug']) ? $project['slug'] : '';
                $title = isset($project['title']) ? $project['title'] : $slug;
                $cat = isset($project['category']) ? $project['category'] : '';
                $draft = !empty($project['draft']);
                ?>
                <tr>
                    <td>
                        <strong><?php echo esc_html($title); ?></strong>
                        <div class="row-actions">
                            <span class="slug"><?php echo esc_html($slug); ?></span>
                        </div>
                    </td>
                    <td><?php echo esc_html(isset($cats[$cat]) ? $cats[$cat] : $cat); ?></td>
                    <td><?php echo $draft ? '<span class="cb-cms__pill cb-cms__pill--draft">Hidden</span>' : '<span class="cb-cms__pill cb-cms__pill--live">Live</span>'; ?></td>
                    <td>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cb-cms__inline">
                            <?php wp_nonce_field('cb_cms_move_project'); ?>
                            <input type="hidden" name="action" value="cb_cms_move_project">
                            <input type="hidden" name="slug" value="<?php echo esc_attr($slug); ?>">
                            <button class="button button-small" name="dir" value="up" <?php disabled($i === 0); ?>>Up</button>
                            <button class="button button-small" name="dir" value="down" <?php disabled($i === count($projects) - 1); ?>>Down</button>
                        </form>
                    </td>
                    <td class="cb-cms__actions">
                        <a class="button button-small" href="<?php echo esc_url(admin_url('admin.php?page=cb-cms-project&slug=' . rawurlencode($slug))); ?>">Edit</a>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cb-cms__inline" onsubmit="return confirm('Delete this project?');">
                            <?php wp_nonce_field('cb_cms_delete_project'); ?>
                            <input type="hidden" name="action" value="cb_cms_delete_project">
                            <input type="hidden" name="slug" value="<?php echo esc_attr($slug); ?>">
                            <button class="button button-small button-link-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cb-cms__reset" onsubmit="return confirm('Restore all projects from the theme files? Your CMS edits will be removed.');">
            <?php wp_nonce_field('cb_cms_reset_projects'); ?>
            <input type="hidden" name="action" value="cb_cms_reset_projects">
            <button class="button">Reset projects to theme defaults</button>
        </form>
    </div>
    <?php
}

function cb_cms_render_project_edit_page()
{
    cb_cms_require_cap();
    $slug = isset($_GET['slug']) ? sanitize_title(wp_unslash($_GET['slug'])) : '';
    $projects = cb_cms_load_projects();
    $project = array(
        'slug' => '',
        'title' => '',
        'name' => '',
        'category' => 'narrative',
        'subtitle' => '',
        'tagline' => '',
        'description' => '',
        'details' => '',
        'credits' => array(),
        'image' => '',
        'image_credit' => '',
        'crew_united' => '',
        'videos' => array(),
        'gallery' => array(),
        'draft' => false,
    );
    $is_new = ($slug === '');
    if (!$is_new) {
        $index = cb_cms_find_project_index($projects, $slug);
        if ($index < 0) {
            echo '<div class="wrap"><h1>Project not found</h1></div>';
            return;
        }
        $project = array_merge($project, $projects[$index]);
    }

    $video = (isset($project['videos'][0]) && is_array($project['videos'][0])) ? $project['videos'][0] : array('provider' => 'vimeo', 'id' => '');
    $trailer = isset($project['trailer_link']) && is_array($project['trailer_link']) ? $project['trailer_link'] : array('label' => '', 'url' => '');
    $gallery_lines = array();
    if (!empty($project['gallery']) && is_array($project['gallery'])) {
        foreach ($project['gallery'] as $item) {
            if (!empty($item['src'])) {
                $gallery_lines[] = $item['src'];
            }
        }
    }
    $cats = cb_cms_categories();
    ?>
    <div class="wrap cb-cms">
        <h1><?php echo $is_new ? 'Add project' : 'Edit project'; ?></h1>
        <?php cb_cms_notice_query(); ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cb-cms__form">
            <?php wp_nonce_field('cb_cms_save_project'); ?>
            <input type="hidden" name="action" value="cb_cms_save_project">
            <input type="hidden" name="original_slug" value="<?php echo esc_attr($slug); ?>">

            <div class="cb-cms__grid">
                <div class="cb-cms__main">
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><label for="cb_title">Title</label></th>
                            <td><input class="large-text" id="cb_title" name="title" value="<?php echo esc_attr(isset($project['title']) ? $project['title'] : ''); ?>" required></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_name">Display name (optional)</label></th>
                            <td>
                                <input class="large-text" id="cb_name" name="name" value="<?php echo esc_attr(isset($project['name']) ? $project['name'] : ''); ?>">
                                <p class="description">Nice casing for search results, e.g. “Erinner mich an morgen”.</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_slug">URL slug</label></th>
                            <td><input class="regular-text" id="cb_slug" name="slug" value="<?php echo esc_attr(isset($project['slug']) ? $project['slug'] : ''); ?>" placeholder="auto-from-title"></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_category">Category</label></th>
                            <td>
                                <select id="cb_category" name="category">
                                    <?php foreach ($cats as $key => $label) : ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected(isset($project['category']) ? $project['category'] : '', $key); ?>><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_subtitle">Subtitle</label></th>
                            <td><input class="large-text" id="cb_subtitle" name="subtitle" value="<?php echo esc_attr(isset($project['subtitle']) ? $project['subtitle'] : ''); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_tagline">Tagline</label></th>
                            <td><input class="large-text" id="cb_tagline" name="tagline" value="<?php echo esc_attr(isset($project['tagline']) ? $project['tagline'] : ''); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_description">Description (English)</label></th>
                            <td><textarea class="large-text" rows="8" id="cb_description" name="description"><?php echo esc_textarea(isset($project['description']) ? $project['description'] : ''); ?></textarea></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_description_de">Description (German)</label></th>
                            <td><textarea class="large-text" rows="8" id="cb_description_de" name="description_de"><?php echo esc_textarea(isset($project['description_de']) ? $project['description_de'] : ''); ?></textarea></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_details">Details line</label></th>
                            <td><textarea class="large-text" rows="2" id="cb_details" name="details"><?php echo esc_textarea(isset($project['details']) ? $project['details'] : ''); ?></textarea></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_credits">Credits</label></th>
                            <td>
                                <textarea class="large-text" rows="10" id="cb_credits" name="credits"><?php echo esc_textarea(isset($project['credits']) && is_array($project['credits']) ? implode("\n", $project['credits']) : ''); ?></textarea>
                                <p class="description">One credit per line.</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cb_gallery">Gallery image URLs</label></th>
                            <td>
                                <textarea class="large-text" rows="5" id="cb_gallery" name="gallery"><?php echo esc_textarea(implode("\n", $gallery_lines)); ?></textarea>
                                <p class="description">One image URL per line (from Media Library).</p>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="cb-cms__side">
                    <div class="cb-cms__card">
                        <h2>Publish</h2>
                        <label><input type="checkbox" name="draft" value="1" <?php checked(!empty($project['draft'])); ?>> Hide from Work page (draft)</label>
                        <p class="submit">
                            <button type="submit" class="button button-primary button-large">Save project</button>
                        </p>
                        <p><a href="<?php echo esc_url(admin_url('admin.php?page=cb-cms')); ?>">← Back to projects</a></p>
                    </div>

                    <div class="cb-cms__card">
                        <h2>Cover image</h2>
                        <input class="widefat" id="cb_image" name="image" value="<?php echo esc_attr(isset($project['image']) ? $project['image'] : ''); ?>">
                        <p><button type="button" class="button cb-cms-media" data-target="cb_image">Choose from Media Library</button></p>
                        <p>
                            <label for="cb_image_credit">Image credit</label>
                            <input class="widefat" id="cb_image_credit" name="image_credit" value="<?php echo esc_attr(isset($project['image_credit']) ? $project['image_credit'] : ''); ?>">
                        </p>
                        <?php if (!empty($project['image'])) :
                            $img = $project['image'];
                            if (strpos($img, 'http') !== 0 && strpos($img, '/') !== 0) {
                                $img = trailingslashit(get_template_directory_uri()) . ltrim($img, '/');
                            }
                            ?>
                            <p class="cb-cms__preview"><img src="<?php echo esc_url($img); ?>" alt=""></p>
                        <?php endif; ?>
                    </div>

                    <div class="cb-cms__card">
                        <h2>Trailer / video</h2>
                        <p>
                            <label for="cb_video_provider">Provider</label>
                            <select id="cb_video_provider" name="video_provider" class="widefat">
                                <option value="vimeo" <?php selected(isset($video['provider']) ? $video['provider'] : '', 'vimeo'); ?>>Vimeo</option>
                                <option value="youtube" <?php selected(isset($video['provider']) ? $video['provider'] : '', 'youtube'); ?>>YouTube</option>
                            </select>
                        </p>
                        <p>
                            <label for="cb_video_id">Video ID</label>
                            <input class="widefat" id="cb_video_id" name="video_id" value="<?php echo esc_attr(isset($video['id']) ? $video['id'] : ''); ?>">
                        </p>
                        <p>
                            <label for="cb_trailer_label">Extra link label</label>
                            <input class="widefat" id="cb_trailer_label" name="trailer_label" value="<?php echo esc_attr(isset($trailer['label']) ? $trailer['label'] : ''); ?>">
                        </p>
                        <p>
                            <label for="cb_trailer_url">Extra link URL</label>
                            <input class="widefat" id="cb_trailer_url" name="trailer_url" value="<?php echo esc_attr(isset($trailer['url']) ? $trailer['url'] : ''); ?>">
                        </p>
                        <p>
                            <label for="cb_crew_united">Crew United URL</label>
                            <input class="widefat" id="cb_crew_united" name="crew_united" value="<?php echo esc_attr(isset($project['crew_united']) ? $project['crew_united'] : ''); ?>">
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
}

function cb_cms_render_about_page()
{
    cb_cms_require_cap();
    $site = cb_cms_load_site();
    $bio = isset($site['bio']) && is_array($site['bio']) ? implode("\n\n", $site['bio']) : '';
    $bio_de = isset($site['bio_de']) && is_array($site['bio_de']) ? implode("\n\n", $site['bio_de']) : '';
    ?>
    <div class="wrap cb-cms">
        <h1>About &amp; awards</h1>
        <?php cb_cms_notice_query(); ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cb-cms__form">
            <?php wp_nonce_field('cb_cms_save_about'); ?>
            <input type="hidden" name="action" value="cb_cms_save_about">
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cb_job_title">Job title</label></th>
                    <td><input class="large-text" id="cb_job_title" name="job_title" value="<?php echo esc_attr(isset($site['job_title']) ? $site['job_title'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_quote">Quote</label></th>
                    <td><textarea class="large-text" rows="3" id="cb_quote" name="quote"><?php echo esc_textarea(isset($site['quote']) ? $site['quote'] : ''); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_bio">Biography (English)</label></th>
                    <td>
                        <textarea class="large-text" rows="14" id="cb_bio" name="bio"><?php echo esc_textarea($bio); ?></textarea>
                        <p class="description">Separate paragraphs with a blank line.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_bio_de">Biography (German)</label></th>
                    <td>
                        <textarea class="large-text" rows="14" id="cb_bio_de" name="bio_de"><?php echo esc_textarea($bio_de); ?></textarea>
                        <p class="description">Optional. Separate paragraphs with a blank line.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_awards_raw">Awards</label></th>
                    <td>
                        <textarea class="large-text" rows="16" id="cb_awards_raw" name="awards_raw"><?php echo esc_textarea(cb_cms_awards_to_raw(isset($site['awards']) ? $site['awards'] : array())); ?></textarea>
                        <p class="description">Each award is 3 lines: label, festival/title, detail. Separate awards with a blank line.</p>
                    </td>
                </tr>
            </table>
            <p class="submit"><button type="submit" class="button button-primary">Save about &amp; awards</button></p>
        </form>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cb-cms__reset" onsubmit="return confirm('Restore about/contact content from theme defaults?');">
            <?php wp_nonce_field('cb_cms_reset_site'); ?>
            <input type="hidden" name="action" value="cb_cms_reset_site">
            <button class="button">Reset about &amp; contact to theme defaults</button>
        </form>
    </div>
    <?php
}

function cb_cms_render_contact_page()
{
    cb_cms_require_cap();
    $site = cb_cms_load_site();
    $agency = isset($site['agency']) && is_array($site['agency']) ? $site['agency'] : array();
    $locations = isset($site['locations']) && is_array($site['locations']) ? implode(', ', $site['locations']) : '';
    ?>
    <div class="wrap cb-cms">
        <h1>Contact</h1>
        <?php cb_cms_notice_query(); ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cb-cms__form">
            <?php wp_nonce_field('cb_cms_save_contact'); ?>
            <input type="hidden" name="action" value="cb_cms_save_contact">
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cb_email">Email</label></th>
                    <td><input class="regular-text" type="email" id="cb_email" name="email" value="<?php echo esc_attr(isset($site['email']) ? $site['email'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_phone">Phone (raw)</label></th>
                    <td><input class="regular-text" id="cb_phone" name="phone" value="<?php echo esc_attr(isset($site['phone']) ? $site['phone'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_phone_label">Phone (display)</label></th>
                    <td><input class="regular-text" id="cb_phone_label" name="phone_label" value="<?php echo esc_attr(isset($site['phone_label']) ? $site['phone_label'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_locations">Locations</label></th>
                    <td>
                        <input class="regular-text" id="cb_locations" name="locations" value="<?php echo esc_attr($locations); ?>">
                        <p class="description">Comma-separated, e.g. Hamburg, Frankfurt</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_description">Site description</label></th>
                    <td><textarea class="large-text" rows="3" id="cb_description" name="description"><?php echo esc_textarea(isset($site['description']) ? $site['description'] : ''); ?></textarea></td>
                </tr>
            </table>

            <h2>Agency</h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cb_agency_name">Agency name</label></th>
                    <td><input class="regular-text" id="cb_agency_name" name="agency_name" value="<?php echo esc_attr(isset($agency['name']) ? $agency['name'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_agency_agent">Agent</label></th>
                    <td><input class="regular-text" id="cb_agency_agent" name="agency_agent" value="<?php echo esc_attr(isset($agency['agent']) ? $agency['agent'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_agency_email">Agency email</label></th>
                    <td><input class="regular-text" type="email" id="cb_agency_email" name="agency_email" value="<?php echo esc_attr(isset($agency['email']) ? $agency['email'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_agency_phone">Agency phone (raw)</label></th>
                    <td><input class="regular-text" id="cb_agency_phone" name="agency_phone" value="<?php echo esc_attr(isset($agency['phone']) ? $agency['phone'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_agency_phone_label">Agency phone (display)</label></th>
                    <td><input class="regular-text" id="cb_agency_phone_label" name="agency_phone_label" value="<?php echo esc_attr(isset($agency['phone_label']) ? $agency['phone_label'] : ''); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cb_agency_url">Agency profile URL</label></th>
                    <td><input class="large-text" id="cb_agency_url" name="agency_url" value="<?php echo esc_attr(isset($agency['url']) ? $agency['url'] : ''); ?>"></td>
                </tr>
            </table>
            <p class="submit"><button type="submit" class="button button-primary">Save contact</button></p>
        </form>
    </div>
    <?php
}

function cb_cms_handle_save_project()
{
    cb_cms_require_cap();
    check_admin_referer('cb_cms_save_project');

    $projects = cb_cms_load_projects();
    $original = isset($_POST['original_slug']) ? sanitize_title(wp_unslash($_POST['original_slug'])) : '';
    $existing = array();
    $index = $original !== '' ? cb_cms_find_project_index($projects, $original) : -1;
    if ($index >= 0) {
        $existing = $projects[$index];
    }

    $project = cb_cms_sanitize_project($_POST, $existing);
    $new_slug = $project['slug'];

    // Keep slug unique
    $base = $new_slug;
    $n = 2;
    while (true) {
        $clash = cb_cms_find_project_index($projects, $new_slug);
        if ($clash < 0 || ($index >= 0 && $clash === $index)) {
            break;
        }
        $new_slug = $base . '-' . $n;
        $n++;
    }
    $project['slug'] = $new_slug;

    if ($index >= 0) {
        $projects[$index] = $project;
    } else {
        array_unshift($projects, $project);
    }

    if (!cb_cms_save_projects($projects)) {
        cb_cms_redirect('cb-cms-project', 'error', array('slug' => $new_slug));
    }
    cb_cms_redirect('cb-cms-project', 'saved', array('slug' => $new_slug));
}

function cb_cms_handle_delete_project()
{
    cb_cms_require_cap();
    check_admin_referer('cb_cms_delete_project');
    $slug = isset($_POST['slug']) ? sanitize_title(wp_unslash($_POST['slug'])) : '';
    $projects = cb_cms_load_projects();
    $index = cb_cms_find_project_index($projects, $slug);
    if ($index >= 0) {
        array_splice($projects, $index, 1);
        cb_cms_save_projects($projects);
    }
    cb_cms_redirect('cb-cms', 'deleted');
}

function cb_cms_handle_move_project()
{
    cb_cms_require_cap();
    check_admin_referer('cb_cms_move_project');
    $slug = isset($_POST['slug']) ? sanitize_title(wp_unslash($_POST['slug'])) : '';
    $dir = isset($_POST['dir']) ? sanitize_key(wp_unslash($_POST['dir'])) : '';
    $projects = cb_cms_load_projects();
    $index = cb_cms_find_project_index($projects, $slug);
    if ($index < 0) {
        cb_cms_redirect('cb-cms', 'error');
    }
    $swap = $dir === 'up' ? $index - 1 : $index + 1;
    if ($swap < 0 || $swap >= count($projects)) {
        cb_cms_redirect('cb-cms', 'moved');
    }
    $tmp = $projects[$index];
    $projects[$index] = $projects[$swap];
    $projects[$swap] = $tmp;
    cb_cms_save_projects($projects);
    cb_cms_redirect('cb-cms', 'moved');
}

function cb_cms_handle_save_about()
{
    cb_cms_require_cap();
    check_admin_referer('cb_cms_save_about');
    $partial = cb_cms_sanitize_site_content($_POST);
    cb_cms_save_site_partial($partial);
    cb_cms_redirect('cb-cms-about', 'saved');
}

function cb_cms_handle_save_contact()
{
    cb_cms_require_cap();
    check_admin_referer('cb_cms_save_contact');
    $partial = cb_cms_sanitize_site_content($_POST);
    cb_cms_save_site_partial($partial);
    cb_cms_redirect('cb-cms-contact', 'saved');
}

function cb_cms_handle_reset_projects()
{
    cb_cms_require_cap();
    check_admin_referer('cb_cms_reset_projects');
    cb_cms_reset_projects();
    cb_cms_redirect('cb-cms', 'reset');
}

function cb_cms_handle_reset_site()
{
    cb_cms_require_cap();
    check_admin_referer('cb_cms_reset_site');
    cb_cms_reset_site();
    cb_cms_redirect('cb-cms-about', 'reset');
}
