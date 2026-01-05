<?php 

include(get_theme_file_path('/includes/front/enqueue.php'));
include(get_theme_file_path('/includes/front/head.php'));
include(get_theme_file_path('/includes/setup.php'));
include(get_theme_file_path('/blocks/blocks.php'));

add_action('wp_enqueue_scripts', 'rd_enqueue');
add_action('wp_head', 'rd_head', 5);
add_action( 'init', 'create_block_init' );
add_action('after_setup_theme', 'rd_setup_theme');

function mytheme_enqueue_block_editor_assets() {
    // Enqueue your block's editor script
    wp_enqueue_script(
        'mytheme-block-editor-script',
        get_template_directory_uri() . '/blocks/rd-hero/edit.js', // Adjust path as needed
        array( 'wp-blocks', 'wp-element', 'wp-editor' ), // Dependencies
        null, // Versioning for cache busting
        true // Enqueue in footer
    );

    // Localize the script to pass data to JavaScript
    wp_localize_script(
        'mytheme-block-editor-script', // Handle of the script you're localizing
        'mythemeBlockData', // Name of the JavaScript object that will contain the data
        array(
            'templateDirectoryUri' => get_template_directory_uri(),
            // Add other data you need in your block's JS
        )
    );
}
add_action( 'enqueue_block_editor_assets', 'mytheme_enqueue_block_editor_assets' );