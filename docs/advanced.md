# Advanced Usage

This document shows patterns for using WP Content Types on real sites without editing the public plugin itself.

## Recommended Site Plugin

Create a separate plugin for each site's content model:

```php
<?php
/**
 * Plugin Name: Example Site Content Model
 */

add_filter('wpct_config', function (array $config) {
    // Register post types, taxonomies, and field groups here.
    return $config;
});
```

This keeps the reusable framework public and the site-specific model private.

## Private Internal Post Type

Use this for records that should be editable in admin but not public on the front end.

```php
$config['post_types']['lead'] = [
    'singular' => 'Lead',
    'plural' => 'Leads',
    'slug' => 'leads',
    'supports' => ['title', 'custom-fields'],
    'args' => [
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'has_archive' => false,
        'rewrite' => false,
        'menu_icon' => 'dashicons-id',
    ],
];
```

## Hierarchical Content

Use hierarchical post types for parent-child content such as documentation pages.

```php
$config['post_types']['doc'] = [
    'singular' => 'Doc',
    'plural' => 'Docs',
    'slug' => 'docs',
    'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
    'args' => [
        'hierarchical' => true,
        'menu_icon' => 'dashicons-media-document',
    ],
];
```

## Custom Capabilities

For editorial workflows, map a post type to a custom capability type.

```php
$config['post_types']['case_study'] = [
    'singular' => 'Case Study',
    'plural' => 'Case Studies',
    'slug' => 'case-studies',
    'args' => [
        'capability_type' => ['case_study', 'case_studies'],
        'map_meta_cap' => true,
    ],
];
```

You still need to grant those capabilities to roles using your own role management code or a role editor plugin.

## REST API Tuning

WP Content Types enables REST support by default. Override `rest_base` when API names should differ from public slugs.

```php
$config['post_types']['product_review'] = [
    'singular' => 'Product Review',
    'plural' => 'Product Reviews',
    'slug' => 'reviews',
    'args' => [
        'show_in_rest' => true,
        'rest_base' => 'product-reviews',
    ],
];
```

## Select Fields

```php
$config['field_groups']['review_details'] = [
    'title' => 'Review Details',
    'post_types' => ['product_review'],
    'fields' => [
        [
            'key' => 'rating',
            'label' => 'Rating',
            'type' => 'select',
            'options' => [
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5',
            ],
        ],
    ],
];
```

Values outside the configured options are ignored on save.

## Code Fields

Code fields are useful for trusted internal tools, embed snippets, or migration compatibility. Only users with `unfiltered_html` can edit them.

```php
$config['field_groups']['page_assets'] = [
    'title' => 'Page Assets',
    'post_types' => ['page'],
    'fields' => [
        [
            'key' => 'code_in_head',
            'label' => 'Code in Head',
            'type' => 'code',
            'rows' => 10,
        ],
    ],
];
```

Do not use code fields for untrusted users.

## Legacy Meta Migration

You can keep old meta keys while replacing another content type plugin.

```php
$config['field_groups']['legacy_event_fields'] = [
    'title' => 'Event Fields',
    'post_types' => ['event'],
    'fields' => [
        [
            'key' => 'wpcf-event-date',
            'label' => 'Event Date Timestamp',
            'type' => 'text',
            'description' => 'Kept for compatibility with existing templates.',
        ],
    ],
];
```

This allows templates and shortcodes that already read the old key to keep working.

## Full Example

```php
add_filter('wpct_config', function (array $config) {
    $config['post_types']['event'] = [
        'singular' => 'Event',
        'plural' => 'Events',
        'slug' => 'events',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'taxonomies' => ['event_type'],
        'args' => [
            'menu_icon' => 'dashicons-calendar-alt',
        ],
    ];

    $config['taxonomies']['event_type'] = [
        'singular' => 'Event Type',
        'plural' => 'Event Types',
        'slug' => 'event-type',
        'object_type' => ['event'],
        'args' => [
            'hierarchical' => true,
        ],
    ];

    $config['field_groups']['event_details'] = [
        'title' => 'Event Details',
        'post_types' => ['event'],
        'fields' => [
            [
                'key' => 'event_date',
                'label' => 'Event Date',
                'type' => 'date',
            ],
            [
                'key' => 'event_url',
                'label' => 'Event URL',
                'type' => 'url',
            ],
            [
                'key' => 'featured_event',
                'label' => 'Featured Event',
                'type' => 'checkbox',
            ],
        ],
    ];

    return $config;
});
```

After changing public slugs, flush rewrite rules by visiting **Settings > Permalinks** in wp-admin.
