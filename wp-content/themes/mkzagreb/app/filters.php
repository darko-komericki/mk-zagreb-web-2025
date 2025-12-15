<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Nastavak', 'sage'));
});

/**
 * Disable comments globally.
 */
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page from admin menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comments link from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});

// Disable comments support for all post types
add_action('init', function () {
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
}, 100);

/**
 * Disable editor completely for Home page template.
 */
add_filter('use_block_editor_for_post', function ($use, $post) {
    $template = get_page_template_slug($post->ID);
    $disabledTemplates = [
        'template-home.blade.php',
        'template-news.blade.php',
    ];

    if (in_array($template, $disabledTemplates, true)) {
        return false;
    }

    return $use;
}, 10, 2);

// Remove classic editor for templates that don't need it
add_action('admin_head', function () {
    global $post;

    if (! $post) {
        return;
    }

    $template = get_page_template_slug($post->ID);
    $disabledTemplates = [
        'template-home.blade.php',
        'template-news.blade.php',
    ];

    if (in_array($template, $disabledTemplates, true)) {
        remove_post_type_support('page', 'editor');
    }
});

/**
 * Remove prefix from archive titles.
 */
add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        return single_cat_title('', false);
    }

    if (is_tag()) {
        return single_tag_title('', false);
    }

    if (is_author()) {
        return get_the_author();
    }

    if (is_post_type_archive()) {
        return post_type_archive_title('', false);
    }

    return $title;
});

/**
 * Disable category, tag, and author archive pages.
 * Redirect to news page or 404.
 */
add_action('template_redirect', function () {
    if (is_category() || is_tag() || is_author()) {
        $newsPage = get_page_by_path('novosti');

        if ($newsPage) {
            wp_redirect(get_permalink($newsPage), 301);
        } else {
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
        exit;
    }
});

/**
 * Disable Contact Form 7 automatic paragraph wrapping.
 */
add_filter('wpcf7_autop_or_not', '__return_false');
