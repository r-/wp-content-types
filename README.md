# WP Content Types

WP Content Types is a small, code-first framework for registering custom post types, taxonomies, and simple admin fields in WordPress.

It ships with no default content model. This makes the plugin safe to install on any site and keeps site-specific decisions in your theme or a small site plugin.

## Why use this?

- Keep custom post types and taxonomies in version control.
- Avoid storing core content architecture in the database.
- Register fields with predictable meta keys.
- Keep public plugin code separate from site-specific content models.
- Provide migration paths away from no-code CPT plugins without renaming existing data.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer

## Installation

1. Copy the `wp-content-types` directory into `wp-content/plugins/`.
2. Activate **WP Content Types** in the WordPress admin.
3. Add your content model using the `wpct_config` filter.
4. Visit **Settings > Permalinks** once, or deactivate/reactivate the plugin, after adding or changing public slugs.

## Quick Start

Add this to a site-specific plugin or your theme's `functions.php`:

```php
add_filter('wpct_config', function (array $config) {
    $config['post_types']['book'] = [
        'singular' => 'Book',
        'plural' => 'Books',
        'slug' => 'books',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'taxonomies' => ['genre'],
        'args' => [
            'menu_icon' => 'dashicons-book',
        ],
    ];

    $config['taxonomies']['genre'] = [
        'singular' => 'Genre',
        'plural' => 'Genres',
        'slug' => 'genre',
        'object_type' => ['book'],
        'args' => [
            'hierarchical' => true,
        ],
    ];

    $config['field_groups']['book_details'] = [
        'title' => 'Book Details',
        'post_types' => ['book'],
        'fields' => [
            [
                'key' => 'author_name',
                'label' => 'Author Name',
                'type' => 'text',
            ],
            [
                'key' => 'isbn',
                'label' => 'ISBN',
                'type' => 'text',
            ],
            [
                'key' => 'buy_url',
                'label' => 'Buy URL',
                'type' => 'url',
            ],
        ],
    ];

    return $config;
});
```

## Configuration Reference

The plugin reads one array from the `wpct_config` filter:

```php
[
    'post_types' => [],
    'taxonomies' => [],
    'field_groups' => [],
]
```

### Post Types

```php
$config['post_types']['portfolio_item'] = [
    'singular' => 'Portfolio Item',
    'plural' => 'Portfolio Items',
    'slug' => 'portfolio',
    'supports' => ['title', 'editor', 'thumbnail'],
    'taxonomies' => ['portfolio_category'],
    'args' => [
        'menu_icon' => 'dashicons-portfolio',
        'has_archive' => true,
        'show_in_rest' => true,
    ],
];
```

`args` is passed into `register_post_type()` after WP Content Types applies sensible public defaults. Use it for any advanced WordPress argument.

### Taxonomies

```php
$config['taxonomies']['portfolio_category'] = [
    'singular' => 'Portfolio Category',
    'plural' => 'Portfolio Categories',
    'slug' => 'portfolio-category',
    'object_type' => ['portfolio_item'],
    'args' => [
        'hierarchical' => true,
        'show_admin_column' => true,
    ],
];
```

`args` is passed into `register_taxonomy()` after WP Content Types applies public defaults.

### Field Groups

```php
$config['field_groups']['portfolio_details'] = [
    'title' => 'Project Details',
    'post_types' => ['portfolio_item'],
    'context' => 'normal',
    'priority' => 'default',
    'fields' => [
        [
            'key' => 'client_name',
            'label' => 'Client Name',
            'type' => 'text',
        ],
    ],
];
```

Supported field types:

- `text`
- `textarea`
- `number`
- `url`
- `email`
- `date`
- `checkbox`
- `select`
- `code`

Fields are stored as post meta using the configured `key`.

## Advanced Examples

See [docs/advanced.md](docs/advanced.md) for examples covering:

- Private internal post types
- Hierarchical content
- Custom capabilities
- REST API tuning
- Select fields
- Code fields
- Migration from legacy meta keys
- Local site plugin structure

There is also a copyable site-plugin example in [examples/site-content-model.php](examples/site-content-model.php).

## Public Plugin Guidance

Keep reusable plugin code generic. Put site content models in a private or site-specific plugin:

```text
wp-content/plugins/wp-content-types/
wp-content/plugins/my-site-content-model/
```

That separation lets `wp-content-types` stay public while each site keeps its own content architecture private and deployable.

## Notes

- Existing post types and taxonomies are not overwritten. If another plugin has already registered the same key, WP Content Types skips that registration.
- Post type, taxonomy, field group, and field keys should be lowercase `sanitize_key()` compatible identifiers.
- Rewrite rules are flushed only on plugin activation and deactivation. Visit permalinks or reactivate after changing slugs.
- The `code` field type is editable only by users with `unfiltered_html`.

## License

GPL-2.0-or-later.
