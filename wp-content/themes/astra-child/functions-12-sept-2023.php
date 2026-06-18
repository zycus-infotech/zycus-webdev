<?php
/**
 * Astra Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra Child
 * @since 1.0.0
 */

/**
 * Define Constants
 */
define( 'CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.0' );

/**
 * Enqueue styles
 */
function child_enqueue_styles() {

	wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );


}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );

function child_enqueue_styles_b() {
	
	wp_enqueue_style( 'astra-child-theme-css-blog', get_stylesheet_directory_uri() . '/blog-style.css', array('astra-theme-css-blog'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );

}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles_b', 16 );

// Start Role Custome Post - 18-July-2023 added by Shree

function roles_post_type() {

	$labels = array(
		'name'                  => _x( 'Roles', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Role', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Roles', 'text_domain' ),
		'name_admin_bar'        => __( 'Role', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Roles', 'text_domain' ),
		'add_new_item'          => __( 'Add New Role', 'text_domain' ),
		'add_new'               => __( 'Add New', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Role', 'text_domain' ),
		'description'           => __( 'Site articles.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'revisions' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'rewrite'            => array( 'slug' => 'role' ),
		 'supports' => array(
            'page-attributes' /* This will show the post parent field */,
            'title',
            'editor',
            'something-else',
        ),

		
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'roles', $args );

}
add_action( 'init', 'roles_post_type', 0 );

// End Role Custome Post - 18-July-2023 added by Shree

// Register Knowledge hub
function knowledge_hub_post_type() {

	$labels = array(
		'name'                  => _x( 'Knowledge Hubs', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Knowledge Hub', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Knowledge Hubs', 'text_domain' ),
		'name_admin_bar'        => __( 'Knowledge Hub', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Knowledge Hub:', 'text_domain' ),
		'all_items'             => __( 'All Knowledge Hubs', 'text_domain' ),
		'add_new_item'          => __( 'Add New Knowledge Hub', 'text_domain' ),
		'add_new'               => __( 'New Knowledge Hub', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Knowledge Hub', 'text_domain' ),
		'update_item'           => __( 'Update Knowledge Hub', 'text_domain' ),
		'view_item'             => __( 'View Knowledge Hub', 'text_domain' ),
		'view_items'            => __( 'View Knowledge Hubs', 'text_domain' ),
		'search_items'          => __( 'Search Knowledge Hubs', 'text_domain' ),
		'not_found'             => __( 'No Knowledge Hubs found', 'text_domain' ),
		'not_found_in_trash'    => __( 'No Knowledge Hubs found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Knowledge Hub', 'text_domain' ),
		'description'           => __( 'Knowledge Hub information pages.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'custom-fields' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		
		
		
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'knowledge-hub', $args );

}
add_action( 'init', 'knowledge_hub_post_type', 0 );


// Register customers post type
function customers_post_type() {

	$labels = array(
		'name'                  => _x( 'Customers', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Customer', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Customers', 'text_domain' ),
		'name_admin_bar'        => __( 'Customers', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Customers:', 'text_domain' ),
		'all_items'             => __( 'All Customers', 'text_domain' ),
		'add_new_item'          => __( 'Add New Customers', 'text_domain' ),
		'add_new'               => __( 'New Customers', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Customer', 'text_domain' ),
		'update_item'           => __( 'Update Customer', 'text_domain' ),
		'view_item'             => __( 'View Customer', 'text_domain' ),
		'view_items'            => __( 'View Customer', 'text_domain' ),
		'search_items'          => __( 'Search Customers', 'text_domain' ),
		'not_found'             => __( 'No Customers found', 'text_domain' ),
		'not_found_in_trash'    => __( 'No Customers found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Customer', 'text_domain' ),
		'description'           => __( 'Customer information pages.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'custom-fields' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		
		
		
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'customers', $args );

}
add_action( 'init', 'customers_post_type', 0 );

/* Customer Post Type Category */
add_action( 'init', 'create_my_taxonomies_type_c', 0 );
function create_my_taxonomies_type_c() {
    register_taxonomy(
        'Typec',
        'customers',
        array(
            'labels' => array(
                'name' => 'Type',
                'add_new_item' => 'Add Type',
                'new_item_name' => 'New Type'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'public' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
} 
/* pre_get_posts function added to include post type blog in author loop */
 function add_author_support_to_posts() {
   add_post_type_support( 'knowledge-hub', 'author' ); 
}
add_action( 'init', 'add_author_support_to_posts' );

// Register Industry
function industry_post_type() {

	$labels = array(
		'name'                  => _x( 'Industries', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Industry', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Industries', 'text_domain' ),
		'name_admin_bar'        => __( 'Industry', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),

		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Industry:', 'text_domain' ),
		'all_items'             => __( 'All Industries', 'text_domain' ),
		'add_new_item'          => __( 'Add New Industry', 'text_domain' ),
		'add_new'               => __( 'New Industry', 'text_domain' ),
		'new_item'              => __( 'New Industry', 'text_domain' ),
		'edit_item'             => __( 'Edit Industry', 'text_domain' ),
		'update_item'           => __( 'Update Industry', 'text_domain' ),
		'view_item'             => __( 'View Industry', 'text_domain' ),
		'view_items'            => __( 'ViewIndustries', 'text_domain' ),
		'search_items'          => __( 'Search Industries', 'text_domain' ),
		'not_found'             => __( 'No Industries found', 'text_domain' ),
		'not_found_in_trash'    => __( 'No Industries found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Industry', 'text_domain' ),
		'description'           => __( 'Industry information pages.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'custom-fields' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'industry', $args );

}
add_action( 'init', 'industry_post_type', 0 );


// Register Testimonials
function testimonial_post_type() {

	$labels = array(
		'name'                  => _x( 'Testimonials', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Testimonial', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Testimonials', 'text_domain' ),
		'name_admin_bar'        => __( 'Testimonial', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Testimonials', 'text_domain' ),
		'add_new_item'          => __( 'Add New Item', 'text_domain' ),
		'add_new'               => __( 'Add New', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Testimonial', 'text_domain' ),
		'description'           => __( 'Testimonial information page.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		'taxonomies'            => array( 'category' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-admin-page',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'testimonial', $args );

}
add_action( 'init', 'testimonial_post_type', 0 );

/* Custom Post testimonial type */
add_action( 'init', 'create_my_taxonomies_testimony', 0 );
function create_my_taxonomies_testimony() {
    register_taxonomy(
        'testimonial-type',
        'testimonial',
        array(
            'labels' => array(
                'name' => 'Testimonial Type',
                'add_new_item' => 'Add Testimonial Type',
                'new_item_name' => 'New Testimonial Type'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
}


// Register Testimonials
function customer_post_type() {

	$labels = array(
		'name'                  => _x( 'Customers Logo', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Customer Logo', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Customers logo', 'text_domain' ),
		'name_admin_bar'        => __( 'Customer', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Customers Logo', 'text_domain' ),
		'add_new_item'          => __( 'Add New Item', 'text_domain' ),
		'add_new'               => __( 'Add New', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Customer Logo', 'text_domain' ),
		'description'           => __( 'Customer information page.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		'taxonomies'            => array( 'category' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-admin-page',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'customer-logo', $args );

}
add_action( 'init', 'customer_post_type', 0 );




// Register Solutions

function solutions_post_type() {

	$labels = array(
		'name'                  => _x( 'Solutions', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Solution', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Solutions', 'text_domain' ),
		'name_admin_bar'        => __( 'Solution', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Solution', 'text_domain' ),
		'add_new_item'          => __( 'Add New Solution', 'text_domain' ),
		'add_new'               => __( 'Add New', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Solution', 'text_domain' ),
		'description'           => __( 'Site articles.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'revisions' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'rewrite'            => array( 'slug' => 'solution' ),
		 'supports' => array(
            'page-attributes' /* This will show the post parent field */,
            'title',
            'editor',
            'something-else',
        ),

		
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'solutions', $args );

}
add_action( 'init', 'solutions_post_type', 0 );

// Register Solution view pages

/*function solutions_post_type() {

	$labels = array(
		'name'                  => _x( 'Solutions', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Solution', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Solutions', 'text_domain' ),
		'name_admin_bar'        => __( 'Solution', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Solution', 'text_domain' ),
		'add_new_item'          => __( 'Add New Solution', 'text_domain' ),
		'add_new'               => __( 'Add New', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Solution', 'text_domain' ),
		'description'           => __( 'Site articles.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'revisions' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'rewrite'            => array( 'slug' => 'solution' ),
		 'supports' => array(
            'title',
            'editor',
            'something-else',
        ),

		
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'solutions', $args );

}
add_action( 'init', 'solutions_post_type', 0 );*/




// Register Reports Block
function reportblock_post_type() {

	$labels = array(
		'name'                  => _x( 'Report Blocks', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Report Block', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Report Blocks', 'text_domain' ),
		'name_admin_bar'        => __( 'Report Block', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Items', 'text_domain' ),
		'add_new_item'          => __( 'Add New Item', 'text_domain' ),
		'add_new'               => __( 'Add New Report Block', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$rewrite = array(
		'slug'                  => 'report-block-link',
		'with_front'            => false,
		'pages'                 => true,
		'feeds'                 => true,
	);
	$args = array(
		'label'                 => __( 'Report Block', 'text_domain' ),
		'description'           => __( 'Report Block.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'revisions', 'custom-fields', 'page-attributes', 'post-formats' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'rewrite'               => $rewrite,
		'capability_type'       => 'page',
	);
	register_post_type( 'report_block', $args );

}
add_action( 'init', 'reportblock_post_type', 0 );



// Register Press Release
function press_releases_post_type() {

	$labels = array(
		'name'                  => _x( 'Press Releases', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Press Release', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Press Releases', 'text_domain' ),
		'name_admin_bar'        => __( 'Press Release', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Items', 'text_domain' ),
		'add_new_item'          => __( 'Add New Press Release', 'text_domain' ),
		'add_new'               => __( 'Add New', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Press Releases', 'text_domain' ),
		'description'           => __( 'Site articles.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'revisions' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'press-releases', $args );

}
add_action( 'init', 'press_releases_post_type', 0 );





// Register Event and Webinar
function event_webinar_post_type() {

	$labels = array(
		'name'                  => _x( 'Event and Webinars', 'Post Type General Name', 'text_domain' ),
		'singular_name'         => _x( 'Event and Webinar', 'Post Type Singular Name', 'text_domain' ),
		'menu_name'             => __( 'Event and Webinars', 'text_domain' ),
		'name_admin_bar'        => __( 'Event and Webinar', 'text_domain' ),
		'archives'              => __( 'Item Archives', 'text_domain' ),
		'attributes'            => __( 'Item Attributes', 'text_domain' ),
		'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
		'all_items'             => __( 'All Items', 'text_domain' ),
		'add_new_item'          => __( 'Add Event and Webinar', 'text_domain' ),
		'add_new'               => __( 'Add New', 'text_domain' ),
		'new_item'              => __( 'New Item', 'text_domain' ),
		'edit_item'             => __( 'Edit Item', 'text_domain' ),
		'update_item'           => __( 'Update Item', 'text_domain' ),
		'view_item'             => __( 'View Item', 'text_domain' ),
		'view_items'            => __( 'View Items', 'text_domain' ),
		'search_items'          => __( 'Search Item', 'text_domain' ),
		'not_found'             => __( 'Not found', 'text_domain' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
		'featured_image'        => __( 'Featured Image', 'text_domain' ),
		'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
		'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
		'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
		'insert_into_item'      => __( 'Insert into item', 'text_domain' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'text_domain' ),
		'items_list'            => __( 'Items list', 'text_domain' ),
		'items_list_navigation' => __( 'Items list navigation', 'text_domain' ),
		'filter_items_list'     => __( 'Filter items list', 'text_domain' ),
	);
	$args = array(
		'label'                 => __( 'Event and Webinars', 'text_domain' ),
		'description'           => __( 'Event and Webinar.', 'text_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'comments', 'revisions' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'event-webinar', $args );

}
add_action( 'init', 'event_webinar_post_type', 0 );


/* chnage Permalinks */
function prefix_filter_news_permalink1( $url, $post ) {
    // If the custom_link ACF field is set get it's value
    $custom_link = get_field( 'event_and_webinar_link', $post->ID );
    
    // If the custom_link is set and the post type is news change the URL to the custom_link value
    if ( $custom_link && 'event-webinar' === get_post_type( $post->ID ) ) {
        $url = $custom_link;
    }

    // Return the value of the URL
    return $url;
}

add_filter( 'post_type_link', 'prefix_filter_news_permalink1', 10, 2 );


/* chnage Permalinks of customer logo */
function prefix_filter_customer_permalink1( $url, $post ) {
    // If the custom_link ACF field is set get it's value
    $custom_link = get_field( 'customer_link', $post->ID );
    
    // If the custom_link is set and the post type is news change the URL to the custom_link value
    if ( $custom_link && 'customer-logo' === get_post_type( $post->ID ) ) {
        $url = $custom_link;
    }

    // Return the value of the URL
    return $url;
}

add_filter( 'post_type_link', 'prefix_filter_customer_permalink1', 10, 2 );

/* Custom Post theme Category */
add_action( 'init', 'create_my_taxonomies_theme', 0 );
function create_my_taxonomies_theme() {
    register_taxonomy(
        'Theme',
        'knowledge-hub',
        array(
            'labels' => array(
                'name' => 'Theme',
                'add_new_item' => 'Add Theme',
                'new_item_name' => 'New Theme'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
}

/* Custom Post theme Category */
add_action( 'init', 'create_my_taxonomies_types', 0 );
function create_my_taxonomies_types() {
    register_taxonomy(
        'Types',
        'knowledge-hub',
        array(
            'labels' => array(
                'name' => 'Types',
                'add_new_item' => 'Add Types',
                'new_item_name' => 'New Types'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
}

/* Custom Post theme Category */
add_action( 'init', 'create_my_taxonomies_function', 0 );
function create_my_taxonomies_function() {
    register_taxonomy(
        'Function',
        'knowledge-hub',
        array(
            'labels' => array(
                'name' => 'Function',
                'add_new_item' => 'Add Function',
                'new_item_name' => 'New Function'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
}

/* Custom Post theme Category */
add_action( 'init', 'create_my_taxonomies_product', 0 );
function create_my_taxonomies_product() {
    register_taxonomy(
        'Product',
        'knowledge-hub',
        array(
            'labels' => array(
                'name' => 'Product',
                'add_new_item' => 'Add Product',
                'new_item_name' => 'New Product'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
}
/* Custom Post Type Category */
add_action( 'init', 'create_my_taxonomies_type', 0 );
function create_my_taxonomies_type() {
    register_taxonomy(
        'Type',
        'knowledge-hub',
        array(
            'labels' => array(
                'name' => 'Type',
                'add_new_item' => 'Add Type',
                'new_item_name' => 'New Type'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'public' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
} 

/* Custom Post Industry Category */
add_action( 'init', 'create_my_taxonomies_industries', 0 );
function create_my_taxonomies_industries() {
    register_taxonomy(
        'Industry',
        'knowledge-hub',
        array(
            'labels' => array(
                'name' => 'Industry',
                'add_new_item' => 'Add Industry',
                'new_item_name' => 'New Industry'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
}

/* Custom Post Media Category */
add_action( 'init', 'create_my_taxonomies_media', 0 );
function create_my_taxonomies_media() {
    register_taxonomy(
        'Media-type',
        'knowledge-hub',
        array(
            'labels' => array(
                'name' => 'Media Type',
                'add_new_item' => 'Add Media Type',
                'new_item_name' => 'New  Media Type'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'has_archive'           => false,
            'hierarchical' => true
        )
    );
}

/* Custom Post Year Category */
add_action( 'init', 'create_my_taxonomies_year', 0 );
function create_my_taxonomies_year() {
    register_taxonomy(
        'Years',
        'press-releases',
        array(
            'labels' => array(
                'name' => ' Years',
                'add_new_item' => 'Add  Years',
                'new_item_name' => 'New  Years'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
            'hierarchical' => true
        )
    );
}

/* Custom Post Year Category */
add_action( 'init', 'create_my_taxonomies_month', 0 );
function create_my_taxonomies_month() {
    register_taxonomy(
        'Months',
        'press-releases',
        array(
            'labels' => array(
                'name' => ' Months',
                'add_new_item' => 'Add  Months',
                'new_item_name' => 'New  Months'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
            'hierarchical' => true
        )
    );
}

/* Custom Post Year Category */
add_action( 'init', 'create_my_taxonomies_regions', 0 );
function create_my_taxonomies_regions() {
    register_taxonomy(
        'Regions',
        'press-releases',
        array(
            'labels' => array(
                'name' => ' Regions',
                'add_new_item' => 'Add  Regions',
                'new_item_name' => 'New  Media'
            ),
            'show_ui' => true,
            'show_tagcloud' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
            'hierarchical' => true
        )
    );
}


/*if ( ! function_exists('wad_speaker') ) {

// Register Custom Post Type
function wad_speaker() {

	$labels = array(
		'name'                  => _x( 'Speakers', 'Post Type General Name', 'wad_speaker_domain' ),
		'singular_name'         => _x( 'Speaker', 'Post Type Singular Name', 'wad_speaker_domain' ),
		'menu_name'             => __( 'Speaker', 'wad_speaker_domain' ),
		'name_admin_bar'        => __( 'Speaker', 'wad_speaker_domain' ),
		'archives'              => __( 'Speaker archive', 'wad_speaker_domain' ),
		'attributes'            => __( 'Speaker Attributes', 'wad_speaker_domain' ),
		'parent_item_colon'     => __( 'Parent Speaker:', 'wad_speaker_domain' ),
		'all_items'             => __( 'All Speaker', 'wad_speaker_domain' ),
		'add_new_item'          => __( 'Add New Speaker', 'wad_speaker_domain' ),
		'add_new'               => __( 'Add New Speaker', 'wad_speaker_domain' ),
		'new_item'              => __( 'New Speaker', 'wad_speaker_domain' ),
		'edit_item'             => __( 'Edit Speaker', 'wad_speaker_domain' ),
		'update_item'           => __( 'Update Speaker', 'wad_speaker_domain' ),
		'view_item'             => __( 'View Speaker', 'wad_speaker_domain' ),
		'view_items'            => __( 'View Speakers', 'wad_speaker_domain' ),
		'search_items'          => __( 'Search Speaker', 'wad_speaker_domain' ),
		'not_found'             => __( 'No Speaker found', 'wad_speaker_domain' ),
		'not_found_in_trash'    => __( 'No Speaker found in Trash', 'wad_speaker_domain' ),
		'featured_image'        => __( 'Speaker Speaker Image', 'wad_speaker_domain' ),
		'set_featured_image'    => __( 'Set Speaker Image', 'wad_speaker_domain' ),
		'remove_featured_image' => __( 'Remove Speaker Image', 'wad_speaker_domain' ),
		'use_featured_image'    => __( 'Use Speaker Image', 'wad_speaker_domain' ),
		'insert_into_item'      => __( 'Insert into Speaker', 'wad_speaker_domain' ),
		'uploaded_to_this_item' => __( 'Upload to this Speaker', 'wad_speaker_domain' ),
		'items_list'            => __( 'Speakers list', 'wad_speaker_domain' ),
		'items_list_navigation' => __( 'Speakers navigation', 'wad_speaker_domain' ),
		'filter_items_list'     => __( 'Filter Speaker', 'wad_speaker_domain' ),
	);
	$rewrite = array(
		'slug'                  => 'speaker',
		'with_front'            => true,
		'pages'                 => true,
		'feeds'                 => true,
	);
	$args = array(
		'label'                 => __( 'Speaker', 'wad_speaker_domain' ),
		'description'           => __( 'Post Type Add or Edit Speakers with their Topic Category and the Conference they are going to speak', 'wad_speaker_domain' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields' ),
		'taxonomies'            => array( 'speaker_category', 'speaker_conference' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 100,
		'menu_icon'             => 'dashicons-microphone',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => false,
		'can_export'            => true,
		'has_archive'           => 'speaker-archive',
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'query_var'             => 'speaker',
		'rewrite'               => $rewrite,
		'capability_type'       => 'page',
	);
	register_post_type( 'speaker', $args );

}
add_action( 'init', 'wad_speaker', 0 );

}*/


add_filter( 'astra_single_post_navigation_enabled', '__return_false' );



function prefix_filter_news_permalink( $url, $post ) {
    // If the custom_link ACF field is set get it's value
    $custom_link = get_field( 'button_link', $post->ID );
    
    // If the custom_link is set and the post type is news change the URL to the custom_link value
    if ( $custom_link && 'report_block' === get_post_type( $post->ID ) ) {
        $url = $custom_link;
    }

    // Return the value of the URL
    return $url;
}

add_filter( 'post_type_link', 'prefix_filter_news_permalink', 10, 2 );




/* Testimonial Shortcode */

function custom_shortcode_func() {
	ob_start();
	?>
<section class="product-list1">

<div class="container margin_60_35" style="padding:0px;">
<div class="row testimonial-lists">


<?php 

	/*if ( have_posts() ) : while ( have_posts() ) : the_post();

		get_template_part( 'content', get_post_format() );

	endwhile; endif; */
	$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
	
    $args = array(
        'post_type'      => 'testimonial',		
         'posts_per_page' => 12,
		 's' => $s,     
		 'sentence' => true, 
		 'exact' => false,
		'paged' => $paged
    );

    $loop = new WP_Query( $args );
	
	//$terms = get_terms($taxonomy);
		//print_r($terms);
$items = 0;
    while ( $loop->have_posts() ) : $loop->the_post();
       
		
		
		
		?>
			
		
							
				
				
			
						
						<div class="col-md-4 testimony-box">
						<div class="webbox">
							<div class="t-thumb openp" onclick="openpop<?php the_field('testimonial_id'); ?>()"><?php the_post_thumbnail(); ?>
								<?php
						if( has_term( 'video', 'testimonial-type') ) 
						{ 
						?>
							<span><img  src="https://www.zycus.com/wp-content/uploads/2023/02/icon-play.png" class="v-ico" alt="zycus" decoding="async"></span>
							<?php
							}
							?> 
							</div>
						<div class="conbox">
						<h3 class="tboxtitle" onclick="openpop<?php the_field('testimonial_id'); ?>()"><?php echo strip_tags(substr(get_the_title(),0,90)); ?></h3>
						<p class="cl-position"><?php the_field('position'); ?></p>
						<div class="testimony-content"><?php the_content(); ?></div>
						
						</div>
						
						<div class="regibox">
						<a class="btn-shutter-more1 openp" style="cursor: pointer;" onclick="openpop<?php the_field('testimonial_id'); ?>()" target="_blank">
						<?php
						if( has_term( 'video', 'testimonial-type') ) 
						{ 
						?>
							<span>Watch Now</span>
							<?php
							}
							?> 
                       <?php
						if( has_term( 'content', 'testimonial-type') ) 
						{ 
						?>
							<span>Read More</span>
							<?php
							}
							?>  							
							</a>
							<script>
								
							
						
					j=jQuery.noConflict();
					

					function openpop<?php the_field('testimonial_id'); ?>() {

					document.getElementById("downloadForm<?php the_field('testimonial_id'); ?>").style.display = "block";

					}	
					function closepop<?php the_field('testimonial_id'); ?>() {
						document.getElementById("downloadForm<?php the_field('testimonial_id'); ?>").style.display = "none";
						}
					// Get the modal
					var modal = document.getElementById("downloadForm<?php the_field('testimonial_id'); ?>");

					// When the user clicks anywhere outside of the modal, close it
					window.onclick = function(event) {
					  if (event.target == modal) {
						modal.style.display = "none";

					  }
					}
					
                   j(document).ready(function(){
                  
				   j('.closep').on('click', function(){
					 var src = j(this).data('src');
					 var iframeid = '#'+j(this).data('id');
					   
					   console.log('test',src,iframeid)
					 j(iframeid).find('iframe').html("").attr("src", src);

				  });
				    

				 });
					
					</script>

						</div>
						<div class="modal-popup" id="downloadForm<?php the_field('testimonial_id'); ?>">
						
						  <div class="embed-container">
						  <a data-id="downloadForm<?php the_field('testimonial_id'); ?>" data-src="<?php the_field('video_link_'); ?>" class="closep" onclick="closepop<?php the_field('testimonial_id'); ?>()" style="cursor: pointer;"><i class="fa fa-times" aria-hidden="true"></i></a>
								<?php
							if( has_term( 'video', 'testimonial-type') ) 
						    { 
						    ?>
							<div class="ct-cli"><iframe src="<?php the_field('video_link_'); ?>" frameborder="0"></iframe></div>
							<?php
							}
							?>  
							
							
							<?php
							if( has_term( 'content', 'testimonial-type') ) 
						    { 
						    ?>
							<div class="exd-content">
							<h3 class="tboxtitle"><?php echo strip_tags(substr(get_the_title(),0,90)); ?></h3>
						<p class="cl-position"><?php the_field('position'); ?></p>
						<div class="testimony-content1"><?php the_content(); ?></div>
						</div>
							<?php
							}
							?>  							
							
						</div>
							
						</div>
							
						</div>
						</div>	
						
						

					
			
			
		<?php
       
		$items++; 
    endwhile;
	if($items==0)
	{
		?>
		<div class="col-12 text-center">No items found.</div>
		<?php
	}
	?>
	
	
</div>
<!-- Download form -->


	
	<div class="row">
	<div class="col-md-12 paginations text-right">
	<?php
	$total_pages = $loop->max_num_pages;
	//$total_pages = $items;
	//echo $items;
	
    if ($total_pages > 1){

        $current_page = max(1, get_query_var('paged'));
	
        echo paginate_links(array(
            /*'base' => get_pagenum_link(1) . '%_%',*/
            'format' => '/page/%#%',
            'current' => $current_page,
            'total' => $total_pages,
            'prev_text'    => __('« prev'),
            'next_text'    => __('next »'),
        ));
    }    
	?>
	</div>
	<?php

    wp_reset_query();

	
?>

</div>
</div>
</section>

	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('testimony-list', 'custom_shortcode_func');

/* End testimonial Shortcode */


/* Job Opening For India Skillate */
function custom_shortcode_func_in() {
	ob_start();
	?>
<?php
$curl = curl_init();
							
							curl_setopt_array($curl, array(
							  #CURLOPT_URL => 'https://{{subdomain}}.skillate.com/api/postings?title=&department&offset=0&limit=10&location&minExp=1&maxExp=4',
							  CURLOPT_URL => 'https://zycus.skillate.com/api/postings?offset=0&limit=500&orderBy=ASC',
							  CURLOPT_RETURNTRANSFER => true,
							  CURLOPT_ENCODING => '',
							  CURLOPT_MAXREDIRS => 10,
							  CURLOPT_TIMEOUT => 0,
							  CURLOPT_FOLLOWLOCATION => true,
							  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							  CURLOPT_CUSTOMREQUEST => 'GET',
							)); 
							
							$response = curl_exec($curl);
							
							curl_close($curl);
							// echo '<pre>';
							$responseArr = json_decode($response,true);
							
							//print_r($responseArr['content']);
							$responseArrF = $responseArr['content'];
							/* print_r($responseArrF);
							exit();*/
							$countryArray = array();
							$jobCount = 0;
							$i = 0;
							foreach($responseArrF as $responseVal){
								$country = $responseVal['office']['country'];
                                if( $country == 'India'){
								 $countryArray['India'][$i] = $responseVal; 
                                }    
							  $i++;  
							}							
							
							//$jobCount = count($countryArray['India']);
							//$jobCount = count($countryArray['India']);
							$jobCount = is_array($countryArray['India']) ? count($countryArray['India']) : 0 ; 
							
							//echo "<pre>";
							//print_r($countryArray);
							//exit(); 
							//$i=0;
                        ?> 
                        
                        <!-- WIDGET CODE START HERE -->
                        <div class="container">
                        <div class="wrapper">
                        <div class="customcareer">
                        
                        <?php if($jobCount==0){ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        		<div id="" style="overflow:auto; min-height:100px; max-height:600px;"><p style="text-align:center;">We don’t have a position open. Email your resume to <a href="mailto:careers@zycus.com">careers@zycus.com</a> to be considered for new positions in the future. <br>Follow Zycus Careers to stay updated.</p></div>
                        </div>
                        </div>
						<?php }else{ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        
                            <div id="" style="overflow:auto; min-height:100px; max-height:600px;">                            
                                <ul class="main-jobbox">
                                   <?php foreach($countryArray['India'] as $countryValue){ ?>
                                     <li class="jobbox-item">
                                     <h3 class="jobbox-title"><a href="<?php echo $countryValue['link'];?>" target="_blank"><?php echo $countryValue['title'];?></a></h3>
                                     <ul class="jobbox-info list-styled org-list mk">
                                       <!-- <li class="whr-code" style="display: none;"><span>Code:</span> DG-34-.net</li>-->
                                        <li class="jobbox-dept"><span>Department:</span> <?php echo $countryValue['department'] ?></li>
                                        <li class="jobbox-location"><span>Location:</span> <?php echo $countryValue['location'];?></li>
                                        <?php /*?><li class="whr-date" ><span>Creation date:</span> 
                                            <?php echo date("Y-m-d", $countryValue['updated_on']/1000);?> 
                                         </li><?php */?>
                                     </ul>
                                </li>
                                   <?php } ?>
                                </ul>
                            </div>                        
                        </div>                        
                        
                        </div>
                        
                        <?php } ?>
                        
                        
                        </div>
                        </div>
                        </div>
<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('job-opening-india', 'custom_shortcode_func_in');

/* End Job Opening For India Skillate */
/* End testimonial Shortcode */


/* Job Opening For us Skillate */
function custom_shortcode_func_us() {
	ob_start();
	?>
<?php
$curl = curl_init();
							
							curl_setopt_array($curl, array(
							  #CURLOPT_URL => 'https://{{subdomain}}.skillate.com/api/postings?title=&department&offset=0&limit=10&location&minExp=1&maxExp=4',
							  CURLOPT_URL => 'https://zycus.skillate.com/api/postings?offset=0&limit=500&orderBy=ASC',
							  CURLOPT_RETURNTRANSFER => true,
							  CURLOPT_ENCODING => '',
							  CURLOPT_MAXREDIRS => 10,
							  CURLOPT_TIMEOUT => 0,
							  CURLOPT_FOLLOWLOCATION => true,
							  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							  CURLOPT_CUSTOMREQUEST => 'GET',
							)); 
							
							$response = curl_exec($curl);
							
							curl_close($curl);
							// echo '<pre>';
							$responseArr = json_decode($response,true);
							
							//print_r($responseArr['content']);
							$responseArrF = $responseArr['content'];
							/* print_r($responseArrF);
							exit();*/
							$countryArray = array();
							$jobCount = 0;
							$i = 0;
							foreach($responseArrF as $responseVal){
								$country = $responseVal['office']['country'];
                                if( $country == 'USA'){
								 $countryArray['USA'][$i] = $responseVal; 
                                }    
							  $i++;  
							}							
							
							//$jobCount = count($countryArray['India']);
							//$jobCount = count($countryArray['USA']);
							$jobCount = is_array($countryArray['USA']) ? count($countryArray['USA']) : 0 ; 
							
							//echo "<pre>";
							//print_r($countryArray);
							//exit(); 
							//$i=0;
                        ?> 
                        
                        <!-- WIDGET CODE START HERE -->
                        <div class="container">
                        <div class="wrapper">
                        <div class="customcareer">
                        
                        <?php if($jobCount==0){ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        		<div id="" style="overflow:auto; min-height:100px; max-height:600px;"><p style="text-align:center;">We don’t have a position open. Email your resume to <a href="mailto:careers@zycus.com">careers@zycus.com</a> to be considered for new positions in the future. <br>Follow Zycus Careers to stay updated.</p></div>
                        </div>
                        </div>
						<?php }else{ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        
                            <div id="" style="overflow:auto; min-height:100px; max-height:600px;">                            
                                <ul class="main-jobbox">
                                   <?php foreach($countryArray['USA'] as $countryValue){ ?>
                                     <li class="jobbox-item">
                                     <h3 class="jobbox-title"><a href="<?php echo $countryValue['link'];?>" target="_blank"><?php echo $countryValue['title'];?></a></h3>
                                     <ul class="jobbox-info list-styled org-list mk">
                                       <!-- <li class="whr-code" style="display: none;"><span>Code:</span> DG-34-.net</li>-->
                                        <li class="jobbox-dept"><span>Department:</span> <?php echo $countryValue['department'] ?></li>
                                        <li class="jobbox-location"><span>Location:</span> <?php echo $countryValue['location'];?></li>
                                        <?php /*?><li class="whr-date" ><span>Creation date:</span> 
                                            <?php echo date("Y-m-d", $countryValue['updated_on']/1000);?> 
                                         </li><?php */?>
                                     </ul>
                                </li>
                                   <?php } ?>
                                </ul>
                            </div>                        
                        </div>                        
                        
                        </div>
                        
                        <?php } ?>
                        
                        
                        </div>
                        </div>
                        </div>
<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('job-opening-us', 'custom_shortcode_func_us');

/* End Job Opening For us Skillate */

/* Job Opening For EUROPE Skillate */
function custom_shortcode_func_europe() {
	ob_start();
	?>
<?php
                        
							$curl = curl_init();
							
							curl_setopt_array($curl, array(
							  #CURLOPT_URL => 'https://{{subdomain}}.skillate.com/api/postings?title=&department&offset=0&limit=10&location&minExp=1&maxExp=4',
							  CURLOPT_URL => 'https://zycus.skillate.com/api/postings?offset=0&limit=500&orderBy=ASC',
							  CURLOPT_RETURNTRANSFER => true,
							  CURLOPT_ENCODING => '',
							  CURLOPT_MAXREDIRS => 10,
							  CURLOPT_TIMEOUT => 0,
							  CURLOPT_FOLLOWLOCATION => true,
							  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							  CURLOPT_CUSTOMREQUEST => 'GET',
							)); 
							
							$response = curl_exec($curl);
							
							curl_close($curl);
							// echo '<pre>';
							$responseArr = json_decode($response,true);
							
							//print_r($responseArr['content']);
							$responseArrF = $responseArr['content'];
							/* print_r($responseArrF);
							exit();*/
							
							$jobCount = 0;
							
                           $europeRegionArr = array("Russia","Ukraine","France","Spain","Sweden","Norway","Germany","Finland","Poland","Italy","United Kingdom","Romania","Belarus","Greece","Bulgaria","Iceland","Hungary","Portugal","Austria","Australia","Czech Republic","Serbia","Ireland","Lithuania","Latvia","Croatia","Bosnia and Herzegovina","Slovakia","Estonia","Denmark","Switzerland","Netherlands","Moldova","Belgium","Armenia","Albania","North Macedonia","Turkey","Slovenia","Montenegro","Kosovo","Azerbaijan","Cyprus","Luxembourg","Georgia","Andorra","Malta","Liechtenstein","San Marino","Monaco","Holy See");
							
							$countryArray = array();
							//$countryArray = (array) null;
							$i = 0;
							foreach($responseArrF as $responseVal){
								$country = $responseVal['office']['country'];
                                 if(in_array($country,$europeRegionArr)){
								    $countryArray['europe'][$i] = $responseVal; 
                                 }
							  $i++;  
							}							
							
							//$jobCount = count($countryArray['India']);
							//$jobCount = count($countryArray['europe']);
							$jobCount = is_array($countryArray['europe']) ? count($countryArray['europe']) : 0 ; 
							
							//echo "<pre>";
							//print_r($countryArray);
							//exit(); 
							//$i=0;
                        ?> 
                        
                        <!-- WIDGET CODE START HERE -->
                        <div class="container">
                        <div class="wrapper">
                        <div class="customcareer">
                        
                        <?php if($jobCount==0){ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        		<div id="" style="overflow:auto; min-height:100px; max-height:600px;"><p style="text-align:center;">We don’t have a position open. Email your resume to <a href="mailto:careers@zycus.com">careers@zycus.com</a> to be considered for new positions in the future. <br>Follow Zycus Careers to stay updated.</p></div>
                        </div>
                        </div>
						<?php }else{ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        
                            <div id="" style="overflow:auto; min-height:100px; max-height:600px;">                            
                                <ul class="main-jobbox">
                                   <?php foreach($countryArray['europe'] as $countryValue){ ?>
                                     <li class="jobbox-item">
                                     <h3 class="jobbox-title"><a href="<?php echo $countryValue['link'];?>" target="_blank"><?php echo $countryValue['title'];?></a></h3>
                                     <ul class="jobbox-info list-styled org-list mk">
                                       <!-- <li class="whr-code" style="display: none;"><span>Code:</span> DG-34-.net</li>-->
                                        <li class="jobbox-dept"><span>Department:</span> <?php echo $countryValue['department'] ?></li>
                                        <li class="jobbox-location"><span>Location:</span> <?php echo $countryValue['location'];?></li>
                                        <?php /*?><li class="whr-date" ><span>Creation date:</span> 
                                            <?php echo date("Y-m-d", $countryValue['updated_on']/1000);?> 
                                         </li><?php */?>
                                     </ul>
                                </li>
                                   <?php } ?>
                                </ul>
                            </div>                        
                        </div>                        
                        
                        </div>
                        
                        <?php } ?>
                        
                        
                        </div>
                        </div>
                        </div>
<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('job-opening-europe', 'custom_shortcode_func_europe');

/* End Job Opening For EUROPE Skillate */

/* Job Opening For APAC Skillate */
function custom_shortcode_func_apac() {
	ob_start();
	?>
                <?php
                        
							$curl = curl_init();
							
							curl_setopt_array($curl, array(
							  #CURLOPT_URL => 'https://{{subdomain}}.skillate.com/api/postings?title=&department&offset=0&limit=10&location&minExp=1&maxExp=4',
							  CURLOPT_URL => 'https://zycus.skillate.com/api/postings?offset=0&limit=500&orderBy=ASC',
							  CURLOPT_RETURNTRANSFER => true,
							  CURLOPT_ENCODING => '',
							  CURLOPT_MAXREDIRS => 10,
							  CURLOPT_TIMEOUT => 0,
							  CURLOPT_FOLLOWLOCATION => true,
							  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							  CURLOPT_CUSTOMREQUEST => 'GET',
							)); 
							
							$response = curl_exec($curl);
							
							curl_close($curl);
							// echo '<pre>';
							$responseArr = json_decode($response,true);
							
							//print_r($responseArr['content']);
							$responseArrF = $responseArr['content'];
							/* print_r($responseArrF);
							exit();*/
                            $apacRegionArr = array("China","Japan","Mongolia","Korea","Taiwan","Afghanistan","Bangladesh","Bhutan","British Indian Ocean Territory","Maldives","Nepal","Pakistan","Sri Lanka","Brunei Darussalam","Cambodia","Christmas Island","Cocos (Keeling) Islands","Indonesia","Lao","Malaysia","Myanmar","Philippines","Singapore","Thailand","Vietnam","Timor-Leste","Australia","New Zealand","Fiji","New Caledonia","Papua New Guinea","Soloman Islands","Vanuatu","Guam","Kiribati","Marshall Islands","Micronesia","Nauru","Northern Mariana Islands","Palau","American Samoa","Cook Islands","French Polynesia","Niue","Norfolk Island","Pitairn","Samoa","Tokelau","Tonga","Tuvalu","Wallis and Futuna");
							$countryArray = array();
							$jobCount = 0;
							$i = 0;
							foreach($responseArrF as $responseVal){
								$country = $responseVal['office']['country'];
                                 if(in_array($country,$apacRegionArr)){
								    $countryArray['apac'][$i] = $responseVal; 
                                 }
							  $i++;  
							}							
							
							//$jobCount = count($countryArray['India']);
							//$jobCount = count($countryArray['apac']);
							$jobCount = is_array($countryArray['europe']) ? count($countryArray['europe']) : 0 ; 
							
							//echo "<pre>";
							//print_r($countryArray);
							//exit(); 
							//$i=0;
                        ?> 
                        
                        <!-- WIDGET CODE START HERE -->
                        <div class="container">
                        <div class="wrapper">
                        <div class="customcareer">
                        
                        <?php if($jobCount==0){ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        		<div id="" style="overflow:auto; min-height:100px; max-height:600px;"><p style="text-align:center;">We don’t have a position open. Email your resume to <a href="mailto:careers@zycus.com">careers@zycus.com</a> to be considered for new positions in the future. <br>Follow Zycus Careers to stay updated.</p></div>
                        </div>
                        </div>
						<?php }else{ ?>
                        <div class="row">
                        <div class="col-xs-12 -no-padding">
                        
                            <div id="" style="overflow:auto; min-height:100px; max-height:600px;">                            
                                <ul class="main-jobbox">
                                   <?php foreach($countryArray['apac'] as $countryValue){ ?>
                                     <li class="jobbox-item">
                                     <h3 class="jobbox-title"><a href="<?php echo $countryValue['link'];?>" target="_blank"><?php echo $countryValue['title'];?></a></h3>
                                     <ul class="jobbox-info list-styled org-list mk">
                                       <!-- <li class="whr-code" style="display: none;"><span>Code:</span> DG-34-.net</li>-->
                                        <li class="jobbox-dept"><span>Department:</span> <?php echo $countryValue['department'] ?></li>
                                        <li class="jobbox-location"><span>Location:</span> <?php echo $countryValue['location'];?></li>
                                        <?php /*?><li class="whr-date" ><span>Creation date:</span> 
                                            <?php echo date("Y-m-d", $countryValue['updated_on']/1000);?> 
                                         </li><?php */?>
                                     </ul>
                                </li>
                                   <?php } ?>
                                </ul>
                            </div>                        
                        </div>                        
                        
                        </div>
                        
                        <?php } ?>
                        
                        
                        </div>
                        </div>
                        </div>
<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('job-opening-apac', 'custom_shortcode_func_apac');

/* End Job Opening For APAC Skillate */


/* Gravity for Email Validation */
/*add_filter( 'gform_field_validation', function ( $result, $value, $form, $field ) {
    if ( $field->get_input_type() === 'email' && $result['is_valid'] ) {
		$emailAddress = $_POST["input_16"];
		$curl = curl_init();
		$headerAPIKey = array();
		$headerAPIKey[]  = 'Content-Type: application/json';
		$headerAPIKey[] = "X-API-KEY:e49f88a575f2a70e3ae084a35dc26105ff2009a8";						
		curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://api.everest.validity.com/api/2.0/validation/addresses/'.$emailAddress,
			CURLOPT_HTTPHEADER => $headerAPIKey,
			#CURLOPT_HEADER => 1,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
		)); 
		$response = curl_exec($curl); 	
		curl_close($curl);
		$responseArr = json_decode($response,true);
		if($responseArr['results']['status'] != 'valid'){
			$result['is_valid'] = false;
            $result['message']  = 'Email is invalid';
		}
    }
    return $result;
}, 10, 4 );*/

/* End gravity form email validation /


/* Header serch shortcode */
function custom_shortcode_srch() {
	ob_start();
	?>
<div>
	<i class="fa fa-search" id="input_searchBox" style="cursor:pointer;"></i>
<script type = "text/javascript">
	var ss360Config = {
		siteId: "www.zycus.com_2",
		showResultLink: true,
		showErrors: false,
		allowCookies: true, // whether to allow the javascript to set cookies
		layout: {
			navigation: {
				position: 'top', // navigation "top", "left", or "none"
				type: 'scroll', // the navigation layout 'scroll' or 'tabs', for more then 6 (position: 'top') or 10 (position: 'left') content groups the 'scroll' navigation will be used
				tabSpacingPx: 5, // spacing between tabs
				borderRadiusPx: 3, // tab border radius
				tabTitle: 'Found #COUNT# #NAME# for \'#QUERY#\'', // e.g. 'Found 43 Recipes for "curry"'
				showGroupResultCount: true // whether to show the count of results in specific content group in the navigation
			},
			mobile: { // below 992px
				type: 'list', // can be either "grid" or "list", default: "list"
				showImages: true, // whether to show images in search result, default: true
				showSnippet: true, // whether to show text snippet in search result, default: true
				showTitle: true, // whether to show title in search result, default: true
				showDataPoints: true, // whether to show data points in search result, default: true
				showUrl: false, // whether to show link in search result, default: false
				gridColsMd: 2, // grid layout column count for devices between 768px and 991px, default: 2
				gridColsSm: 1 // grid layout column count for devices below 768px, default: 1
			},
			/* Show everything on desktop resolutions (those are also the defaults, so you don't need this part) */
			desktop: { //992 px and larger
				type: 'grid', // can be either "grid" or "list", default: "list"
				showImages: true, // whether to show images in search result, default: true
				showSnippet: true, // whether to show text snippet in search result, default: true
				showTitle: true, // whether to show title in search result, default: true
				showDataPoints: true, // whether to show data points in search result, default: true
				showUrl: false, // whether to show link in search result, default: false
				gridColsXl: 4, // grid layout column count for devices larger than 1200px, default: 4
				gridColsLg: 3 // grid layout column count for devices between 992px and 1199px, default: 3
			}
		},
		suggestions: {
			show: true, // whether to show search suggestions
			maxQuerySuggestions: 3, // the maximum number of query suggestions
			querySuggestionHeadline: undefined, // the headline of the query suggestions, leave blank if no headline should be shown
			emptyQuerySuggestions: undefined,
			showImages: true, // show images in search suggestions
			num: 6, // the maximum number of search suggestions to be shown
			minChars: 3, // minimum number of characters before the suggestions shows, default: 3,
			maxWidth: 'auto', // the maximum width of the suggest box, default: as wide as the input box, at least 275px
			throttleTime: 300, // the number of milliseconds before the suggest is triggered after finished input, default: 300ms
			extraHtml: undefined, // extra HTML code that is shown in each search suggest, you can even show values of datapoints here,
			highlight: true // whether matched words should be highlighted, default: true
		},
		style: {
			themeColor: "#1C5D7D",
			suggestions: undefined,
			defaultCss: true, // whether to include the default CSS,
			searchBox: undefined,
			loaderType: 'circle', // can be "cirle" or "square"
			animationSpeed: 250 // speed of the animations in milliseconds
		},
		searchBox: {
			placeholder: "Please enter search text",
			autofocus: false, // if true, the search box will get focus after initialization
			selector: "#input_searchBox",
			searchButton: undefined, // CSS selector of search buttons
			focusLayer: false // if true, a layer will be shown when the user focuses on the search input
		},
		results: {
			/* Fullscreen configuration */
			// {trigger: '#ss360-search-trigger', caption: 'Search this site'}, trigger is the CSS selector to the element that starts the search full screen overlay and searchCaption the caption on the full screen search page
			fullScreenConfig: {
				trigger: "#input_searchBox",
				caption: ""
			},
			/* End of fullscreen configuration */
			caption: "Search results for your query #QUERY#",
			group: true, // whether results should be grouped if content groups are available
			filters: undefined,
			num: 96, // the maximum number of search results to be shown
			highlightQueryTerms: true, // whether to highlight the query terms in search results
			moreResultsButton: "Show more results", // HTML for the more results button, all results will be shown if this is null
			noResultsText: 'Sorry, we have not found any matches for your query.', // the text to show when there are no results
			queryCorrectionText: 'Did you mean "#CORRECTION#"?',
			searchQueryParamName: 'search', // the name of the search query parameter
			linksOpenNewTab: false, // should clicking on the result links open a new tab/window?
			showSearchBoxLayover: true, //whether to show search box in search result layover
			moreResultsPagingSize: 4, // the number of new results to show each time the more results button is pressed (max: 24)
			orderByRelevanceText: "Relevance", // the text to be shown in order select box to describe 'order by relevance' option
			redirectOnSingle: false // whether to redirect instead of showing a single search result

		},
		tracking: {
			providers: [], // how to track, supported values: 'GA' (Google Analytics), 'GTM' (Google Tag Manager)
			searchCallback: undefined, // callback before SERP is reported, SERP events aren't reported if this returns false, you'll get the query as the parameter for the callback
			enhanced: false
		},
		voiceSearch: {
			enabled: true, // whether to enable voice search for supported browsers (an microphone icon will be added to your search field if Speech Recognition API is supported)
			lang: 'en-US' // the input language (BCP 47 language tag)
		}

	}; 
	</script>

<script type = "text/javascript"
src = "https://cdn.sitesearch360.com/v13/sitesearch360-v13.min.js"
defer > </script>
</div>

	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('searchnew', 'custom_shortcode_srch');


/* KH Custom breadcrumb */
function custom_shortcode_khb1() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/analyst-report'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('analyst-report', 'custom_shortcode_khb1');

function custom_shortcode_khb2() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/ebooks'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('ebooks', 'custom_shortcode_khb2');

function custom_shortcode_khb3() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/on-demand-webinar'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('on-demand-webinar', 'custom_shortcode_khb3');


function custom_shortcode_khb4() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/p2p-integration'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('p2p-integration', 'custom_shortcode_khb4');
function custom_shortcode_khb5() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/podcast'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('podcast', 'custom_shortcode_khb5');

function custom_shortcode_khb6() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/research-report'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('research-report', 'custom_shortcode_khb6');

function custom_shortcode_khb7() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/technical-documentation'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('technical-documentation', 'custom_shortcode_khb7');

function custom_shortcode_khb8() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/whitepapers'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('whitepapers', 'custom_shortcode_khb8');

function custom_shortcode_khb9() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('knowledge-hub'); ?>">Knowledge Hub</a> / <a href="<?php echo site_url('knowledge-hub/pro-talks'); ?>"><?php echo the_field('kh_type'); ?></a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('pro-talks', 'custom_shortcode_khb9');


function custom_shortcode_khb10() {
	ob_start();
	?>
<div>
	<p>
		<a href="<?php echo site_url(); ?>">Home</a> / <a href="<?php echo site_url('customers'); ?>">Customers</a> / <a href="<?php echo site_url('customers/success-story'); ?>">Success Stories</a>
	</p>
</div>
	
	


	<?php

	$output = ob_get_clean();
    return $output;
}
add_shortcode('success-story', 'custom_shortcode_khb10');


/* Gravity Form validation */
add_filter( 'gform_field_validation', function( $result, $value, $form, $field ) {
	$pattern = "/^[a-zA-Z0-9 ]*$/"; // note the space before the closing brace
	if ( strpos( $field->cssClass, 'fdval_s' ) !== false && ! preg_match( $pattern, $value ) ) {
		$result['is_valid'] = false;
		$result['message'] = 'Error: You are not allowed to use special characters';
	}
	return $result;
}, 10, 4 );
/*add_filter( 'gform_field_validation', function( $result, $value, $form, $field ) {

   if ( strpos( $field->cssClass, 'require_alpha_num' ) !== false && ! ctype_alnum( $value ) ) {

      $result['is_valid'] = false;
      $result['message'] = 'Error: You are not allowed to use special characters';

   }

   return $result;

}, 10, 4 );*/

add_filter( 'gform_field_validation', function ( $result, $value, $form, $field ) {
    if ( 'name' === $field->type && $field->isRequired ) {
        GFCommon::log_debug( __METHOD__ . '(): Running.' );
        // Input values.
        $prefix = rgar( $value, $field->id . '.2' );
        $first  = rgar( $value, $field->id . '.3' );
        $middle = rgar( $value, $field->id . '.4' );
        $last   = rgar( $value, $field->id . '.6' );
        $suffix = rgar( $value, $field->id . '.8' );
 
        $name_field = array( '2' => $prefix, '3' => $first, '4' => $middle, '6' => $last, '8' => $suffix );
 
        foreach ( $name_field as $input_number => $input_value ) {
            if ( empty( $input_value ) && ! $field->get_input_property( $input_number, 'isHidden' ) ) {
                $field->set_input_validation_state( $input_number, false ); // Only for Gravity Forms 2.5.10 or higher.
                $result['is_valid'] = false;
                $result['message']  = empty( $field->errorMessage ) ? __( 'This field is required. Please enter a complete name.', 'gravityforms' ) : $field->errorMessage;
                GFCommon::log_debug( __METHOD__ . "(): Empty input: {$field->id}.{$input_number}" );
            }
        }
    }
    GFCommon::log_debug( __METHOD__ . '(): Returning validation result.' );
    return $result;
}, 10, 4 );

add_filter( 'gform_field_validation', 'validate_phone', 10, 4 );
function validate_phone( $result, $value, $form, $field ) {
    $pattern = "/^[+a-zA-Z0-9 ]*$/";
    if ( $field->type == 'phone' && $field->phoneFormat != 'standard' && ! preg_match( $pattern, $value ) && $value != '' ) {
        $result['is_valid'] = false;
        $result['message']  = 'Please enter a valid phone number';
    }
  
    return $result;
}
/* Custom Taxonomy */


/* Custom taxonomy */
function itsme_disable_feed() {
 wp_die( __( 'No feed available, please visit the <a href="'. esc_url( home_url( '/' ) ) .'">homepage</a>!' ) );
}

add_action('do_feed', 'itsme_disable_feed', 1);
add_action('do_feed_rdf', 'itsme_disable_feed', 1);
add_action('do_feed_rss', 'itsme_disable_feed', 1);
add_action('do_feed_rss2', 'itsme_disable_feed', 1);
add_action('do_feed_atom', 'itsme_disable_feed', 1);
add_action('do_feed_rss2_comments', 'itsme_disable_feed', 1);
add_action('do_feed_atom_comments', 'itsme_disable_feed', 1);
remove_action('wp_head', 'feed_links', 2 );
remove_action('wp_head', 'feed_links_extra', 3 );

/**
 * Allows theme developers to change the OpenGraph type of the page.
 *
 * @param string $type The OpenGraph type string.
 */

add_filter( 'rank_math/opengraph/type', function( $type ) {

	return $type;

});