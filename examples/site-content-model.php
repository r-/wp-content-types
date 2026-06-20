<?php
/**
 * Plugin Name: Example Site Content Model
 * Description: Example configuration for WP Content Types. Copy this into a separate site-specific plugin and adjust it.
 * Version: 0.1.0
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('wpct_config', function (array $config) {
    $config['post_types']['resource'] = [
        'singular' => 'Resource',
        'plural' => 'Resources',
        'slug' => 'resources',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'taxonomies' => ['resource_topic'],
        'args' => [
            'menu_icon' => 'dashicons-media-document',
        ],
    ];

    $config['taxonomies']['resource_topic'] = [
        'singular' => 'Resource Topic',
        'plural' => 'Resource Topics',
        'slug' => 'resource-topic',
        'object_type' => ['resource'],
        'args' => [
            'hierarchical' => true,
        ],
    ];

    $config['field_groups']['resource_details'] = [
        'title' => 'Resource Details',
        'post_types' => ['resource'],
        'fields' => [
            [
                'key' => 'source_url',
                'label' => 'Source URL',
                'type' => 'url',
            ],
            [
                'key' => 'difficulty',
                'label' => 'Difficulty',
                'type' => 'select',
                'options' => [
                    'beginner' => 'Beginner',
                    'intermediate' => 'Intermediate',
                    'advanced' => 'Advanced',
                ],
            ],
            [
                'key' => 'featured_resource',
                'label' => 'Featured Resource',
                'type' => 'checkbox',
            ],
        ],
    ];

    return $config;
});
