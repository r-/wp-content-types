<?php
/**
 * Generic admin meta boxes.
 */

if (!defined('ABSPATH')) {
    exit;
}

function wpct_add_meta_boxes() {
    foreach (wpct_get_field_groups() as $group_id => $group) {
        if (empty($group['post_types']) || empty($group['fields']) || !is_array($group['fields'])) {
            continue;
        }

        $post_types = is_array($group['post_types']) ? $group['post_types'] : [$group['post_types']];
        $title = isset($group['title']) ? (string) $group['title'] : __('Content Fields', 'wp-content-types');
        $context = isset($group['context']) ? (string) $group['context'] : 'normal';
        $priority = isset($group['priority']) ? (string) $group['priority'] : 'default';

        foreach ($post_types as $post_type) {
            add_meta_box(
                'wpct-fields-' . sanitize_key($group_id),
                $title,
                'wpct_render_meta_box',
                sanitize_key($post_type),
                $context,
                $priority,
                [
                    'group_id' => sanitize_key($group_id),
                    'fields' => $group['fields'],
                ]
            );
        }
    }
}
add_action('add_meta_boxes', 'wpct_add_meta_boxes');

function wpct_render_meta_box($post, $box) {
    $fields = isset($box['args']['fields']) && is_array($box['args']['fields']) ? $box['args']['fields'] : [];

    wp_nonce_field('wpct_save_fields', 'wpct_fields_nonce');

    echo '<div class="wpct-fields">';

    foreach ($fields as $field) {
        wpct_render_field($post, $field);
    }

    echo '</div>';
}

function wpct_render_field($post, array $field) {
    if (empty($field['key'])) {
        return;
    }

    $key = sanitize_key($field['key']);
    $type = isset($field['type']) ? sanitize_key($field['type']) : 'text';
    $label = isset($field['label']) ? (string) $field['label'] : $key;
    $description = isset($field['description']) ? (string) $field['description'] : '';
    $value = get_post_meta($post->ID, $key, true);
    $field_id = 'wpct-' . sanitize_html_class($key);

    echo '<p class="wpct-field wpct-field-' . esc_attr($type) . '">';
    echo '<label for="' . esc_attr($field_id) . '"><strong>' . esc_html($label) . '</strong></label><br>';

    if ($type === 'textarea' || $type === 'code') {
        wpct_render_textarea_field($field_id, $key, $value, $field);
    } elseif ($type === 'checkbox') {
        wpct_render_checkbox_field($field_id, $key, $value);
    } elseif ($type === 'select') {
        wpct_render_select_field($field_id, $key, $value, $field);
    } else {
        wpct_render_input_field($field_id, $key, $value, $type);
    }

    if ($description !== '') {
        echo '<br><span class="description">' . esc_html($description) . '</span>';
    }

    echo '</p>';
}

function wpct_render_textarea_field($field_id, $key, $value, array $field) {
    $rows = isset($field['rows']) ? max(2, (int) $field['rows']) : 4;
    $type = isset($field['type']) ? sanitize_key($field['type']) : 'textarea';
    $readonly = '';

    if ($type === 'code' && !current_user_can('unfiltered_html')) {
        $readonly = ' readonly';
        echo '<em>' . esc_html__('Administrator capability is required to edit this code field.', 'wp-content-types') . '</em><br>';
    }

    echo '<textarea id="' . esc_attr($field_id) . '" name="' . esc_attr($key) . '" rows="' . esc_attr((string) $rows) . '" style="width:100%; font-family:monospace;"' . $readonly . '>' . esc_textarea($value) . '</textarea>';
}

function wpct_render_checkbox_field($field_id, $key, $value) {
    echo '<input type="hidden" name="' . esc_attr($key) . '" value="0">';
    echo '<label><input id="' . esc_attr($field_id) . '" name="' . esc_attr($key) . '" type="checkbox" value="1"' . checked((string) $value, '1', false) . '> ' . esc_html__('Enabled', 'wp-content-types') . '</label>';
}

function wpct_render_select_field($field_id, $key, $value, array $field) {
    $options = isset($field['options']) && is_array($field['options']) ? $field['options'] : [];

    echo '<select id="' . esc_attr($field_id) . '" name="' . esc_attr($key) . '" style="width:100%;">';

    foreach ($options as $option_value => $option_label) {
        echo '<option value="' . esc_attr((string) $option_value) . '"' . selected((string) $value, (string) $option_value, false) . '>' . esc_html((string) $option_label) . '</option>';
    }

    echo '</select>';
}

function wpct_render_input_field($field_id, $key, $value, $type) {
    $input_type = in_array($type, ['date', 'email', 'number', 'url'], true) ? $type : 'text';

    echo '<input id="' . esc_attr($field_id) . '" name="' . esc_attr($key) . '" type="' . esc_attr($input_type) . '" value="' . esc_attr($value) . '" style="width:100%;">';
}

function wpct_save_meta_fields($post_id) {
    if (!isset($_POST['wpct_fields_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wpct_fields_nonce'])), 'wpct_save_fields')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $post_type = get_post_type($post_id);

    if (!$post_type) {
        return;
    }

    foreach (wpct_get_fields_for_post_type($post_type) as $field) {
        if (empty($field['key'])) {
            continue;
        }

        $key = sanitize_key($field['key']);
        $type = isset($field['type']) ? sanitize_key($field['type']) : 'text';

        if ($type === 'code' && !current_user_can('unfiltered_html')) {
            continue;
        }

        if (!array_key_exists($key, $_POST)) {
            continue;
        }

        $raw_value = wp_unslash($_POST[$key]);
        $value = wpct_sanitize_field_value($raw_value, $type, $field);

        if ($value === '') {
            delete_post_meta($post_id, $key);
        } else {
            update_post_meta($post_id, $key, $value);
        }
    }
}
add_action('save_post', 'wpct_save_meta_fields');

function wpct_get_fields_for_post_type($post_type) {
    $fields = [];

    foreach (wpct_get_field_groups() as $group) {
        if (empty($group['post_types']) || empty($group['fields']) || !is_array($group['fields'])) {
            continue;
        }

        $post_types = is_array($group['post_types']) ? $group['post_types'] : [$group['post_types']];

        if (in_array($post_type, array_map('sanitize_key', $post_types), true)) {
            $fields = array_merge($fields, $group['fields']);
        }
    }

    return $fields;
}

function wpct_sanitize_field_value($value, $type, array $field = []) {
    if ($type === 'code') {
        return is_string($value) ? $value : '';
    }

    if ($type === 'textarea') {
        return is_string($value) ? sanitize_textarea_field($value) : '';
    }

    if ($type === 'url') {
        return is_string($value) ? esc_url_raw($value) : '';
    }

    if ($type === 'email') {
        return is_string($value) ? sanitize_email($value) : '';
    }

    if ($type === 'checkbox') {
        return $value === '1' ? '1' : '';
    }

    if ($type === 'select') {
        $options = isset($field['options']) && is_array($field['options']) ? array_keys($field['options']) : [];
        $value = is_scalar($value) ? sanitize_text_field((string) $value) : '';

        return in_array($value, array_map('strval', $options), true) ? $value : '';
    }

    return is_scalar($value) ? sanitize_text_field((string) $value) : '';
}
