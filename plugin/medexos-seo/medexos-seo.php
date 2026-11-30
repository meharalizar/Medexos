<?php
/**
 * Plugin Name: Medexos SEO for Rank Math
 * Description: Adds Medexos page metadata and creates four editorial buying guides as drafts.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_management_page('Medexos SEO', 'Medexos SEO', 'manage_options', 'medexos-seo', 'medexos_seo_screen');
});

function medexos_seo_screen() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $rank_math = defined('RANK_MATH_VERSION');
    ?>
    <div class="wrap">
        <h1>Medexos SEO</h1>
        <p><?php echo $rank_math ? 'Rank Math is active.' : 'Activate Rank Math SEO to enable this setup.'; ?></p>
        <p>This adds missing SEO titles, descriptions and focus keywords. Existing metadata and page content are preserved. Four new guides are saved as drafts.</p>
        <?php if (isset($_POST['medexos_seo_apply'])) {
            check_admin_referer('medexos_seo_apply');
            if ($rank_math) {
                echo '<ul>';
                foreach (medexos_seo_apply() as $message) {
                    echo '<li>' . esc_html($message) . '</li>';
                }
                echo '</ul>';
            }
        } ?>
        <form method="post">
            <?php wp_nonce_field('medexos_seo_apply'); ?>
            <p><button class="button button-primary" name="medexos_seo_apply" value="1" <?php disabled(!$rank_math); ?>>Apply metadata and create guide drafts</button></p>
        </form>
    </div>
    <?php
}

function medexos_seo_apply() {
    $data = require __DIR__ . '/content.php';
    $messages = array();
    $home_id = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;
    foreach ($data['pages'] as $slug => $meta) {
        $page = $slug === 'home'
            ? ($home_id ? get_post($home_id) : null)
            : get_page_by_path($slug, OBJECT, 'page');
        if (!$page || in_array($page->post_status, array('trash', 'auto-draft'), true)) {
            $messages[] = "Skipped {$slug}: create the page or assign the static homepage, then run setup again.";
            continue;
        }
        $count = medexos_seo_save_meta($page->ID, $meta);
        $messages[] = "{$slug}: {$count} missing fields added.";
    }

    foreach ($data['guides'] as $slug => $guide) {
        $page = get_page_by_path($slug, OBJECT, 'page');
        if ($page && get_post_meta($page->ID, '_medexos_seo_guide', true) !== '1') {
            $messages[] = "Skipped {$slug}: an existing page already uses that slug.";
            continue;
        }
        if ($page) {
            $id = $page->ID;
        } else {
            $id = wp_insert_post(array(
                'post_type' => 'page',
                'post_status' => 'draft',
                'post_name' => $slug,
                'post_title' => $guide[0],
                'post_content' => medexos_seo_guide_content($guide),
                'meta_input' => array('_medexos_seo_guide' => '1'),
            ), true);
            if (is_wp_error($id) || !$id) {
                $messages[] = "Could not create {$slug}.";
                continue;
            }
        }
        $count = medexos_seo_save_meta($id, array($guide[0], $guide[1], $guide[2]));
        $messages[] = "{$slug}: guide available in Pages (ID {$id}), {$count} missing fields added.";
    }
    return $messages;
}

function medexos_seo_save_meta($id, $values) {
    $count = 0;
    foreach (array('rank_math_title', 'rank_math_description', 'rank_math_focus_keyword') as $index => $key) {
        if (get_post_meta($id, $key, true) === '' && update_post_meta($id, $key, $values[$index])) {
            $count++;
        }
    }
    return $count;
}

function medexos_seo_guide_content($guide) {
    $html = '<p>' . esc_html($guide[3]) . '</p>';
    $html .= '<figure class="medexos-seo-flow"><figcaption>At a glance</figcaption><ol>';
    foreach ($guide[4] as $step) {
        $html .= '<li>' . esc_html($step) . '</li>';
    }
    $html .= '</ol></figure>';
    foreach ($guide[5] as $heading => $paragraph) {
        $html .= '<h2>' . esc_html($heading) . '</h2><p>' . esc_html($paragraph) . '</p>';
    }
    $html .= '<h2>Related Medexos pages</h2><ul>';
    foreach ($guide[6] as $slug => $label) {
        $html .= '<li><a href="' . esc_url(home_url('/' . $slug . '/')) . '">' . esc_html($label) . '</a></li>';
    }
    return $html . '</ul>';
}

add_action('wp_enqueue_scripts', function () {
    if (is_singular('page') && get_post_meta(get_queried_object_id(), '_medexos_seo_guide', true) === '1') {
        wp_enqueue_style('medexos-guide-infographics', plugins_url('guides.css', __FILE__), array(), '1.0.0');
    }
});
