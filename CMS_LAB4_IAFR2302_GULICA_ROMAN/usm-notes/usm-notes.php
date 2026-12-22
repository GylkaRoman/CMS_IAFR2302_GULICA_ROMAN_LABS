<?php

/**
 * Plugin Name: USM Notes
 * Description: Простой плагин WordPress для работы с заметками.
 * Version: 1.0.0
 * Author: Roman Gulica
 * License: GPL-2.0-or-later
 * Text Domain: usm-notes
 */

if (!defined('ABSPATH')) {
    exit;
}

function usm_notes_register_post_type()
{

    $labels = array(
        'name'                  => 'Notes',
        'singular_name'         => 'Note',
        'menu_name'             => 'Notes',
        'name_admin_bar'        => 'Note',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Note',
        'new_item'              => 'New Note',
        'edit_item'             => 'Edit Note',
        'view_item'             => 'View Note',
        'all_items'             => 'All Notes',
        'search_items'          => 'Search Notes',
        'not_found'             => 'No notes found',
        'not_found_in_trash'    => 'No notes found in Trash',
    );

    $args = array(
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => true,

        'supports'      => array(
            'title',
            'editor',
            'author',
            'thumbnail'
        ),

        'menu_icon'     => 'dashicons-welcome-write-blog',

        'show_in_rest'  => true,

        'rewrite'       => array(
            'slug' => 'notes'
        )
    );

    register_post_type('usm_note', $args);
}

add_action('init', 'usm_notes_register_post_type');

function usm_notes_register_taxonomy() {

    $labels = array(
        'name'              => 'Priorities',
        'singular_name'     => 'Priority',
        'search_items'      => 'Search Priorities',
        'all_items'         => 'All Priorities',
        'parent_item'       => 'Parent Priority',
        'parent_item_colon' => 'Parent Priority:',
        'edit_item'         => 'Edit Priority',
        'update_item'       => 'Update Priority',
        'add_new_item'      => 'Add New Priority',
        'new_item_name'     => 'New Priority Name',
        'menu_name'         => 'Priorities',
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => array(
            'slug' => 'priority'
        )
    );

    register_taxonomy('usm_priority', array('usm_note'), $args);
}

add_action('init', 'usm_notes_register_taxonomy');

function usm_notes_add_reminder_metabox() {

    add_meta_box(
        'usm_reminder_date',
        'Reminder Date',
        'usm_notes_reminder_metabox_html',
        'usm_note',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'usm_notes_add_reminder_metabox');


function usm_notes_reminder_metabox_html($post) {

    $reminder_date = get_post_meta(
        $post->ID,
        '_usm_reminder_date',
        true
    );

    wp_nonce_field(
        'usm_notes_save_reminder',
        'usm_notes_reminder_nonce'
    );
    ?>

    <p>
        <label for="usm_reminder_date">
            **Reminder Date (обязательно):**
        </label>
    </p>

    <input
        type="date"
        id="usm_reminder_date"
        name="usm_reminder_date"
        value="<?php echo esc_attr($reminder_date); ?>"
        min="<?php echo esc_attr(current_time('Y-m-d')); ?>"
        required
        style="width: 100%;"
    >

    <p class="description">
        Выберите дату сегодня или в будущем.
    </p>

    <?php
}


function usm_notes_save_reminder_date($post_id) {

    if (
        !isset($_POST['usm_notes_reminder_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['usm_notes_reminder_nonce'])),
            'usm_notes_save_reminder'
        )
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }


    if (!current_user_can('edit_post', $post_id)) {
        return;
    }


    if (!isset($_POST['usm_reminder_date'])) {
        return;
    }

    $date = sanitize_text_field(
        wp_unslash($_POST['usm_reminder_date'])
    );

    $error = '';

    if (empty($date)) {

        $error = 'required';

    } else {

        $date_object = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date
        );

        if (
            !$date_object ||
            $date_object->format('Y-m-d') !== $date
        ) {

            $error = 'invalid';

        } elseif ($date < current_time('Y-m-d')) {


            $error = 'past';
        }
    }

    if ($error !== '') {

        set_transient(
            'usm_notes_error_' . get_current_user_id(),
            $error,
            60
        );

        return;
    }

    update_post_meta(
        $post_id,
        '_usm_reminder_date',
        $date
    );
}
add_action('save_post_usm_note', 'usm_notes_save_reminder_date');


function usm_notes_reminder_redirect($location) {

    $user_id = get_current_user_id();
    $error = get_transient('usm_notes_error_' . $user_id);

    if ($error) {

        delete_transient('usm_notes_error_' . $user_id);

        $location = add_query_arg(
            'usm_reminder_error',
            $error,
            $location
        );
    }

    return $location;
}
add_filter('redirect_post_location', 'usm_notes_reminder_redirect');

function usm_notes_reminder_admin_notice() {

    if (!isset($_GET['usm_reminder_error'])) {
        return;
    }

    $error = sanitize_key(
        wp_unslash($_GET['usm_reminder_error'])
    );

    $messages = array(
        'required' => 'Reminder Date is required. Please select a date.',
        'past'     => 'Reminder Date cannot be in the past.',
        'invalid'  => 'Please enter a valid date.'
    );

    if (isset($messages[$error])) {

        echo '<div class="notice notice-error is-dismissible"><p>';
        echo esc_html($messages[$error]);
        echo '</p></div>';
    }
}
add_action('admin_notices', 'usm_notes_reminder_admin_notice');

function usm_notes_add_reminder_column($columns) {

    $columns['reminder_date'] = 'Reminder Date';

    return $columns;
}
add_filter('manage_usm_note_posts_columns', 'usm_notes_add_reminder_column');

function usm_notes_display_reminder_column($column, $post_id) {

    if ($column === 'reminder_date') {

        $date = get_post_meta(
            $post_id,
            '_usm_reminder_date',
            true
        );

        echo $date ? esc_html($date) : 'Not set';
    }
}
add_action(
    'manage_usm_note_posts_custom_column',
    'usm_notes_display_reminder_column',
    10,
    2
);

function usm_notes_shortcode($atts) {

    $atts = shortcode_atts(
        array(
            'priority'   => '',
            'before_date' => '',
        ),
        $atts,
        'usm_notes'
    );

    $args = array(
        'post_type'      => 'usm_note',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if (!empty($atts['priority'])) {

        $priority = sanitize_title($atts['priority']);

        $args['tax_query'] = array(
            array(
                'taxonomy' => 'usm_priority',
                'field'    => 'slug',
                'terms'    => $priority,
            )
        );
    }

    if (!empty($atts['before_date'])) {

        $before_date = sanitize_text_field($atts['before_date']);

        $date_object = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $before_date
        );

        if (
            !$date_object ||
            $date_object->format('Y-m-d') !== $before_date
        ) {
            return '<p>Нет заметок с заданными параметрами</p>';
        }

        $args['meta_query'] = array(
            array(
                'key'     => '_usm_reminder_date',
                'value'   => $before_date,
                'compare' => '<=',
                'type'    => 'DATE',
            )
        );
    }

    $notes = new WP_Query($args);

    if (!$notes->have_posts()) {

        wp_reset_postdata();

        return '<p class="usm-notes-empty">Нет заметок с заданными параметрами</p>';
    }

    wp_register_style('usm-notes-shortcode', false);
    wp_enqueue_style('usm-notes-shortcode');

    wp_add_inline_style(
        'usm-notes-shortcode',
        '
        .usm-notes-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .usm-notes-item {
            background: #f4f4f4;
            border-left: 4px solid #d32f2f;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 5px;
        }

        .usm-notes-item a {
            color: #222;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
        }

        .usm-notes-item a:hover {
            color: #d32f2f;
        }

        .usm-notes-date {
            display: block;
            color: #666;
            margin-top: 8px;
            font-size: 14px;
        }

        .usm-notes-empty {
            padding: 15px;
            background: #fff0f0;
            border-left: 4px solid #d32f2f;
        }
        '
    );

    $output = '<ul class="usm-notes-list">';

    while ($notes->have_posts()) {

        $notes->the_post();

        $reminder_date = get_post_meta(
            get_the_ID(),
            '_usm_reminder_date',
            true
        );

        $output .= '<li class="usm-notes-item">';

        $output .= '<a href="' . esc_url(get_permalink()) . '">';
        $output .= esc_html(get_the_title());
        $output .= '</a>';

        if ($reminder_date) {

            $output .= '<span class="usm-notes-date">';
            $output .= 'Дата напоминания: ';
            $output .= esc_html($reminder_date);
            $output .= '</span>';
        }

        $output .= '</li>';
    }

    $output .= '</ul>';

    wp_reset_postdata();

    return $output;
}

add_shortcode('usm_notes', 'usm_notes_shortcode');