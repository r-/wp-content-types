<?php
/**
 * Helper functions for content type registration.
 */

if (!defined('ABSPATH')) {
    exit;
}

function wpct_register_post_type_if_missing($post_type, array $args) {
    if (post_type_exists($post_type)) {
        return false;
    }

    register_post_type($post_type, $args);
    return true;
}

function wpct_register_taxonomy_if_missing($taxonomy, $object_type, array $args) {
    if (taxonomy_exists($taxonomy)) {
        return false;
    }

    register_taxonomy($taxonomy, $object_type, $args);
    return true;
}

function wpct_post_type_labels($singular, $plural) {
    return [
        'name' => $plural,
        'singular_name' => $singular,
        'add_new' => __('Add New', 'wp-content-types'),
        'add_new_item' => sprintf(__('Add New %s', 'wp-content-types'), $singular),
        'edit_item' => sprintf(__('Edit %s', 'wp-content-types'), $singular),
        'new_item' => sprintf(__('New %s', 'wp-content-types'), $singular),
        'view_item' => sprintf(__('View %s', 'wp-content-types'), $singular),
        'view_items' => sprintf(__('View %s', 'wp-content-types'), $plural),
        'search_items' => sprintf(__('Search %s', 'wp-content-types'), $plural),
        'not_found' => sprintf(__('No %s found', 'wp-content-types'), strtolower($plural)),
        'not_found_in_trash' => sprintf(__('No %s found in Trash', 'wp-content-types'), strtolower($plural)),
        'all_items' => sprintf(__('All %s', 'wp-content-types'), $plural),
        'archives' => sprintf(__('%s Archives', 'wp-content-types'), $singular),
        'attributes' => sprintf(__('%s Attributes', 'wp-content-types'), $singular),
        'insert_into_item' => sprintf(__('Insert into %s', 'wp-content-types'), strtolower($singular)),
        'uploaded_to_this_item' => sprintf(__('Uploaded to this %s', 'wp-content-types'), strtolower($singular)),
        'featured_image' => __('Featured image', 'wp-content-types'),
        'set_featured_image' => __('Set featured image', 'wp-content-types'),
        'remove_featured_image' => __('Remove featured image', 'wp-content-types'),
        'use_featured_image' => __('Use as featured image', 'wp-content-types'),
        'filter_items_list' => sprintf(__('Filter %s list', 'wp-content-types'), strtolower($plural)),
        'items_list_navigation' => sprintf(__('%s list navigation', 'wp-content-types'), $plural),
        'items_list' => sprintf(__('%s list', 'wp-content-types'), $plural),
        'menu_name' => $plural,
        'name_admin_bar' => $singular,
    ];
}

function wpct_taxonomy_labels($singular, $plural) {
    return [
        'name' => $plural,
        'singular_name' => $singular,
        'search_items' => sprintf(__('Search %s', 'wp-content-types'), $plural),
        'all_items' => sprintf(__('All %s', 'wp-content-types'), $plural),
        'parent_item' => sprintf(__('Parent %s', 'wp-content-types'), $singular),
        'parent_item_colon' => sprintf(__('Parent %s:', 'wp-content-types'), $singular),
        'edit_item' => sprintf(__('Edit %s', 'wp-content-types'), $singular),
        'update_item' => sprintf(__('Update %s', 'wp-content-types'), $singular),
        'add_new_item' => sprintf(__('Add New %s', 'wp-content-types'), $singular),
        'new_item_name' => sprintf(__('New %s Name', 'wp-content-types'), $singular),
        'menu_name' => $plural,
    ];
}

function wpct_public_post_type_args($singular, $plural, $slug, array $overrides = []) {
    $defaults = [
        'labels' => wpct_post_type_labels($singular, $plural),
        'description' => '',
        'public' => true,
        'hierarchical' => false,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'show_in_admin_bar' => true,
        'menu_icon' => 'dashicons-admin-post',
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'taxonomies' => [],
        'has_archive' => true,
        'query_var' => $slug,
        'can_export' => true,
        'rewrite' => [
            'slug' => $slug,
            'with_front' => true,
            'feeds' => true,
            'pages' => true,
            'ep_mask' => EP_PERMALINK,
        ],
        'show_in_rest' => true,
        'rest_base' => $slug,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
    ];

    return array_replace_recursive($defaults, $overrides);
}

function wpct_public_taxonomy_args($singular, $plural, $slug, array $overrides = []) {
    $defaults = [
        'labels' => wpct_taxonomy_labels($singular, $plural),
        'public' => true,
        'hierarchical' => false,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => true,
        'show_in_rest' => true,
        'rest_base' => $slug,
        'query_var' => $slug,
        'rewrite' => [
            'slug' => $slug,
            'with_front' => true,
            'hierarchical' => false,
        ],
    ];

    return array_replace_recursive($defaults, $overrides);
}
