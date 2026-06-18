<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
class CAF_init_pro
{
    const post_type = 'caf_posts';
    public function __construct()
    {
        add_action('init', array($this, 'register_caf_post_type'),100);
    }

    public function register_caf_post_type()
    {
        register_post_type(self::post_type, array(
            'labels' => array(
                'name' => __('Category Filter', 'category-ajax-filter-pro'),
                'singular_name' => __('Category Filter', 'category-ajax-filter-pro'),
            ),
            'public' => false,
            'hierarchical' => false,
            'exclude_from_search' => true,
            'show_ui' => current_user_can('manage_options') ? true : false,
            'show_in_admin_bar' => false,
            'menu_position' => 7,
            //'menu_icon'     => TC_CAF_PRO_URL.'admin/images/tp icon CAF.svg',
            'menu_icon' => 'dashicons-layout',
            'rewrite' => false,
            'query_var' => false,
            'supports' => array(
                'title',
            ),
        ));
    }
}

class CAF_Embed_Admin_Css_Js_pro
{
    public function __construct()
    {
        add_action('admin_enqueue_scripts', array($this, 'tc_caf_embedCssJs'));
    }
    public function tc_caf_embedCssJs()
    {
        global $post_type;
        //var_dump($post_type);
        wp_enqueue_style('tc_caf-custom-admin-font-style', TC_CAF_PRO_URL . 'admin/css/custom-font.css');
        if ($post_type == "caf_posts") {
            wp_enqueue_style('tc_caf-custom-admin-style', TC_CAF_PRO_URL . 'admin/css/custom.min.css');
            wp_enqueue_style('tc_caf-font-awesome-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/font-awesome.min.css');
            wp_enqueue_style('tc_caf-bootstrap-toggle-style', TC_CAF_PRO_URL . 'admin/css/bootstrap-toggle.css');
            wp_enqueue_script('tc-caf-bootstrap-toggle-script', TC_CAF_PRO_URL . 'admin/js/bootstrap-toggle.js', array('jquery'));
            wp_enqueue_script('tc_caf-script', TC_CAF_PRO_URL . 'assets/bootstrap-4.5.3-dist/js/bootstrap.min.js', array('jquery'));
            if (!isset($_REQUEST['builder'])) {
                wp_enqueue_style('tc_caf-bootstrap-admin-style', TC_CAF_PRO_URL . 'assets/bootstrap-4.5.3-dist/css/bootstrap.min.css');
            } else {
                
               // wp_deregister_style('admin-bar'); // Admin bar CSS
                //wp_deregister_style('wp-admin');  // Admin panel CSS
               // wp_deregister_style('buttons');   // Button styles
            // wp_deregister_style('dashicons'); // Dashicons
                //wp_deregister_style('forms');     // Form elements
                //wp_deregister_style('l10n');      // Localization CSS
                //wp_deregister_style('media');     // Media styles
            }
            // wp_enqueue_style('wp-color-picker');
            // wp_enqueue_script('wp-color-picker');
            // wp_enqueue_script('tc-caf-script', TC_CAF_PRO_URL . 'admin/js/custom.js', array('jquery'));
            //wp_enqueue_style( 'wp-color-picker' );
            // wp_localize_script('tc-caf-script', 'tc_caf_ajax', array('ajax_url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('tc_caf_ajax_nonce')));
        }
    }
}

class CAF_Meta_Boxes_pro
{
    public function __construct()
    {
        add_action('add_meta_boxes', array($this, 'add_post_metabox'));
    }

    public function add_post_metabox()
    {
        $caf_pro_class = new TC_CAF_PRO();
        if ($caf_pro_class->check_license() == 'Activated') {
            add_meta_box('caf_top_meta_box', __('Settings', 'category-ajax-filter-pro'), array($this, 'caf_top_meta_box'), 'caf_posts', 'normal', 'core' /*,array()*/);
            add_meta_box('caf_side_meta_box_pro', __('CAF Announcements', 'category-ajax-filter-pro'), 'caf_side_meta_box_pro', 'caf_posts', 'side', 'core' /*,array()*/);
        } else {
            add_meta_box('caf_top_meta_box', __('Settings', 'category-ajax-filter-pro'), array($this, 'caf_top_meta_box_license'), 'caf_posts', 'normal', 'core' /*,array()*/);
        }
    }

    public function caf_top_meta_box_license()
    {
        echo "<div class='license_meta_box_error'>The Category Ajax Filter PRO Plugin Requires To Activate The License. Please Activate The License <a href='edit.php?post_type=caf_posts&page=category-ajax-filter-pro'>Here</a> And Enjoy The Features.</div>";
    }
    public function caf_top_meta_box()
    {
        global $post;
        $cl = 'free';
        if (get_post_meta($post->ID, 'caf_enhance', true) == 1) {
            $cl = 'enhanced';
        }
?>
        <div class="manage-top-logo-helper">
            <div class="logo-helper">
                <img src="<?php echo esc_html(TC_CAF_PRO_URL, 'category-ajax-filter-pro'); ?>/admin/images/full-logo-old.png">
            </div>
            <div class="manage-top-dash general-tab new-tab"><span class="dashicons dashicons-admin-tools"></span><span class='text'>
                    <?php echo esc_html_e('General Settings', 'category-ajax-filter-pro'); ?>
                </span>
                <a href='<?php echo esc_url('https://trustyplugins.com', 'category-ajax-filter-pro'); ?>' target="_blank">
                    <i class="fa fa-info-circle" aria-hidden="true"></i>
                    <?php echo esc_html_e('Documentation', 'category-ajax-filter-pro'); ?> </a>
            </div>
        </div>
        <div id="maintain-sidebar" class="<?php printf('%s', esc_html($cl, 'category-ajax-filter-pro')); ?>">

            <!-- Nav tabs -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item general-caf-li" role="presentation">
                    <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab" aria-controls="general-tab" aria-selected="true">
                        <?php echo esc_html_e('General', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Post Type, Categories', 'category-ajax-filter-pro'); ?> </span>
                        <span class="dashicons dashicons-admin-tools"></span></a>
                </li>
                <li class="nav-item layout-caf-li" role="presentation">
                    <a class="nav-link" id="layouts-tab" data-toggle="tab" href="#layoutstab" role="tab" aria-controls="layouts-tab" aria-selected="false">
                        <?php echo esc_html_e('Layouts', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Post Layout, Filter Layout', 'category-ajax-filter-pro'); ?></span>
                        <span class="dashicons dashicons-grid-view"></span></a>
                </li>
                <li class="nav-item app-caf-li" role="presentation">
                    <a class="nav-link" id="appearance-tab" data-toggle="tab" href="#appearance" role="tab" aria-controls="appearance-tab" aria-selected="false">
                        <?php echo esc_html_e('Appearance', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Post Layout, Filter Layout', 'category-ajax-filter-pro'); ?></span>
                        <span class="dashicons dashicons-visibility"></span></a>
                </li>
                <li class="nav-item typo-caf-li" role="presentation">
                    <a class="nav-link" id="typography-tab" data-toggle="tab" href="#typography" role="tab" aria-controls="typography-tab" aria-selected="false">
                        <?php echo esc_html_e('Typography', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Title, Description Fonts', 'category-ajax-filter-pro'); ?></span>
                        <span class="dashicons dashicons-editor-spellcheck"></span></a>
                </li>
                <li class="nav-item adv-caf-li" role="presentation">
                    <a class="nav-link" id="advanced-tab" data-toggle="tab" href="#advanced" role="tab" aria-controls="advanced-tab" aria-selected="false">
                        <?php echo esc_html_e('Advanced', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Add Extra Classes to Post', 'category-ajax-filter-pro'); ?></span>
                        <span class="dashicons dashicons-tag"></span></a>
                </li>
                <li class="nav-item short-caf-li" role="presentation">
                    <a class="nav-link" id="shortcode-tab" data-toggle="tab" href="#shortcode" role="tab" aria-controls="shortcode-tab" aria-selected="false">
                        <?php echo esc_html_e('Shortcode', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Get Your shortcode', 'category-ajax-filter-pro'); ?></span>
                        <span class="dashicons dashicons-shortcode"></span></a>
                </li>
                <li class="nav-item imp-caf-li" role="presentation">
                    <a class="nav-link" id="import-tab" data-toggle="tab" href="#import" role="tab" aria-controls="import-tab" aria-selected="false">
                        <?php echo esc_html_e('Import Layout', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Import Layout from Demo Site', 'category-ajax-filter-pro'); ?></span>
                        <span class="dashicons dashicons-controls-repeat"></span></a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="perform-tab" data-toggle="tab" href="#perform" role="tab" aria-controls="perform-tab" aria-selected="false">
                        <?php echo esc_html_e('Analytics', 'category-ajax-filter-pro'); ?> <br />
                        <span class="info-bt"><?php echo esc_html_e('Check your filter analytics', 'category-ajax-filter-pro'); ?></span>
                        <span class="dashicons dashicons-controls-repeat"></span></a>
                </li>
            </ul>
        </div>
        <!-- Tab panes -->
        <div class="tab-content caf_top_meta_box caf-tab-content <?php printf('%s', esc_html($cl, 'category-ajax-filter-pro')); ?>">
            <?php
            $caf_admin_fliters = new CAF_admin_filters_pro();
            wp_nonce_field(basename(__FILE__), 'caf_post_meta_option');
            include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
            ?>
            <!-- START GENERAL SETTINGS TAB DATA -->
            <?php
            include_once TC_CAF_PRO_PATH . 'admin/tabs/general.php';
            ?>
            <!-- END GENERAL SETTINGS TAB DATA -->
            <!-- START GENERAL SETTINGS TAB DATA -->
            <?php
            include_once TC_CAF_PRO_PATH . 'admin/tabs/layouts.php';
            ?>
            <!-- END GENERAL SETTINGS TAB DATA -->

            <!-- START APPEARANCE SETTINGS TAB DATA -->
            <?php
            include_once TC_CAF_PRO_PATH . 'admin/tabs/appearance.php';
            ?>
            <!-- END APPEARANCE SETTINGS TAB DATA -->
            <!-- START APPEARANCE SETTINGS TAB DATA -->
            <?php
            include_once TC_CAF_PRO_PATH . 'admin/tabs/typography.php';
            ?>
            <!-- END APPEARANCE SETTINGS TAB DATA -->
            <!-- START ADVANCED SETTINGS TAB DATA -->
            <?php
            include_once TC_CAF_PRO_PATH . 'admin/tabs/advanced.php';
            ?>
            <!-- END ADVANCED SETTINGS TAB DATA -->
            <!-- START SHORTCODE TAB DATA -->
            <?php
            include_once TC_CAF_PRO_PATH . 'admin/tabs/shortcode.php';
            ?>
            <!-- END SHORTCODE TAB DATA -->
            <!-- START SHORTCODE TAB DATA -->
            <?php
            include_once TC_CAF_PRO_PATH . 'admin/tabs/import.php';
            ?>
            <?php
            if (class_exists('TC_CAF_PRO')) {
                include_once TC_CAF_PRO_PATH . 'admin/tabs/analytics.php';
            }
            ?>
            <!-- END SHORTCODE TAB DATA -->
        </div>
<?php
    }
}

class CAF_shortcode_pro
{
    public function __construct()
    {
        $this->shortcodes_init();
    }
    public function shortcodes_init()
    {
        include TC_CAF_PRO_PATH . 'includes/functions.php';
        new CAF_shortcode_render_pro();
    }
}

class CAF_admin_filters_pro
{
    public function __construct()
    {
        add_filter('tc_caf_font_family', array($this, 'tc_caf_font_family'), 5, 1);
        add_filter('tc_caf_filter_layouts', array($this, 'tc_caf_filter_layouts'), 5, 1);
        add_filter('tc_caf_post_layouts', array($this, 'tc_caf_post_layouts'), 5, 1);
        add_filter('tc_caf_pagi_type', array($this, 'tc_caf_pagi_type'), 5, 1);
        add_filter('tc_caf_post_animations', array($this, 'tc_caf_post_animations'), 5, 1);
    }
    public function tc_caf_font_family($fonts)
    {
        $fonts = array('OpenSans', 'Roboto Condensed', 'Playfair Display', 'Patua One', 'Jolly Lodger', 'Raleway');
        return $fonts;
    }
    public function tc_caf_filter_layouts($layouts)
    {
        $layouts = array("filter-layout1" => 'Default Filter', "filter-layout2" => 'Dropdown Filter', "filter-layout3" => 'Sidebar Filter');
        return $layouts;
    }
    public function tc_caf_post_layouts($layouts)
    {
        $layouts = array("post-layout1" => 'Simple Blogs', "post-layout2" => 'Boxed Title', "post-layout3" => 'Glossy look', "post-layout4" => 'Simple Full Width');
        return $layouts;
    }
    public function tc_caf_post_animations($animations)
    {
        $animations = array("animate-off" => 'off', "caf-animate-skew1" => "Skew Right");
        return $animations;
    }
    public function tc_caf_pagi_type($ptype)
    {
        $ptype = array("number" => 'number');
        return $ptype;
    }
}

function caf_get_image_sizes_pro($size = '')
{
    $wp_additional_image_sizes = wp_get_additional_image_sizes();
    $sizes = array();
    $get_intermediate_image_sizes = get_intermediate_image_sizes();
    // Create the full array with sizes and crop info
    foreach ($get_intermediate_image_sizes as $_size) {
        if (in_array($_size, array('thumbnail', 'medium', 'large'))) {
            $sizes[$_size]['width'] = get_option($_size . '_size_w');
            $sizes[$_size]['height'] = get_option($_size . '_size_h');
            $sizes[$_size]['crop'] = (bool) get_option($_size . '_crop');
        } elseif (isset($wp_additional_image_sizes[$_size])) {
            $sizes[$_size] = array(
                'width' => $wp_additional_image_sizes[$_size]['width'],
                'height' => $wp_additional_image_sizes[$_size]['height'],
                'crop' => $wp_additional_image_sizes[$_size]['crop'],
            );
        }
    }
    // Get only 1 size if found
    if ($size) {
        if (isset($sizes[$size])) {
            return $sizes[$size];
        } else {
            return false;
        }
    }
    return $sizes;
}

function get_string_between_pro($string, $start, $end)
{
    $string = ' ' . $string;
    $ini = strpos($string, $start);
    if ($ini == 0) {
        return '';
    }

    $ini += strlen($start);
    $len = strpos($string, $end, $ini) - $ini;
    return substr($string, $ini, $len);
}

function setDynamicFilterCssFreePro($id, $handle, $caf_layout, $b, $type)
{
    include TC_CAF_PRO_PATH . 'includes/front-variables.php';
    switch ($caf_layout) {
        case "filter-layout1":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/filter-layout1-css.php";
            break;
        case "filter-layout2":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/filter-layout2-css.php";
            break;
        case "filter-layout3":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/filter-layout3-css.php";
            break;
        case "post-layout1":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout1-css.php";
            break;
        case "post-layout2":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout2-css.php";
            break;
        case "post-layout3":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout3-css.php";
            break;
        case "post-layout4":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout4-css.php";
            break;
    }
}

new CAF_init_pro();
new CAF_Embed_Admin_Css_Js_pro();
new CAF_Meta_Boxes_pro();
new CAF_shortcode_pro();
