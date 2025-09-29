<?php
/**
 * Kadence Child Theme Functions
 */

// Enqueue parent and child theme styles + scripts
function kadence_child_enqueue_styles() {
    // Parent theme style
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Child theme style
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style'),
        wp_get_theme()->get('Version')
    );

    // Parent theme JavaScript (if needed)
    wp_enqueue_script(
        'kadence-global',
        get_template_directory_uri() . '/assets/js/global.min.js',
        array('jquery'),
        null,
        true
    );

    // Child theme JavaScript with cache-busting
    $script_path = get_stylesheet_directory() . '/js/child-scripts.js';
    if ( file_exists( $script_path ) ) {
        $script_version = filemtime( $script_path ); // file last modified time
    } else {
        $script_version = time(); // fallback to current time
    }

    wp_enqueue_script(
        'child-scripts',
        get_stylesheet_directory_uri() . '/js/child-scripts.js',
        array('jquery'),
        $script_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'kadence_child_enqueue_styles' );

/**
 * Override WooCommerce variation handling for split variations
 */
function kadence_child_variation_override() {
    // Custom variation logic will go here later
    // For now, this just confirms the function is loading
    if ( current_user_can( 'manage_options' ) ) {
        echo '<!-- Kadence Child Variation Override Loaded -->';
    }
}
add_action( 'wp_head', 'kadence_child_variation_override' );
