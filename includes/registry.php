<?php
/**
 * Content type registry.
 */

if (!defined('ABSPATH')) {
    exit;
}

function wpct_get_config() {
    $config = [
        'post_types' => [],
        'taxonomies' => [],
        'field_groups' => [],
    ];

    /**
     * Filters all content type registrations.
     *
     * This plugin ships with no default content model. Add post types,
     * taxonomies, and fields from a small site plugin or theme.
     */
    $config = apply_filters('wpct_config', $config);

    return is_array($config) ? $config : [
        'post_types' => [],
        'taxonomies' => [],
        'field_groups' => [],
    ];
}

function wpct_register_all() {
    $config = wpct_get_config();

    if (!empty($config['taxonomies']) && is_array($config['taxonomies'])) {
        foreach ($config['taxonomies'] as $taxonomy => $definition) {
            wpct_register_taxonomy_from_definition($taxonomy, $definition);
        }
    }

    if (!empty($config['post_types']) && is_array($config['post_types'])) {
        foreach ($config['post_types'] as $post_type => $definition) {
            wpct_register_post_type_from_definition($post_type, $definition);
        }
    }
}

function wpct_register_post_type_from_definition($post_type, array $definition) {
    $post_type = sanitize_key($post_type);

    if ($post_type === '') {
        return false;
    }

    $singular = isset($definition['singular']) ? (string) $definition['singular'] : ucfirst(str_replace(['-', '_'], ' ', $post_type));
    $plural = isset($definition['plural']) ? (string) $definition['plural'] : $singular . 's';
    $slug = isset($definition['slug']) ? sanitize_title($definition['slug']) : str_replace('_', '-', $post_type);
    $args = isset($definition['args']) && is_array($definition['args']) ? $definition['args'] : [];

    if (isset($definition['supports']) && is_array($definition['supports'])) {
        $args['supports'] = $definition['supports'];
    }

    if (isset($definition['taxonomies']) && is_array($definition['taxonomies'])) {
        $args['taxonomies'] = array_map('sanitize_key', $definition['taxonomies']);
    }

    return wpct_register_post_type_if_missing(
        $post_type,
        wpct_public_post_type_args($singular, $plural, $slug, $args)
    );
}

function wpct_register_taxonomy_from_definition($taxonomy, array $definition) {
    $taxonomy = sanitize_key($taxonomy);

    if ($taxonomy === '') {
        return false;
    }

    $object_type = isset($definition['object_type']) ? $definition['object_type'] : [];

    if (!is_array($object_type)) {
        $object_type = [$object_type];
    }

    $object_type = array_filter(array_map('sanitize_key', $object_type));

    if (empty($object_type)) {
        return false;
    }

    $singular = isset($definition['singular']) ? (string) $definition['singular'] : ucfirst(str_replace(['-', '_'], ' ', $taxonomy));
    $plural = isset($definition['plural']) ? (string) $definition['plural'] : $singular . 's';
    $slug = isset($definition['slug']) ? sanitize_title($definition['slug']) : str_replace('_', '-', $taxonomy);
    $args = isset($definition['args']) && is_array($definition['args']) ? $definition['args'] : [];

    return wpct_register_taxonomy_if_missing(
        $taxonomy,
        $object_type,
        wpct_public_taxonomy_args($singular, $plural, $slug, $args)
    );
}

function wpct_get_field_groups() {
    $config = wpct_get_config();

    return isset($config['field_groups']) && is_array($config['field_groups']) ? $config['field_groups'] : [];
}
