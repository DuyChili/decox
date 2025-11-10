<?php

add_theme_support( 'post-thumbnails' );

function my_theme_enqueue_assets() {
    // --- Enqueue CSS Files ---
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
    wp_enqueue_style('splide', get_template_directory_uri() . '/assets/css/splide.min.css');
    wp_enqueue_style('slick', get_template_directory_uri() . '/assets/css/slick.css');
    wp_enqueue_style('slick-theme', get_template_directory_uri() . '/assets/css/slick-theme.css');
    wp_enqueue_style('font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css');
    wp_enqueue_style('fancybox', get_template_directory_uri() . '/assets/css/fancybox.css');
    // File main.css nên được gọi cuối cùng để có thể ghi đè các style trước đó
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/main.css', array(), '3.9');

    // --- Enqueue JavaScript Files ---
    wp_enqueue_script('bootstrap-bundle', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), null, true);
    wp_enqueue_script('imagesloaded', get_template_directory_uri() . '/assets/js/imagesloaded.pkgd.min.js', array('jquery'), null, true);
    wp_enqueue_script('splide', get_template_directory_uri() . '/assets/js/splide.min.js', array(), null, true);
    wp_enqueue_script('splide-autoscroll', get_template_directory_uri() . '/assets/js/splide-extension-auto-scroll.min.js', array('splide'), null, true);
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/slick.min.js', array('jquery'), null, true);
    wp_enqueue_script('fancybox', get_template_directory_uri() . '/assets/js/fancybox.umd.js', array(), null, true);
    wp_enqueue_script('main-script', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.5', true);
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_assets');


//Function add theme option header/footer
if (function_exists('acf_add_options_page')) {

    acf_add_options_page(array(
        'page_title' => 'Theme General Settings',
        'menu_title' => 'Theme Settings',
        'menu_slug' => 'theme-general-settings',
        'capability' => 'edit_posts',
		'icon_url' => 'dashicons-screenoptions',
        'redirect' => false
    ));

}


/**
 * ===================================================================================
 * CREATE THE "PROJECT" CUSTOM POST TYPE
 * ===================================================================================
 */
function create_project_post_type() {
    $labels = array(
        'name'               => 'Projects',
        'singular_name'      => 'Project',
        'menu_name'          => 'Projects',
        'name_admin_bar'     => 'Project',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Project',
        'new_item'           => 'New Project',
        'edit_item'          => 'Edit Project',
        'view_item'          => 'View Project',
        'all_items'          => 'All Projects',
        'search_items'       => 'Search Projects',
        'not_found'          => 'No projects found.',
        'not_found_in_trash' => 'No projects found in Trash.'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'project' ), 
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-building',
        'supports'           => array( 'title', 'thumbnail' ),
        'taxonomies'         => array( 
            'project_category', 
            'project_designer', 
            'project_contractor',
            'project_region',  
            'project_material',
            'project_color'     
        ),
    );

    register_post_type( 'project', $args );
}
add_action( 'init', 'create_project_post_type' );

/**
 * ===================================================================================
 * CREATE CUSTOM TAXONOMIES (FILTERS) FOR PROJECTS
 * ===================================================================================
 */
function create_project_taxonomies() {
    //  Project Category (category-like)
    register_taxonomy( 'project_category', 'project', array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'          => 'Project Categories',
            'singular_name' => 'Category',
            'add_new_item'  => 'Add New Category',
            'menu_name'     => 'Categories'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'project-category' ),
    ));

    //  NEW: Designer (tag-like)
    register_taxonomy( 'project_designer', 'project', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'          => 'Designers',
            'singular_name' => 'Designer',
            'add_new_item'  => 'Add New Designer',
            'menu_name'     => 'Designers'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'designer' ),
    ));

    //  NEW: Contractor (tag-like)
    register_taxonomy( 'project_contractor', 'project', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'          => 'Contractors',
            'singular_name' => 'Contractor',
            'add_new_item'  => 'Add New Contractor',
            'menu_name'     => 'Contractors'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'contractor' ),
    ));

    //  NEW: Region (category-like)
    register_taxonomy( 'project_region', 'project', array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'          => 'Regions',
            'singular_name' => 'Region',
            'add_new_item'  => 'Add New Region',
            'menu_name'     => 'Regions'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'region' ),
    ));

    //  NEW: Material (tag-like)
    register_taxonomy( 'project_material', 'project', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'          => 'Materials',
            'singular_name' => 'Material',
            'add_new_item'  => 'Add New Material',
            'menu_name'     => 'Materials'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'material' ),
    ));

    //  NEW: Color (tag-like)
    register_taxonomy( 'project_color', 'project', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'          => 'Colors',
            'singular_name' => 'Color',
            'add_new_item'  => 'Add New Color',
            'menu_name'     => 'Colors'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'color' ),
    ));
}
add_action( 'init', 'create_project_taxonomies', 0 );


/**
 * ===================================================================================
 * BẮT BUỘC WORDPRESS SỬ DỤNG FILE 'archive-project.php'
 * ===================================================================================
 */
function force_project_archive_template( $template ) {
    $project_taxonomies = get_object_taxonomies( 'project' );

    if ( is_tax( $project_taxonomies ) ) {
        $new_template = locate_template( array( 'archive-project.php' ) );
        if ( '' != $new_template ) {
            return $new_template;
        }
    }
    return $template;
}

add_filter( 'template_include', 'force_project_archive_template' );