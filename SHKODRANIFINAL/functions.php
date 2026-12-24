
<?php


function learningWordPress_resources() {
    
    wp_enqueue_style('style', get_stylesheet_uri());
    
    wp_enqueue_script( // rreshti i shtuar per slider
        'theme-slider', // rreshti i shtuar per slider
        get_template_directory_uri() . '/js/slider.js', // rreshti i shtuar per slider
        array(), // rreshti i shtuar per slider
        '1.0', // rreshti i shtuar per slider
        true // rreshti i shtuar per slider
    ); // rreshti i shtuar per slider
    
}

add_action('wp_enqueue_scripts', 'learningWordPress_resources');



// Get top ancestor
function get_top_ancestor_id() {
    
    global $post;
    
    if ($post->post_parent) {
        $ancestors = array_reverse(get_post_ancestors($post->ID));
        return $ancestors[0];
        
    }
    
    return $post->ID;
    
}

// Does page have children?
function has_children() {
    
    global $post;
    
    $pages = get_pages('child_of=' . $post->ID);
    return count($pages);
    
}

// Customize excerpt word count length
function custom_excerpt_length() {
    return 25;
}

add_filter('excerpt_length', 'custom_excerpt_length');



// Theme setup
function learningWordPress_setup() {

    // Regjistrojmë një Sidebar të ri në WordPress
    register_sidebar(array(

        // Emri i Sidebar-it që shfaqet në WordPress
        'name' => 'Recent Posts Sidebar',

        // ID unike për identifikimin e Sidebar-it
        'id' => 'recent-posts-sidebar',

        // Përshkrimi i Sidebar-it
        'description' => 'Displays the most recent posts.',

        // HTML që vendoset para çdo widget-i
        'before_widget' => '<div class="recent-posts-sidebar">',

        // HTML që vendoset pas çdo widget-i
        'after_widget' => '</div>',

        // HTML që vendoset para titullit
        'before_title' => '<h3>',

        // HTML që vendoset pas titullit
        'after_title' => '</h3>',

    ));

    // Add featured image support
    add_theme_support('post-thumbnails');
    add_image_size('small-thumbnail', 180, 120, true);
    add_image_size('banner-image', 920, 210, array('left', 'top'));

}

add_action('after_setup_theme', 'learningWordPress_setup');

