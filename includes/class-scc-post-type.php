<?php

/**
 * Custom post type and taxonomy registration
 *
 * @package SimpleCSSSnippets
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * SCC_Post_Type class
 */
class SCC_Post_Type
{

    /**
     * Instance of this class
     *
     * @var SCC_Post_Type
     */
    private static $instance = null;

    /**
     * Get instance
     *
     * @return SCC_Post_Type
     */
    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct()
    {
        add_action('init', array($this, 'register_post_type'));
        add_action('init', array($this, 'register_taxonomy'));
        add_filter('post_updated_messages', array($this, 'updated_messages'));
    }

    /**
     * Register custom post type
     */
    public function register_post_type()
    {
        $labels = array(
            'name'                  => _x('Custom Codes', 'Post type general name', 'simple-css-snippets'),
            'singular_name'         => _x('Custom Code', 'Post type singular name', 'simple-css-snippets'),
            'menu_name'             => _x('Custom Codes', 'Admin Menu text', 'simple-css-snippets'),
            'name_admin_bar'        => _x('Custom Code', 'Add New on Toolbar', 'simple-css-snippets'),
            'add_new'               => __('Add New', 'simple-css-snippets'),
            'add_new_item'          => __('Add New Custom Code', 'simple-css-snippets'),
            'new_item'              => __('New Custom Code', 'simple-css-snippets'),
            'edit_item'             => __('Edit Custom Code', 'simple-css-snippets'),
            'view_item'             => __('View Custom Code', 'simple-css-snippets'),
            'all_items'             => __('All Custom Codes', 'simple-css-snippets'),
            'search_items'          => __('Search Custom Codes', 'simple-css-snippets'),
            'parent_item_colon'     => __('Parent Custom Codes:', 'simple-css-snippets'),
            'not_found'             => __('No custom codes found.', 'simple-css-snippets'),
            'not_found_in_trash'    => __('No custom codes found in Trash.', 'simple-css-snippets'),
            'featured_image'        => _x('Custom Code Featured Image', 'Overrides the "Featured Image" phrase', 'simple-css-snippets'),
            'set_featured_image'    => _x('Set featured image', 'Overrides the "Set featured image" phrase', 'simple-css-snippets'),
            'remove_featured_image' => _x('Remove featured image', 'Overrides the "Remove featured image" phrase', 'simple-css-snippets'),
            'use_featured_image'    => _x('Use as featured image', 'Overrides the "Use as featured image" phrase', 'simple-css-snippets'),
            'archives'              => _x('Custom Code archives', 'The post type archive label', 'simple-css-snippets'),
            'insert_into_item'      => _x('Insert into custom code', 'Overrides the "Insert into post" phrase', 'simple-css-snippets'),
            'uploaded_to_this_item' => _x('Uploaded to this custom code', 'Overrides the "Uploaded to this post" phrase', 'simple-css-snippets'),
            'filter_items_list'     => _x('Filter custom codes list', 'Screen reader text for the filter links', 'simple-css-snippets'),
            'items_list_navigation' => _x('Custom codes list navigation', 'Screen reader text for the pagination', 'simple-css-snippets'),
            'items_list'            => _x('Custom codes list', 'Screen reader text for the items list', 'simple-css-snippets'),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => false,
            'rewrite'            => false,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => null,
            'menu_icon'          => 'dashicons-editor-code',
            'supports'           => array('title'),
            'show_in_rest'       => false,
        );

        register_post_type('simple-custom-code', $args);
    }

    /**
     * Register custom taxonomy
     */
    public function register_taxonomy()
    {
        $labels = array(
            'name'                       => _x('Code Categories', 'Taxonomy General Name', 'simple-css-snippets'),
            'singular_name'              => _x('Code Category', 'Taxonomy Singular Name', 'simple-css-snippets'),
            'menu_name'                  => __('Categories', 'simple-css-snippets'),
            'all_items'                  => __('All Categories', 'simple-css-snippets'),
            'parent_item'                => __('Parent Category', 'simple-css-snippets'),
            'parent_item_colon'          => __('Parent Category:', 'simple-css-snippets'),
            'new_item_name'              => __('New Category Name', 'simple-css-snippets'),
            'add_new_item'               => __('Add New Category', 'simple-css-snippets'),
            'edit_item'                  => __('Edit Category', 'simple-css-snippets'),
            'update_item'                => __('Update Category', 'simple-css-snippets'),
            'view_item'                  => __('View Category', 'simple-css-snippets'),
            'separate_items_with_commas' => __('Separate categories with commas', 'simple-css-snippets'),
            'add_or_remove_items'        => __('Add or remove categories', 'simple-css-snippets'),
            'choose_from_most_used'      => __('Choose from the most used', 'simple-css-snippets'),
            'popular_items'              => __('Popular Categories', 'simple-css-snippets'),
            'search_items'               => __('Search Categories', 'simple-css-snippets'),
            'not_found'                  => __('Not Found', 'simple-css-snippets'),
            'no_terms'                   => __('No categories', 'simple-css-snippets'),
            'items_list'                 => __('Categories list', 'simple-css-snippets'),
            'items_list_navigation'      => __('Categories list navigation', 'simple-css-snippets'),
        );

        $args = array(
            'labels'                     => $labels,
            'hierarchical'               => true,
            'public'                     => false,
            'show_ui'                    => true,
            'show_admin_column'          => true,
            'show_in_nav_menus'          => false,
            'show_tagcloud'              => false,
            'show_in_rest'               => false,
        );

        //register_taxonomy( 'scc_code_category', array( 'simple-custom-code' ), $args );
    }

    /**
     * Custom post updated messages
     *
     * @param array $messages Existing post update messages.
     * @return array Amended post update messages.
     */
    public function updated_messages($messages)
    {
        $post             = get_post();
        $post_type        = get_post_type($post);
        $post_type_object = get_post_type_object($post_type);

        $messages['simple-custom-code'] = array(
            0  => '', // Unused. Messages start at index 1.
            1  => __('Custom code updated.', 'simple-css-snippets'),
            2  => __('Custom field updated.', 'simple-css-snippets'),
            3  => __('Custom field deleted.', 'simple-css-snippets'),
            4  => __('Custom code updated.', 'simple-css-snippets'),
            /* translators: %s: date and time of the revision */
            5  => isset($_GET['revision']) ? sprintf(__('Custom code restored to revision from %s', 'simple-css-snippets'), wp_post_revision_title((int) $_GET['revision'], false)) : false,
            6  => __('Custom code published.', 'simple-css-snippets'),
            7  => __('Custom code saved.', 'simple-css-snippets'),
            8  => __('Custom code submitted.', 'simple-css-snippets'),
            /* translators: %s: date and time of the revision */
            9  => sprintf(__('Custom code scheduled for: <strong>%1$s</strong>.', 'simple-css-snippets'), date_i18n(__('M j, Y @ G:i', 'simple-css-snippets'), strtotime($post->post_date))),
            10 => __('Custom code draft updated.', 'simple-css-snippets')
        );

        return $messages;
    }
}
