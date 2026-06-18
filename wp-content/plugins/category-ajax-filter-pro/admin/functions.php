<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
require_once TC_CAF_PRO_PATH . '/admin/functions-free.php';
class CAF_PRO_admin_filters
{
    public function __construct()
    {
        add_action('admin_enqueue_scripts', array($this, 'tc_caf_pro_embedCssJs'));
        add_filter('tc_caf_font_family', array($this, 'tc_caf_pro_font_family'), 70, 1);
        add_filter('tc_caf_filter_layouts', array($this, 'tc_caf_pro_filter_layouts'), 70, 1);
        add_filter('tc_caf_post_layouts', array($this, 'tc_caf_pro_post_layouts'), 70, 1);
        add_filter('tc_caf_pagi_type', array($this, 'tc_caf_pro_pagi_type'), 70, 1);
        add_filter('tc_caf_post_animations', array($this, 'tc_caf_pro_post_animations'), 70, 1);
        add_filter('post_row_actions', array($this, 'caf_duplicate_post_link'), 99, 2);
        add_filter('tc_caf_search_layouts', array($this, 'tc_caf_search_layouts'), 99);
        add_filter('tc_caf_filter_all_text', array($this, 'tc_caf_pro_filter_all_text_function'), 99, 2);
        //add_filter('tc_caf_add_custom_span_before_filter', array($this, 'tc_caf_pro_add_custom_span_before_filter_function'), 90, 2);
        //add_filter('tc_caf_add_custom_list_before_filter', array($this, 'tc_caf_pro_add_custom_list_before_filter_function'), 90, 2);
        add_filter('tc_caf_post_layout_read_more', array($this, 'tc_caf_post_layout_read_more'), 90, 2);
        add_filter('tc_caf_post_date_format', array($this, 'tc_caf_post_date_format'), 90, 2);
        add_filter('tc_caf_post_date_format_timeline', array($this, 'tc_caf_post_date_format_timeline'), 90, 2);
        add_filter('tc_caf_post_date_format_timeline_year', array($this, 'tc_caf_post_date_format_timeline_year'), 90, 2);
        add_filter('tc_caf_post_layout_f_p', array($this, 'tc_caf_post_layout_f_p'), 91, 2);
        //add_action('admin_enqueue_scripts', array($this,'codemirror_enqueue_scripts'));
    }
    public function tc_caf_post_layout_read_more($text, $id)
    {
        $caf_read_more_text = 'Read More';
        if (get_post_meta($id, 'caf_read_more_text')) {
            $caf_read_more_text = get_post_meta($id, 'caf_read_more_text', true);
        }
        return $caf_read_more_text;
    }
    public function tc_caf_post_date_format($format, $id)
    {
        $caf_post_date_format = "d, M Y";
        if (get_post_meta($id, 'caf_post_date_format')) {
            $caf_post_date_format = get_post_meta($id, 'caf_post_date_format', true);
        }
        return $caf_post_date_format;
    }
    public function tc_caf_post_date_format_timeline($format, $id)
    {
        $caf_post_date_format = "d, M";
        return $caf_post_date_format;
    }
    public function tc_caf_post_date_format_timeline_year($format, $id)
    {
        $caf_post_date_format = "Y";
        return $caf_post_date_format;
    }
    public function tc_caf_post_layout_f_p($text, $id)
    {
        $caf_f_p_text = 'Search Here....';
        if (get_post_meta($id, 'caf_f_p_text')) {
            $caf_f_p_text = get_post_meta($id, 'caf_f_p_text', true);
        }
        return $caf_f_p_text;
    }
    public function tc_caf_pro_filter_all_text_function($text, $id)
    {
        if (get_post_meta($id, 'caf_default_all_text')) {
            return $default_all_text = get_post_meta($id, 'caf_default_all_text', true);
        } else {
            return 'All';
        }
    }
    public function tc_caf_pro_add_custom_span_before_filter_function($text, $id)
    {
        if (get_post_meta($id, 'caf_want_to_check')) {
            return get_post_meta($id, 'caf_want_to_check', true) . " ";
        } else {
            return 'I want to check out ';
        }
    }
    public function tc_caf_pro_add_custom_list_before_filter_function($text, $id)
    {
        if (get_post_meta($id, 'caf_check_everything')) {
            return get_post_meta($id, 'caf_check_everything', true);
        } else {
            return 'Everything';
        }
    }
    public function tc_caf_pro_embedCssJs()
    {
        global $post_type, $hook_suffix;
        //var_dump($hook_suffix);
        if ($hook_suffix == "caf_posts_page_caf_custom_post_layouts" || $hook_suffix == "caf_posts_page_caf_custom_filter_layouts") {
            wp_enqueue_style('tc_caf-pro-custom-admin-style', TC_CAF_PRO_URL . 'admin/css/custom.css');
            wp_enqueue_style('tc_caf-pro-custom-antd-admin-style', 'https://cdnjs.cloudflare.com/ajax/libs/antd/4.22.7/antd.min.css');
            wp_enqueue_media();
        }

        if ($post_type == "caf_posts") {
            $caf_addon_status=get_option('_addon_caf_bulider');
            if($caf_addon_status=='Yes' && get_current_screen()->base=='edit') {
                $filepath = TC_CAF_PRO_URL . "admin/css/custom-builder.css";
        wp_enqueue_style('tc_caf-pro-custom-builder-admin-style',  $filepath);
        wp_enqueue_style('caf-react-builder-style', TC_CAF_PRO_URL . '/react-builder/build/index.css');
        wp_enqueue_script('caf-react-builder-script', TC_CAF_PRO_URL . '/react-builder/build/index.js', array('wp-element'), '1.0.0', true); 
            }

            wp_enqueue_script('tc-caf-pro-script-chart', 'https://www.gstatic.com/charts/loader.js');
            wp_dequeue_style('tc_caf-custom-admin-style');
            $filepath = get_stylesheet_directory() . "/category-ajax-filter/admin/css/custom.css";
            if (file_exists($filepath)) {
                wp_enqueue_style('tc_caf-pro-custom-admin-style', get_stylesheet_directory_uri() . '/category-ajax-filter/admin/css/custom.css');
            } else {
                wp_enqueue_style('tc_caf-pro-custom-admin-style', TC_CAF_PRO_URL . 'admin/css/custom.css');
            }
            $cm_settings['codeEditor'] = wp_enqueue_code_editor(

                array('codemirror' => array(
                    'autoRefresh' => true,
                    'indentUnit' => 0,
                    'indentWithTabs' => false,
                    'inputStyle' => 'contenteditable',
                    'lineNumbers' => true,
                    'lineWrapping' => true,
                    'styleActiveLine' => false
                ), 'type' => 'text/css')
            );
            wp_localize_script('jquery', 'cm_settings', $cm_settings);
            wp_enqueue_script('wp-theme-plugin-editor');
            wp_enqueue_media();
            wp_enqueue_style('wp-codemirror');
            wp_enqueue_style( 'google-fonts-urbanist', 'https://fonts.googleapis.com/css2?family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap', array(), null );
        }
        // Need to remove later 
        //wp_enqueue_style('caf-react-builder-style', TC_CAF_PRO_URL . '/react-builder/build/index.css');
        //wp_enqueue_script('caf-react-builder-script', TC_CAF_PRO_URL . '/react-builder/build/index.js', array('wp-element'), '1.0.0', true);
    }
    public function tc_caf_pro_font_family($fonts)
    {
        $path = TC_CAF_PRO_PATH . "admin/google-fonts.json";
        $request = file_get_contents($path);
        $fonts_json_decoded = json_decode($request, true);
        $fonts = array();
        foreach ($fonts_json_decoded['items'] as $font_item) {
            if (!isset($font_item['family'], $font_item['variants'], $font_item['subsets'], $font_item['category'])) {
                continue;
            }
            $fonts[sanitize_text_field($font_item['family'])] = array(
                'styles' => sanitize_text_field(implode(',', $font_item['variants'])),
                'character_set' => sanitize_text_field(implode(',', $font_item['subsets'])),
                'type' => sanitize_text_field($font_item['category']),
            );
        }
        ksort($fonts);
        return $fonts;
    }
    public function tc_caf_pro_filter_layouts($layouts)
    {
        $layouts_new = array("0" => "Classic Filters", "filter-layout1" => 'Default Filter', "filter-layout2" => 'Dropdown Filter', "filter-layout3" => 'Sidebar Filter', "multiple-checkbox" => 'Multiple Checkbox', "tabfilter-layout1" => 'Tab Layout1', "alphabetical-layout" => 'Alphabetical Navigation', "1" => "Multiple Taxonomy Filters", "multiple-taxonomy-filter" => "Multiple Taxonomy Filter - Vertical", "multiple-taxonomy-filter-hor" => "Multiple Taxonomy Filter - Horizontal Dropdown", "multiple-taxonomy-filter-hor-modern" => "Multiple Taxonomy Filter - Horizontal Dropdown (Modern)", "2" => "Parent Child Category Filter", "parent-child-filter" => "Parent Child Category Filter-Vertical", "3" => "end");
        if (get_option("caf_custom_post_filter_layout ")) {
            $custom_layouts = get_option("caf_custom_post_filter_layout ");
            foreach ($custom_layouts as $key => $layout) {
                $title = $layout['key'];
                $title = "caf_fl_" . $title . "_" . $key;
                if (get_option($title)) {
                    $layouts_new[$title] = $layout['label'] . " - CAF Builder Layout";
                }
            }
        }
        $layouts_updated = array_merge($layouts, $layouts_new);
        return $layouts_updated;
    }
    public function tc_caf_pro_post_layouts($layouts)
    {
        $layouts_new = array("post-layout5" => 'Simple Timeline', "post-layout6" => 'Full Width Timeline', "post-layout7" => 'Full Rounded Corner', "carousel-slider" => 'Carousel Slider', "post-layout9" => 'Masonry layout', "post-layout10" => 'Gradient Border', "post-layout11" => 'Masonry with Description');
        if (get_option("caf_custom_post_layout")) {
            $custom_layouts = get_option("caf_custom_post_layout");
            foreach ($custom_layouts as $key => $layout) {
                $title = $layout['key'];
                $title = "caf_pl_" . $title . "_" . $key;
                if (get_option($title)) {
                    if ($key == "0") {
                        $layouts_new['CAFSTART'] = 'CAF';
                    }
                    $layouts_new[$title] = $layout['label'] . " - CAF Builder Layout";
                    if ($key == count($custom_layouts) - 1) {
                        $layouts_new['CAFEND'] = 'CAF';
                    }
                }
            }
        }
        $args1 = array(
            'post_type' => 'elementor_library',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC',
        );
        $post_list = get_posts($args1);
        foreach ($post_list as $pst) {
            if (get_post_meta($pst->ID, '_elementor_template_type', true) == 'loop-item') {
                $elems_array[$pst->ID] = $pst->post_title;
                $layouts_new["elem_loop_"] = $elems_array;
            }
        }
        $layouts_updated = array_merge($layouts, $layouts_new);
        return $layouts_updated;
    }
    public function tc_caf_search_layouts($layouts)
    {
        $layouts = array("search-layout1" => 'Default Layout', "search-layout2" => 'Search Icon Layout');
        return $layouts;
    }
    public function tc_caf_pro_pagi_type($ptype)
    {
        $ptype = array("number" => 'number', "load-more" => "load more", "number2" => 'Prev/Next With Input');
        return $ptype;
    }
    public function tc_caf_pro_post_animations($animations)
    {
        $an = "animate__animated";
        $animations_new = array("Attention Seekers" => "Attention Seekers", "$an animate__bounce" => 'Bounce', "$an animate__flash" => 'Flash', "$an animate__pulse" => 'Pulse', "$an animate__rubberBand" => 'RubberBand', "$an animate__shakeX" => "ShakeX", "$an animate__shakeY" => "ShakeY", "$an animate__headShake" => "HeadShake", "$an animate__swing" => "Swing", "$an animate__tada" => "Tada", "$an animate__wobble" => "Wobble", "$an animate__jello" => "Jello", "$an animate__heartBeat" => "HeartBeat", "optionend" => "Attention Seekers", "Back Entrances" => "Back Entrances", "$an animate__backInDown" => "BackInDown", "$an animate__backInLeft" => "BackInLeft", "$an animate__backInRight" => "BackInRight", "$an animate__backInUp" => "BackInUp", "optionend" => "Back Entrances", "Bouncing entrances" => "Bouncing entrances", "$an animate__bounceIn" => "BounceIn", "$an animate__bounceInDown" => "BounceInDown", "$an animate__bounceInLeft" => "BounceInLeft", "$an animate__bounceInRight" => "BounceInRight", "$an animate__bounceInUp" => "BounceInUp", "optionend" => "Bouncing entrances", "Fading entrances" => "Fading entrances", "$an animate__fadeIn" => "FadeIn", "$an animate__fadeInDown" => "FadeInDown", "$an animate__fadeInDownBig" => "FadeInDownBig", "$an animate__fadeInLeft" => "FadeInLeft", "$an animate__fadeInLeftBig" => "FadeInLeftBig", "$an animate__fadeInRight" => "FadeInRight", "$an animate__fadeInRightBig" => "FadeInRightBig", "$an animate__fadeInUp" => "FadeInUp", "$an animate__fadeInUpBig" => "FadeInUpBig", "$an animate__fadeInTopLeft" => "FadeInTopLeft", "$an animate__fadeInTopRight" => "FadeInTopRight", "$an animate__fadeInBottomLeft" => "FadeInBottomLeft", "$an animate__fadeInBottomRight" => "FadeInBottomRight", "optionend" => "Fading entrances", "Flippers" => "Flippers", "$an animate__flip" => "Flip", "$an animate__flipInX" => "FlipInX", "$an animate__flipInY" => "FlipInY", "optionend" => "Flippers", "Light Speed" => "Light Speed", "$an animate__lightSpeedInRight" => "LightSpeedInRight", "$an animate__lightSpeedInLeft" => "LightSpeedInLeft", "optionend" => "Light Speed", "Rotating entrances" => "Rotating entrances", "$an animate__rotateIn" => "Rotate In", "$an animate__rotateInDownLeft" => "RotateInDownLeft", "$an animate__rotateInDownRight" => "RotateInDownRight", "$an animate__rotateInUpLeft" => "RoatateInUpLeft", "$an animate__rotateInUpRight" => "RotateInUpRight", "optionend" => "Rotating entrances", "Specials" => "Specials", "$an animate__jackInTheBox" => "JackInTheBox", "$an animate__rollIn" => "RollIn", "optionend" => "Specials", "Zooming entrances" => "Zooming entrances", "$an animate__zoomIn" => "ZoomIn", "$an animate__zoomInDown" => "ZoomInDown", "$an animate__zoomInLeft" => "ZoomInLeft", "$an animate__zoomInRight" => "ZoomInRight", "$an animate__zoomInUp" => "ZoomInUp", "optionend" => "Zooming entrances");
        // trusty_register_style($layouts_new);
        $animations_updated = array_merge($animations, $animations_new);
        return $animations_updated;
    }
    public function caf_duplicate_post_link($actions, $post)
    {
        //var_dump($post);
        if (current_user_can('edit_posts')) {
            if ($post->post_type == 'caf_posts') {
                $actions['duplicate'] = '<a href="' . wp_nonce_url('admin.php?action=caf_duplicate_filter_as_draft&post=' . $post->ID, basename(__FILE__), 'duplicate_nonce') . '" title="Duplicate this filter" rel="permalink">Clone Filter</a>';
            }
        }
        return $actions;
    }
}
#[\AllowDynamicProperties]
class CAF_PRO_ACTIONS
{
    public function __construct()
    {
        add_action('tc_caf_after_caf_post_pagi_tab', array($this, 'tc_caf_after_caf_post_pagi_tab'), 10);
        add_action('tc_caf_after_caf_post_class_tab', array($this, 'tc_caf_after_caf_post_class_tab'), 10);
        add_action('save_post', array($this, 'trusty_save_meta_box'), 10, 2);
        add_action("tc_caf_after_caf_pagi_type_row", array($this, "tc_caf_pro_after_caf_pagi_type_row"), 10);
        add_action("tc_caf_after_caf_per_page_row", array($this, "tc_caf_pro_after_caf_per_page_row"), 70);
        add_action("tc_caf_after_caf_post_typo_row", array($this, "tc_caf_pro_after_caf_post_typo_row"), 70);
        add_action("tc_caf_after_caf_filter_color_row", array($this, "tc_caf_pro_after_caf_filter_color_row"), 70);
        add_action("tc_caf_in_import_tab", array($this, "tc_caf_in_import_tab_fun"), 70);
        add_action('admin_action_caf_duplicate_filter_as_draft', array($this, 'caf_duplicate_filter_as_draft'), 10);
        add_action('caf_after_filter_layout', array($this, 'caf_after_filter_layout_fun'), 70, 2);
        add_action('tc_caf_after_caf_post_animation_tab', array($this, 'tc_caf_after_caf_post_animation_tab_fun'), 10);
        add_action('tc_caf_under_manage_filters_row', array($this, 'tc_caf_under_manage_filters_row_fun'), 10);
        //add_action('tc_caf_popup_option',array($this,'tc_caf_popup_option_fun'),70,1);
        add_action('tc_caf_after_caf_post_terms_row', array($this, 'tc_caf_after_caf_post_terms_row_fun'), 10, 2);
        add_action('tc_caf_post_multiple_taxonomies', array($this, 'tc_caf_post_multiple_taxonomies_fun'), 10, 3);
        add_action('tc_caf_post_multiple_taxonomies_terms', array($this, 'tc_caf_post_multiple_taxonomies_terms_fun'), 10, 2);
        add_action('tc_caf_after_caf_empty_result_row', array($this, 'tc_caf_after_caf_empty_result_row_fun'), 10);
        add_action('caf_manage_sorting', array($this, 'caf_manage_sorting_fun'), 15,2);
        add_action('caf_manage_sorting', array($this, 'caf_manage_active_filters'), 10,2);
        $cl = new CAF_PRO_FILTERS();
        $cl->remove_class_filter("wp_ajax_tc_caf_get_taxonomy", "CAF_admin_ajax", "tc_caf_get_taxonomy");
        $cl->remove_class_filter("wp_ajax_nopriv_tc_caf_get_taxonomy", "CAF_admin_ajax", "tc_caf_get_taxonomy");
        add_action('wp_ajax_tc_caf_get_taxonomy', array($this, 'tc_caf_get_taxonomy_pro'));
        add_action('wp_ajax_nopriv_tc_caf_get_taxonomy', array($this, 'tc_caf_get_taxonomy_pro'));
        add_action('wp_ajax_tc_caf_get_terms_pro', array($this, 'tc_caf_get_terms_pro'));
        add_action('wp_ajax_nopriv_tc_caf_get_terms_pro', array($this, 'tc_caf_get_terms_pro'));
        add_action('wp_ajax_tc_caf_get_terms_pro_def', array($this, 'tc_caf_get_terms_pro_def'));
        add_action('wp_ajax_nopriv_tc_caf_get_terms_pro_def', array($this, 'tc_caf_get_terms_pro_def'));
        add_action('wp_ajax_tc_caf_reset_analytics', array($this, 'tc_caf_reset_analytics'));
        add_action('wp_ajax_nopriv_tc_caf_reset_analytics', array($this, 'tc_caf_reset_analytics'));
        add_action('wp_ajax_tc_caf_enable_analytics', array($this, 'tc_caf_enable_analytics'));
        add_action('wp_ajax_nopriv_tc_caf_enable_analytics', array($this, 'tc_caf_enable_analytics'));
        add_action('wp_ajax_tc_caf_export_me', array($this, 'tc_caf_export_me'));
        add_action('wp_ajax_nopriv_tc_caf_export_me', array($this, 'tc_caf_export_me'));
        add_action('wp_ajax_tc_caf_import_me', array($this, 'tc_caf_import_me'));
        add_action('wp_ajax_nopriv_tc_caf_import_me', array($this, 'tc_caf_import_me'));
        add_action('wp_ajax_tc_caf_add_custom_layout', array($this, 'tc_caf_add_custom_layout'));
        add_action('wp_ajax_nopriv_tc_caf_add_custom_layout', array($this, 'tc_caf_add_custom_layout'));
        add_action('wp_ajax_tc_caf_get_custom_layout', array($this, 'tc_caf_get_custom_layout'));
        add_action('wp_ajax_nopriv_tc_caf_get_custom_layout', array($this, 'tc_caf_get_custom_layout'));
        add_action('wp_ajax_tc_caf_delete_custom_layout', array($this, 'tc_caf_delete_custom_layout'));
        add_action('wp_ajax_nopriv_tc_caf_delete_custom_layout', array($this, 'tc_caf_delete_custom_layout'));
        add_action('wp_ajax_tc_caf_enhance_data', array($this, 'tc_caf_enhance_data'));
        add_action('wp_ajax_nopriv_tc_caf_enhance_data', array($this, 'tc_caf_enhance_data'));
        add_action('admin_menu', array($this, 'caf_builder_admin_page'));
    }
    public function tc_caf_enhance_data()
    {
        if (isset($_POST["id"])) {
            $id = $_POST["id"];
            $response = ["status" => "error"];
            if (get_post_meta($id, 'caf_enhance')) {
                $response["status"] = "success";
                $response['enhance'] = get_post_meta($id, 'caf_enhance', true);
            }
            echo json_encode($response);
            wp_die();
        }
    }
    public function tc_caf_delete_custom_layout()
    {
        if (isset($_POST["data"])) {
            $data = $_POST["data"];
            $custom_layouts = get_option("caf_custom_post_layout");
            if ($custom_layouts[$data]) {
                unset($custom_layouts[$data]);
                update_option("caf_custom_post_layout", $custom_layouts);
                $response = ["status" => "success"];
            } else {
                $response = ["status" => "error"];
            }
            echo json_encode($response);
            wp_die();
        }
    }

    public function tc_caf_get_custom_layout()
    {
        $custom_layouts = get_option("caf_custom_post_layout");
        $response = ["status" => "success", "layouts" => $custom_layouts];
        echo json_encode($response);
        wp_die();
    }
    public function tc_caf_add_custom_layout()
    {
        if (isset($_POST["data"])) {
            $data = $_POST["data"];
            if (get_option("caf_custom_post_layout")) {
                $custom_layouts = get_option("caf_custom_post_layout");
                $custom_layouts[] = $data;
                update_option("caf_custom_post_layout", $custom_layouts);
            } else {
                $custom_layouts[] = $data;
                update_option("caf_custom_post_layout", $custom_layouts);
            }
            $response = ["status" => "success"];
            echo json_encode($response);
        }
        wp_die();
    }
    public function caf_builder_admin_page()
    {
        // add_submenu_page(
        //     'edit.php?post_type=caf_posts',
        //     __('Addons', 'category-ajax-filter'),
        //     __('Addons', 'category-ajax-filte'),
        //     'manage_options',
        //     'caf_addons',
        //     array($this, 'caf_builder_addons_page_display')
        // );
    }


    public function caf_builder_addons_page_display()
    {
        require_once TC_CAF_PRO_PATH . 'admin/addons.php';
    }
    public function caf_builder_admin_page_display()
    {
        // echo "<div class='caf-wrap'>";
        // echo "<div class='caf-builder-main'><h1>Custom Post Layouts</h1></div>";
        // echo "<div class='caf-builder-layouts'>";
        // echo "<div class='caf-builder-add-btn'><input type='text' class='caf-builder-input' placeholder='Add New Layout'><button class='caf-builder-layout-btn caf-builder-layout-add'>+</button></div>";
        // echo "</div>";
        // echo "</div>";
        // echo "<div id='caf-builder-contain'></div>";
        // echo "</div>";
        echo "<div id='caf-builder-contain'></div>";
    }
    public function caf_builder_admin_page_display2()
    {
        // echo "<div class='caf-wrap'>";
        // echo "<div class='caf-builder-main'><h1>Custom Post Layouts</h1></div>";
        // echo "<div class='caf-builder-layouts'>";
        // echo "<div class='caf-builder-add-btn'><input type='text' class='caf-builder-input' placeholder='Add New Layout'><button class='caf-builder-layout-btn caf-builder-layout-add'>+</button></div>";
        // echo "</div>";
        // echo "</div>";
        // echo "<div id='caf-builder-contain'></div>";
        // echo "</div>";
        echo "<div id='caf-builder-contain2'></div>";
    }
    public function tc_caf_reset_analytics()
    {
        if (isset($_POST["data"])) {
            $id = $_POST["data"];
            $dt = array();
            if (get_option("caf_performance_" . $id)) {
                delete_option("caf_performance_" . $id);
                if (get_post_meta($id, 'caf_terms')) {
                    $terms_sel = get_post_meta($id, 'caf_terms', true);
                    if ($terms_sel) {
                        $terms_per = $terms_sel;
                        $trms_per = array();
                        foreach ($terms_per as $term1) {
                            if (strpos($term1, '___') !== false) {
                                $ln = strpos($term1, "___");
                                $tx = substr($term1, 0, $ln);
                                $trm = substr($term1, $ln + 3);
                                $trms_per[$tx][] = array("id" => $trm, "clicks" => (int) 0, "today" => array("date" => date("m.d.y"), "clicks" => (int) 0));
                            }
                        }
                        $obj = new CAF_PRO_FILTERS();
                        echo $obj->insertBaseData($trms_per, $id);
                    }
                }
                $dt['result'] = 'success';
            }
            echo json_encode($dt);
            wp_die();
        }
    }
    public function tc_caf_enable_analytics()
    {
        if (isset($_POST["data"])) {
            $id = $_POST["data"];
            $val = $_POST["val"];
            if ($val == 'Enable') {
                if (get_post_meta($id, 'caf_terms')) {
                    $terms_sel = get_post_meta($id, 'caf_terms', true);
                    if ($terms_sel) {
                        $terms_per = $terms_sel;
                        $trms_per = array();
                        foreach ($terms_per as $term1) {
                            if (strpos($term1, '___') !== false) {
                                $ln = strpos($term1, "___");
                                $tx = substr($term1, 0, $ln);
                                $trm = substr($term1, $ln + 3);
                                $trms_per[$tx][] = array("id" => $trm, "clicks" => (int) 0, "today" => array("date" => date("m.d.y"), "clicks" => (int) 0));
                            }
                        }
                        $obj = new CAF_PRO_FILTERS();
                        echo $obj->insertBaseData($trms_per, $id);
                    }
                }
            }
            update_option("caf_enable_analytics_" . $id, $val);
            $dt['result'] = 'success';
            echo json_encode($dt);
            wp_die();
        }
    }

    public function tc_caf_export_me()
    {
        check_ajax_referer('tc_caf_ajax_nonce', 'nonce_ajax');
        $result['result'] = '';
        if (isset($_POST["postId"])) {
            $postid = $_POST["postId"];
            $meta = get_post_meta($postid);
            $meta['result'] = 'success';
            $json = json_encode($meta);
            $file = TC_CAF_PRO_PATH . "admin/json/general.json";
            $fh = fopen($file, 'w') or die("can't open file");
            if (fwrite($fh, $json) == true) {
                fclose($fh);
                $result['result'] = 'success';
                $result['file'] = TC_CAF_PRO_URL . "admin/json/general.json";
                $result['filename'] = "caf-" . $postid;
                echo json_encode($result);
            }
        }
        wp_die();
    }

    public function tc_caf_import_me()
    {
        check_ajax_referer('tc_caf_ajax_nonce', 'nonce_ajax');
        $result['result'] = '';
        if (isset($_POST["postId"])) {
            $postid = $_POST["postId"];
            $target_dir = TC_CAF_PRO_PATH . "admin/json/";
            $target_file = $target_dir . basename($_FILES["file"]["name"]);
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
                $data = file_get_contents($target_file);
                $json = json_decode($data, true);
                foreach ($json as $key => $dt) {
                    if (strpos($key, 'caf') !== false) {
                        foreach ($dt as $dta) {
                            if (strpos($dta, ':') !== false) {
                                $dta = unserialize($dta);
                            }
                            //echo $key."\n";
                            //echo $dta;
                            if ($key == 'caf_cpt_value') {
                                if (post_type_exists($dta)) {
                                    update_post_meta($postid, $key, $dta);
                                } else {
                                    update_post_meta($postid, $key, 'post');
                                }
                            } else if ($key == 'caf_taxonomy') {
                                //var_dump($dta);
                                if (isset($dta) && is_array($dta) && !empty($dta)) {
                                    $tx = array();
                                    foreach ($dta as $tax) {
                                        if (taxonomy_exists($tax)) {
                                            $tx[] = $tax;
                                        }
                                    }

                                    update_post_meta($postid, $key, $tx);
                                }
                            } else {
                                update_post_meta($postid, $key, $dta);
                            }
                        }
                    }
                }
                unlink($target_file);
                $result['result'] = 'success';
            } else {
                $result['result'] = 'failed';
            }
            echo json_encode($result);
        }
        wp_die();
    }

    public function tc_caf_get_taxonomy_pro()
    {
        check_ajax_referer('tc_caf_ajax_nonce', 'nonce_ajax');
        if (isset($_POST["cpt"])) {
            $posttype = sanitize_text_field($_POST["cpt"]);
            $id = sanitize_text_field($_POST["post_id"]);
        }
        $data['tax'] = get_object_taxonomies($posttype);
        if (isset($data['tax'][0])) {
            $data['tax1'] = $data['tax'][0];
            if ($data['tax1']) {
                $terms = wp_list_categories(array(
                    'echo' => '0',
                    'show_count' => true,
                    'use_desc_for_title' => false,
                    'hide_empty' => false,
                    'taxonomy' => $data['tax1'],
                    'order' => 'ASC',
                    'orderby' => 'name',
                    'title_li' => '',
                    'style' => 'list',
                ));

                //    $terms = get_terms([
                //    'taxonomy' => $data['tax1'],
                //    'hide_empty' => false,
                //]);

                $data['terms'] = $terms;
            } else {
                $data['terms'] = '';
            }
        } else {
            $data['terms'] = '';
        }
        $caf_terms_icon = '';
        if (get_post_meta($id, 'caf_terms_icon')) {
            $caf_terms_icon = get_post_meta($id, 'caf_terms_icon', true);
        }
        $trc = '';
        if (isset($caf_terms_icon)) {
            if (is_array($caf_terms_icon)) {
                $trc = array();
                foreach ($caf_terms_icon as $tr_icon) {
                    if (!empty($tr_icon)) {
                        if (strpos($tr_icon, '(') !== false) {
                            $ln = strpos($tr_icon, "(");
                            $last = strpos($tr_icon, ")");
                            $label = substr($tr_icon, 0, $ln);
                            preg_match('#\((.*?)\)#', $tr_icon, $match);
                            $key = $match[1];
                            $trc[$key] = $label;
                        }
                    }
                }
            }
        }
        $data['trc'] = $trc;
        echo json_encode($data);
        wp_die();
    }
    public function tc_caf_get_terms_pro()
    {
        check_ajax_referer('tc_caf_ajax_nonce', 'nonce_ajax');
        if (isset($_POST["taxonomy"])) {
            $taxonomy = $_POST["taxonomy"];
            $id = $_POST["post_id"];
            $cr_tax = $_POST["cr_tax"];
            $cr_state = $_POST["cr_state"];
        }
        if ($taxonomy) {
            $caf_terms_icon = '';
            if (get_post_meta($id, 'caf_terms_icon')) {
                $caf_terms_icon = get_post_meta($id, 'caf_terms_icon', true);
            }
            if (isset($caf_terms_icon)) {
                if (is_array($caf_terms_icon)) {
                    $trc = array();
                    foreach ($caf_terms_icon as $tr_icon) {
                        if (!empty($tr_icon)) {
                            if (strpos($tr_icon, '(') !== false) {
                                $ln = strpos($tr_icon, "(");
                                $last = strpos($tr_icon, ")");
                                $label = substr($tr_icon, 0, $ln);
                                preg_match('#\((.*?)\)#', $tr_icon, $match);
                                $key = $match[1];
                                $trc[$key] = $label;
                            }
                        }
                    }
                }
            }
            //var_dump($taxonomy);
            //echo $cr_tax; echo $cr_state;
            $taxonomy = array($cr_tax);
            //var_dump($taxonomy);
            foreach ($taxonomy as $tax) {
                echo "<ul class='each-tax-data $tax' data-name='$tax'>";
                echo "<h2 style='display:inline-block;width:100%;font-weight: 600;text-transform: capitalize;padding: 0;margin: 0;'>" . $tax . "</h2><hr style='margin-top:0'>";
                $terms = wp_list_categories(array(
                    'echo' => '1',
                    'show_count' => true,
                    'use_desc_for_title' => false,
                    'hide_empty' => false,
                    'taxonomy' => $tax,
                    'order' => 'ASC',
                    'orderby' => 'name',
                    'title_li' => '',
                    'style' => 'list',
                ));
                echo "</ul>";
            }
        }
        wp_die();
    }
    public function tc_caf_get_terms_pro_def()
    {
        check_ajax_referer('tc_caf_ajax_nonce', 'nonce_ajax');
        if (isset($_POST["taxonomy"])) {
            $taxonomy = $_POST["taxonomy"];
        }
        if ($taxonomy) {
            $terms = get_terms([
                'taxonomy' => $taxonomy,
                'hide_empty' => false,
            ]);
            $data['terms'] = $terms;
        }
        echo json_encode($data);
        wp_die();
    }
    public function tc_caf_post_multiple_taxonomies_fun($taxo, $tax, $select)
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/general/taxonomies.php';
    }
    public function tc_caf_after_caf_empty_result_row_fun()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/appearance/meta-info.php';
    }
    public function caf_manage_sorting_fun($id)
    {
        $sorting_status='on';
        if (get_post_meta($id, 'sorting_status')) {
            $sorting_status = get_post_meta($id, 'sorting_status', true);
        }
        if($sorting_status=='on') {
        include TC_CAF_PRO_PATH . 'includes/sortings.php';
        }
    }
    public function caf_manage_active_filters($id)
    {
        $caf_reset_button='on';
        if (get_post_meta($id, 'caf_reset_button')) {
            $caf_reset_button = get_post_meta($id, 'caf_reset_button', true);
        }
        if($caf_reset_button=='on') {
        include TC_CAF_PRO_PATH . 'includes/active-filters.php';
        }
       
    }
    public function tc_caf_post_multiple_taxonomies_terms_fun($tax, $terms_sel)
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/general/taxonomies-terms.php';
    }
    public function tc_caf_after_caf_post_pagi_tab()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/appearance/sorting.php';
    }
    public function tc_caf_after_caf_post_class_tab()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/advanced/scroll.php';
    }
    public function trusty_save_meta_box($post_id, $post)
    {

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (!current_user_can('edit_posts', $post_id)) {
            return $post_id;
        }
        // echo "<pre>";
        // var_dump($_POST);
        // echo "</pre>";
        //  return;
        // if (!isset($_POST['caf_post_meta_option']) || !wp_verify_nonce($_POST['caf_post_meta_option'], basename(__FILE__))) {
        //     return $post_id;
        // }

        /* Get the posted data and sanitize it for use on frontend. */
        if (isset($_POST['custom-post-type-select'])) {
            $cpt_val = sanitize_text_field($_POST['custom-post-type-select']);
            update_post_meta($post_id, 'caf_cpt_value', $cpt_val);
        }


        if (isset($_POST['category-list'])) {
            $terms = sanitize_html_class($_POST['category-list']);

            update_post_meta($post_id, 'caf_terms', $terms);
        }
        if (isset($_POST['caf-sec-bg-color'])) {
            $caf_sec_bg_color = sanitize_text_field($_POST['caf-sec-bg-color']);
            update_post_meta($post_id, 'caf_sec_bg_color', $caf_sec_bg_color);
        }
        if (isset($_POST['caf-filter-status'])) {
            $filter_status = sanitize_text_field($_POST['caf-filter-status']);
            update_post_meta($post_id, 'caf_filter_status', $filter_status);
        }
        if (isset($_POST['caf-filter-layout'])) {
            $filter_layout = sanitize_text_field($_POST['caf-filter-layout']);
            update_post_meta($post_id, 'caf_filter_layout', $filter_layout);
        }
        if (isset($_POST['caf-filter-primary-color'])) {
            $caf_filter_primary_color = sanitize_text_field($_POST['caf-filter-primary-color']);
            update_post_meta($post_id, 'caf_filter_primary_color', $caf_filter_primary_color);
        }
        if (isset($_POST['caf-filter-sec-color'])) {
            $caf_filter_sec_color = sanitize_text_field($_POST['caf-filter-sec-color']);
            update_post_meta($post_id, 'caf_filter_sec_color', $caf_filter_sec_color);
        }
        if (isset($_POST['caf-filter-sec-color2'])) {
            $caf_filter_sec_color2 = sanitize_text_field($_POST['caf-filter-sec-color2']);
            update_post_meta($post_id, 'caf_filter_sec_color2', $caf_filter_sec_color2);
        }
        if (isset($_POST['caf-post-layout'])) {
            $post_layout = sanitize_text_field($_POST['caf-post-layout']);
            update_post_meta($post_id, 'caf_post_layout', $post_layout);
        }
        if (isset($_POST["caf_desktop_col"]) || isset($_POST["caf_tablet_col"]) || isset($_POST["caf_mobile_col"])) {
            $desktop_large = "3";
            $desktop = "3";
            $tablet = "2";
            $mobile = "1";
            $desktop_large = sanitize_text_field($_POST["caf_desktop_large_col"]);
            $desktop = sanitize_text_field($_POST["caf_desktop_col"]);
            $tablet = sanitize_text_field($_POST["caf_tablet_col"]);
            $mobile = sanitize_text_field($_POST["caf_mobile_col"]);
            $caf_col_opt = array("caf_col_desktop_large" => $desktop_large, "caf_col_desktop" => $desktop, "caf_col_tablet" => $tablet, "caf_col_mobile" => $mobile);
            update_post_meta($post_id, 'caf_col_opt', $caf_col_opt);
        }
        if (isset($_POST['caf-post-primary-color'])) {
            $caf_post_primary_color = sanitize_text_field($_POST['caf-post-primary-color']);
            update_post_meta($post_id, 'caf_post_primary_color', $caf_post_primary_color);
        }
        if (isset($_POST['caf-post-sec-color'])) {
            $caf_post_sec_color = sanitize_text_field($_POST['caf-post-sec-color']);
            update_post_meta($post_id, 'caf_post_sec_color', $caf_post_sec_color);
        }
        if (isset($_POST['caf-post-sec-color2'])) {
            $caf_post_sec_color2 = sanitize_text_field($_POST['caf-post-sec-color2']);
            update_post_meta($post_id, 'caf_post_sec_color2', $caf_post_sec_color2);
        }
        if (isset($_POST['caf-post-image-size'])) {
            $caf_image_size = sanitize_text_field($_POST['caf-post-image-size']);
            update_post_meta($post_id, 'caf_image_size', $caf_image_size);
        }
        if (isset($_POST['caf-post-animation'])) {
            $caf_post_animation = sanitize_text_field($_POST['caf-post-animation']);
            update_post_meta($post_id, 'caf_post_animation', $caf_post_animation);
        }
        if (isset($_POST['caf-empty-result'])) {
            $caf_empty_res = sanitize_text_field($_POST['caf-empty-result']);
            update_post_meta($post_id, 'caf_empty_res', $caf_empty_res);
        }
        if (isset($_POST['caf-link-target'])) {
            $caf_link_target = sanitize_text_field($_POST['caf-link-target']);
            update_post_meta($post_id, 'caf_link_target', $caf_link_target);
        }
        if (isset($_POST['caf-per-page'])) {
            $caf_per_page = sanitize_text_field($_POST['caf-per-page']);
            update_post_meta($post_id, 'caf_per_page', $caf_per_page);
        }
        if (isset($_POST['caf-pagination-type'])) {
            $caf_pagi_type = sanitize_text_field($_POST['caf-pagination-type']);
            update_post_meta($post_id, 'caf_pagination_type', $caf_pagi_type);
        }
        if (isset($_POST['caf-filter-font'])) {
            $caf_filter_font = sanitize_text_field($_POST['caf-filter-font']);
            update_post_meta($post_id, 'caf_filter_font', $caf_filter_font);
        }
        if (isset($_POST['caf-filter-transform'])) {
            $caf_filter_transform = sanitize_text_field($_POST['caf-filter-transform']);
            update_post_meta($post_id, 'caf_filter_transform', $caf_filter_transform);
        }
        if (isset($_POST['caf-filter-font-size'])) {
            $caf_filter_font_size = sanitize_text_field($_POST['caf-filter-font-size']);
            update_post_meta($post_id, 'caf_filter_font_size', $caf_filter_font_size);
        }
        if (isset($_POST['caf-post-font'])) {
            $caf_post_font = sanitize_text_field($_POST['caf-post-font']);
            update_post_meta($post_id, 'caf_post_font', $caf_post_font);
        }
        if (isset($_POST['caf-post-title-transform'])) {
            $caf_post_title_transform = sanitize_text_field($_POST['caf-post-title-transform']);
            update_post_meta($post_id, 'caf_post_title_transform', $caf_post_title_transform);
        }
        if (isset($_POST['caf-post-title-font-size'])) {
            $caf_post_title_font_size = sanitize_text_field($_POST['caf-post-title-font-size']);
            update_post_meta($post_id, 'caf_post_title_font_size', $caf_post_title_font_size);
        }
        if (isset($_POST['caf-post-title-font-color'])) {
            $caf_post_title_font_color = sanitize_text_field($_POST['caf-post-title-font-color']);
            update_post_meta($post_id, 'caf_post_title_font_color', $caf_post_title_font_color);
        }
        if (isset($_POST['caf-special-post-class'])) {
            $caf_special_post_class = sanitize_text_field($_POST['caf-special-post-class']);
            update_post_meta($post_id, 'caf_special_post_class', $caf_special_post_class);
        }
        if (isset($_POST['caf-special-security'])) {
            $caf_special_security = sanitize_text_field($_POST['caf-special-security']);
            update_post_meta($post_id, 'caf_special_security', $caf_special_security);
        }
        if (isset($_POST['vertical-expand'])) {
            $tax_val = $_POST['vertical-expand'];
            update_post_meta($post_id, 'vertical-expand', $tax_val);
        } else {
            update_post_meta($post_id, 'vertical-expand', []);
        }
        $enhance = '0';
        if (isset($_POST['check-enhanced'])) {
            $enhance = $_POST['check-enhanced'];
        }
        update_post_meta($post_id, 'caf_enhance', $enhance);
        if (isset($_POST['caf-taxonomy'])) {
            $tax_val = $_POST['caf-taxonomy'];
            update_post_meta($post_id, 'caf_taxonomy', $tax_val);
        }
        if (isset($_POST['category-list-icon'])) {
            $terms_icon = $_POST['category-list-icon'];
            update_post_meta($post_id, 'caf_terms_icon', $terms_icon);
        }

        if (isset($_POST['caf-post-orders-by'])) {
            $caf_orders_by = sanitize_text_field($_POST['caf-post-orders-by']);
            update_post_meta($post_id, 'caf_post_orders_by', $caf_orders_by);
        }
        if (isset($_POST['caf-posts-order-type'])) {
            $caf_post_order_type = sanitize_text_field($_POST['caf-posts-order-type']);
            update_post_meta($post_id, 'caf_post_order_type', $caf_post_order_type);
        }
        if (isset($_POST['caf-prev-text'])) {
            $caf_prev_text = sanitize_text_field($_POST['caf-prev-text']);
            update_post_meta($post_id, 'caf_prev_text', $caf_prev_text);
        }
        if (isset($_POST['caf-next-text'])) {
            $caf_next_text = sanitize_text_field($_POST['caf-next-text']);
            update_post_meta($post_id, 'caf_next_text', $caf_next_text);
        }
        if (isset($_POST['caf-load-more-text'])) {
            $caf_load_more_text = sanitize_text_field($_POST['caf-load-more-text']);
            update_post_meta($post_id, 'caf_load_more_text', $caf_load_more_text);
        }
        if (isset($_POST['caf-pagination-status'])) {
            $pagination_status = sanitize_text_field($_POST['caf-pagination-status']);
            update_post_meta($post_id, 'caf_pagination_status', $pagination_status);
        }
        if (isset($_POST['sorting-status'])) {
            $sorting_status = sanitize_text_field($_POST['sorting-status']);
            update_post_meta($post_id, 'sorting_status', $sorting_status);
        }
        if (isset($_POST['caf-reset-button'])) {
            $caf_reset_button = sanitize_text_field($_POST['caf-reset-button']);
            update_post_meta($post_id, 'caf_reset_button', $caf_reset_button);
        }
        if (isset($_POST['active-filters-display'])) {
            $active_filters_display = sanitize_text_field($_POST['active-filters-display']);
            update_post_meta($post_id, 'active_filters_display', $active_filters_display);
        }
        if (isset($_POST['caf-post-desc-font'])) {
            $caf_post_desc_font = sanitize_text_field($_POST['caf-post-desc-font']);
            update_post_meta($post_id, 'caf_post_desc_font', $caf_post_desc_font);
        }
        if (isset($_POST['caf-post-desc-transform'])) {
            $caf_post_desc_transform = sanitize_text_field($_POST['caf-post-desc-transform']);
            update_post_meta($post_id, 'caf_post_desc_transform', $caf_post_desc_transform);
        }
        if (isset($_POST['caf-post-desc-font-size'])) {
            $caf_post_desc_font_size = sanitize_text_field($_POST['caf-post-desc-font-size']);
            update_post_meta($post_id, 'caf_post_desc_font_size', $caf_post_desc_font_size);
        }
        if (isset($_POST['caf-filter-more'])) {
            $caf_filter_more_btn = sanitize_text_field($_POST['caf-filter-more']);
            update_post_meta($post_id, 'caf_filter_more_btn', $caf_filter_more_btn);
        }
        if (isset($_POST['caf-filter-more-val'])) {
            $caf_filter_more_val = sanitize_text_field($_POST['caf-filter-more-val']);
            update_post_meta($post_id, 'caf_filter_more_val', $caf_filter_more_val);
        }
        if (isset($_POST['caf-filter-search'])) {
            $caf_filter_search = sanitize_text_field($_POST['caf-filter-search']);
            update_post_meta($post_id, 'caf_filter_search', $caf_filter_search);
        }
        if (isset($_POST['caf-filter-search-layout'])) {
            $caf_filter_search_layout = sanitize_text_field($_POST['caf-filter-search-layout']);
            update_post_meta($post_id, 'caf_filter_search_layout', $caf_filter_search_layout);
        }
        if (isset($_POST['default-all-text'])) {
            $default_all_text = sanitize_text_field($_POST['default-all-text']);
            update_post_meta($post_id, 'caf_default_all_text', $default_all_text);
        }
        if (isset($_POST['caf-want-to-check'])) {
            $caf_want_to_check = sanitize_text_field($_POST['caf-want-to-check']);
            update_post_meta($post_id, 'caf_want_to_check', $caf_want_to_check);
        }
        if (isset($_POST['caf-check-everything'])) {
            $caf_check_everything = sanitize_text_field($_POST['caf-check-everything']);
            update_post_meta($post_id, 'caf_check_everything', $caf_check_everything);
        }
        if (isset($_POST['caf-filter-relation'])) {
            $caf_filter_relation = sanitize_text_field($_POST['caf-filter-relation']);
            update_post_meta($post_id, 'caf_filter_relation', $caf_filter_relation);
        }
        if (isset($_POST['caf-read-more-text'])) {
            $caf_read_more_text = sanitize_text_field($_POST['caf-read-more-text']);
            update_post_meta($post_id, 'caf_read_more_text', $caf_read_more_text);
        }
        if (isset($_POST['caf-f-p-text'])) {
            $caf_f_p_text = sanitize_text_field($_POST['caf-f-p-text']);
            update_post_meta($post_id, 'caf_f_p_text', $caf_f_p_text);
        }
        if (isset($_POST['search-submit-button'])) {
            $caf_search_button = sanitize_text_field($_POST['search-submit-button']);
            update_post_meta($post_id, 'caf_search_button', $caf_search_button);
        }
        if (isset($_POST['caf-default-term'])) {
            $caf_default_term = sanitize_text_field($_POST['caf-default-term']);
            update_post_meta($post_id, 'caf_default_term', $caf_default_term);
        }
        if (isset($_POST['caf-cats-relation'])) {
            $caf_cats_relation = sanitize_text_field($_POST['caf-cats-relation']);
            update_post_meta($post_id, 'caf_cats_relation', $caf_cats_relation);
        }
        if (isset($_POST['caf-taxo-relation'])) {
            $caf_taxo_relation = sanitize_text_field($_POST['caf-taxo-relation']);
            update_post_meta($post_id, 'caf_taxo_relation', $caf_taxo_relation);
        }
        if (isset($_POST['caf-all-ed'])) {
            $caf_all_ed = sanitize_text_field($_POST['caf-all-ed']);
            update_post_meta($post_id, 'caf_all_ed', $caf_all_ed);
        }
        if (isset($_POST['caf-term-dy'])) {
            $caf_term_dy = sanitize_text_field($_POST['caf-term-dy']);
            update_post_meta($post_id, 'caf_term_dy', $caf_term_dy);
        }
        if (isset($_POST['caf-scroll-to-div'])) {
            $caf_scroll_to_div = sanitize_text_field($_POST['caf-scroll-to-div']);
            update_post_meta($post_id, 'caf_scroll_to_div', $caf_scroll_to_div);
        }
        if (isset($_POST['caf-scroll-to-div-desktop'])) {
            $caf_scroll_to_div_desktop = sanitize_text_field($_POST['caf-scroll-to-div-desktop']);
            update_post_meta($post_id, 'caf_scroll_to_div_desktop', $caf_scroll_to_div_desktop);
        }
        if (isset($_POST['caf-scroll-to-div-mobile'])) {
            $caf_scroll_to_div_mobile = sanitize_text_field($_POST['caf-scroll-to-div-mobile']);
            update_post_meta($post_id, 'caf_scroll_to_div_mobile', $caf_scroll_to_div_mobile);
        }
        if (isset($_POST['caf-hor-button-text'])) {
            $caf_hor_button_text = sanitize_text_field($_POST['caf-hor-button-text']);
            update_post_meta($post_id, 'caf_hor_button_text', $caf_hor_button_text);
        }
        if (isset($_POST['caf-post-author'])) {
            $caf_post_author = sanitize_text_field($_POST['caf-post-author']);
            update_post_meta($post_id, 'caf_post_author', $caf_post_author);
        }
        if (isset($_POST['caf-post-date'])) {
            $caf_post_date = sanitize_text_field($_POST['caf-post-date']);
            update_post_meta($post_id, 'caf_post_date', $caf_post_date);
        }
        if (isset($_POST['caf-term-parent-tab'])) {
            $caf_term_parent_tab = $_POST['caf-term-parent-tab'];
            update_post_meta($post_id, 'caf_term_parent_tab', $caf_term_parent_tab);
        }
        if (isset($_POST['caf-post-comments'])) {
            $caf_post_comments = sanitize_text_field($_POST['caf-post-comments']);
            update_post_meta($post_id, 'caf_post_comments', $caf_post_comments);
        }
        if (isset($_POST['caf-post-cats'])) {
            $caf_post_cats = sanitize_text_field($_POST['caf-post-cats']);
            update_post_meta($post_id, 'caf_post_cats', $caf_post_cats);
        }
        if (isset($_POST['caf-post-rd'])) {
            $caf_post_rd = sanitize_text_field($_POST['caf-post-rd']);
            update_post_meta($post_id, 'caf_post_rd', $caf_post_rd);
        }
        if (isset($_POST['caf-post-dsc'])) {
            $caf_post_dsc = sanitize_text_field($_POST['caf-post-dsc']);
            update_post_meta($post_id, 'caf_post_dsc', $caf_post_dsc);
        }
        if (isset($_POST['caf-post-title'])) {
            $caf_post_title = sanitize_text_field($_POST['caf-post-title']);
            update_post_meta($post_id, 'caf_post_title', $caf_post_title);
        }
        if (isset($_POST['caf-post-image'])) {
            $caf_post_image = sanitize_text_field($_POST['caf-post-image']);
            update_post_meta($post_id, 'caf_post_image', $caf_post_image);
        }
        if (isset($_POST['cum-css'])) {
            $cm_settings = sanitize_textarea_field($_POST['cum-css']);
            update_post_meta($post_id, 'caf_cum_css', $cm_settings);
        }
        if (isset($_POST['caf-post-date-format'])) {
            $caf_post_date_format = sanitize_textarea_field($_POST['caf-post-date-format']);
            update_post_meta($post_id, 'caf_post_date_format', $caf_post_date_format);
        }
    }
    public function tc_caf_pro_after_caf_pagi_type_row()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/appearance/pagination.php';
    }
    public function tc_caf_pro_after_caf_per_page_row()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/appearance/pagination-enable.php';
    }
    public function tc_caf_pro_after_caf_post_typo_row()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/typography/post-description-typo.php';
    }
    public function tc_caf_under_manage_filters_row_fun()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/layouts/multiple-checkbox-relation.php';
    }
    public function tc_caf_pro_after_caf_filter_color_row()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/appearance/filter-more-button.php';
    }
    public function tc_caf_in_import_tab_fun()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/import/import.php';
    }
    public function caf_duplicate_filter_as_draft()
    {
        global $wpdb;
        if (!(isset($_GET['post']) || isset($_POST['post']) || (isset($_REQUEST['action']) && 'caf_duplicate_filter_as_draft' == $_REQUEST['action']))) {
            wp_die('No Filter post to duplicate has been supplied!');
        }
        /*
         * Nonce verification
         */
        if (!isset($_GET['duplicate_nonce']) || !wp_verify_nonce($_GET['duplicate_nonce'], basename(__FILE__))) {
            return;
        }

        /*
         * get the original post id
         */
        $post_id = (isset($_GET['post']) ? absint($_GET['post']) : absint($_POST['post']));
        /*
         * and all the original post data then
         */
        $post = get_post($post_id);
        /*
         * if you don't want current user to be the new post author,
         * then change next couple of lines to this: $new_post_author = $post->post_author;
         */
        $current_user = wp_get_current_user();
        $new_post_author = $current_user->ID;
        /*
         * if post data exists, create the post duplicate
         */
        if (isset($post) && $post != null) {
            /*
             * new post data array
             */
            $args = array(
                'comment_status' => $post->comment_status,
                'ping_status' => $post->ping_status,
                'post_author' => $new_post_author,
                'post_content' => $post->post_content,
                'post_excerpt' => $post->post_excerpt,
                'post_name' => $post->post_name,
                'post_parent' => $post->post_parent,
                'post_password' => $post->post_password,
                'post_status' => 'draft',
                'post_title' => $post->post_title . "- Copy",
                'post_type' => $post->post_type,
                'to_ping' => $post->to_ping,
                'menu_order' => $post->menu_order,
            );
            /*
             * insert the post by wp_insert_post() function
             */
            $new_post_id = wp_insert_post($args);

            /*
             * get all current post terms ad set them to the new post draft
             */
            $taxonomies = get_object_taxonomies($post->post_type); // returns array of taxonomy names for post type, ex array("category", "post_tag");
            foreach ($taxonomies as $taxonomy) {
                $post_terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'slugs'));
                wp_set_object_terms($new_post_id, $post_terms, $taxonomy, false);
            }
            /*
             * duplicate all post meta just in two SQL queries
             */
            $post_meta_infos = $wpdb->get_results("SELECT meta_key, meta_value FROM $wpdb->postmeta WHERE post_id=$post_id");
            if (count($post_meta_infos) != 0) {
                $sql_query = "INSERT INTO $wpdb->postmeta (post_id, meta_key, meta_value) ";
                foreach ($post_meta_infos as $meta_info) {
                    $meta_key = $meta_info->meta_key;
                    if ($meta_key == '_wp_old_slug') {
                        continue;
                    }

                    $meta_value = addslashes($meta_info->meta_value);
                    $sql_query_sel[] = "SELECT $new_post_id, '$meta_key', '$meta_value'";
                }
                $sql_query .= implode(" UNION ALL ", $sql_query_sel);
                $wpdb->query($sql_query);
            }
            /*
             * finally, redirect to the edit post screen for the new draft
             */
            wp_redirect(admin_url('post.php?action=edit&post=' . $new_post_id));
            exit;
        } else {
            wp_die('Post creation failed, could not find original post: ' . $post_id);
        }
    }
    public function caf_after_filter_layout_fun($id, $b)
    {
        $caf_filter_search = 'off';
        $caf_f_p_text = 'Search Here....';
        $caf_search_button = "Search";
        $caf_filter_search_layout = 'search-layout1';
        if (get_post_meta($id, 'caf_search_button')) {
            $caf_search_button = get_post_meta($id, 'caf_search_button', true);
        }
        if (get_post_meta($id, 'caf_filter_search')) {
            $caf_filter_search = get_post_meta($id, 'caf_filter_search', true);
        }
        if (get_post_meta($id, 'caf_filter_search_layout')) {
            $caf_filter_search_layout = get_post_meta($id, 'caf_filter_search_layout', true);
        }
        if (get_post_meta($id, 'caf_f_p_text')) {
            $caf_f_p_text = get_post_meta($id, 'caf_f_p_text', true);
        }
        $caf_filter_search_layout1 = $caf_filter_search_layout . ".php";
        $template_path = "category-ajax-filter/layouts/filter/search/";
        $default_path = TC_CAF_PRO_PATH . "includes/layouts/filter/search/";
        if ($caf_filter_search == 'on') {
            $filepath = wcpt_get_template($caf_filter_search_layout1, "", $template_path, $default_path);
            if (file_exists($filepath)) {
                include $filepath;
            } else {
                echo "Search Layout is not Available.";
            }
        }
    }
    public function tc_caf_popup_option_fun($caf_link_target)
    {
        if ($caf_link_target == 'popup') {
            $sl = 'selected';
        }
        echo "<option value='popup' $sl>PopUp</option>";
    }
    public function tc_caf_after_caf_post_animation_tab_fun()
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/appearance/translation.php';
    }
    public function tc_caf_after_caf_post_terms_row_fun($terms)
    {
        include TC_CAF_PRO_PATH . 'admin/tabs/variables.php';
        include_once TC_CAF_PRO_PATH . 'admin/tabs/general/default-term.php';
    }
}
class CAF_PRO_FILTERS
{
    public function __construct()
    {
        add_action('admin_enqueue_scripts', array($this, 'tc_pro_caf_embedCssJs'));
        add_action('wp_ajax_get_filter_posts', array($this, 'get_filter_posts_pro'));
        add_action('wp_ajax_nopriv_get_filter_posts', array($this, 'get_filter_posts_pro'));
        add_action('wp_ajax_get_filter_post', array($this, 'get_filter_post_pro'));
        add_action('wp_ajax_nopriv_get_filter_post', array($this, 'get_filter_post_pro'));
        $caf_pro_class = new TC_CAF_PRO();
        if ($caf_pro_class->check_license() == 'Activated') {
            add_shortcode("caf_filter", array($this, "caf_pro_filter_call"));
        }
        add_filter('the_posts', array($this, 'conditionally_add_scripts_and_styles_pro'));
        add_action('wp_enqueue_scripts', array($this, 'tc_caf_enqueue_scripts_pro'),10);
        add_filter("tc_caf_filter_prev_text", array($this, "tc_caf_pro_filter_prev_text"), 70, 2);
        add_filter("tc_caf_filter_next_text", array($this, "tc_caf_pro_filter_next_text"), 70, 2);
    }
    public function tc_pro_caf_embedCssJs()
    {
        global $post_type, $hook_suffix;
        // echo $hook_suffix."<br/>";
        if ($post_type == "caf_posts") {
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');
            wp_enqueue_script('tc-caf-pro-script', TC_CAF_PRO_URL . 'admin/js/custom.js', array('jquery', 'wp-color-picker'));
            wp_localize_script('tc-caf-pro-script', 'tc_caf_ajax', array('ajax_url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('tc_caf_ajax_nonce'), 'plugin_path' => TC_CAF_PRO_URL, 'site_base_url' => site_url()));
            wp_enqueue_script('tc-caf-pro-script-ui', 'https://code.jquery.com/ui/1.12.1/jquery-ui.js', array('jquery'));
            wp_enqueue_style('tc-caf-font-awesome-all-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/all.min.css', '', TC_CAF_PRO_PLUGIN_VERSION);
            wp_enqueue_script('tc-caf-pro-builder-script', TC_CAF_PRO_URL . 'admin/js/custom-builder.js', array('jquery', 'wp-element'));
        }

        if ($hook_suffix == "caf_posts_page_caf_custom_post_layouts" || $hook_suffix == "caf_posts_page_caf_custom_filter_layouts") {
            wp_enqueue_script('tc-caf-pro-builder-script', TC_CAF_PRO_URL . 'admin/js/custom-builder.js', array('jquery', 'wp-element'));
            wp_localize_script('tc-caf-pro-builder-script', 'tc_caf_ajax', array('ajax_url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('tc_caf_ajax_nonce'), 'plugin_path' => TC_CAF_PRO_URL, 'site_base_url' => site_url()));
            wp_enqueue_style('tc-caf-font-awesome-all-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/all.min.css', '', TC_CAF_PRO_PLUGIN_VERSION);
        }
        if ($hook_suffix == "caf_posts_page_caf_addons") {
            wp_enqueue_script('tc-caf-pro-script', TC_CAF_PRO_URL . 'admin/js/addon.js', array('jquery', 'wp-color-picker'));
            wp_localize_script('tc-caf-pro-script', 'tc_caf_ajax', array('ajax_url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('tc_caf_ajax_nonce'), 'plugin_path' => TC_CAF_PRO_URL, 'site_base_url' => site_url()));
        }
    }
    public function caf_pro_filter_call($atts)
    {
        ob_start();
        $caf_filter = new CAF_front_filter_pro();
        static $b = 1;
        $atts = shortcode_atts(array(
            'id' => '',
        ), $atts);
        $id = $atts['id'];
        if (is_numeric($id)) {
           // do nothing - Old panel settings should work fine.
        } else {
            // Code responsible if filter made with builder
            if (strpos($id, 'caf_') === 0) { // Check if the string starts with 'caf_'
                $shortindex = substr($id, 4); // Extract the part after 'caf_'
                if (is_numeric($shortindex)) {
                   if(get_option('caf_builder_layouts_list')) { //Check if buildr layouts array is available/saved
                    $savedlayouts=get_option('caf_builder_layouts_list');
                    //var_dump($savedlayouts);
                    if(is_array($savedlayouts)) {
                        if(!isset($savedlayouts[$shortindex])) {
                            return 'Data does not exists.';
                        }
                        $layoutindexname=$savedlayouts[$shortindex]['key']; // get index name
                        if(get_option('caf_'.$layoutindexname."_".$shortindex)) {  //check if builder data is available/saved
                            $builderdata=get_option('caf_'.$layoutindexname."_".$shortindex);
                            // echo "<pre>";
                            // print_r($builderdata);
                            // echo "</pre>";
                            // Lets make functions only for builder layout
                            wp_enqueue_script('tc-caf-pro-builder-front-script', TC_CAF_PRO_URL . 'assets/js/builder-framework.js', array('jquery'));
                            wp_enqueue_style(
                                'caf-builder-style',  // Handle for the CSS
                                TC_CAF_PRO_URL . '/assets/css/dynamic-styles.css',  // URL of the CSS file
                                array(),  // Dependencies (empty array if none)
                                TC_CAF_PRO_PLUGIN_VERSION,  // Version number
                                'all'     // Media type (optional)
                            );
                            wp_dequeue_style('tc_caf-bootstrap-admin-style');
                            //wp_register_style('tc-caf-font-awesome-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/font-awesome.min.css', array(), TC_CAF_PRO_PLUGIN_VERSION, 'all');
                            wp_enqueue_style('tc-caf-font-awesome-all-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/all.min.css', '', TC_CAF_PRO_PLUGIN_VERSION);
                            include TC_CAF_PRO_PATH . 'includes/caf-builder-framework.php';
                            return;
                        }
                    }
                   }
                } else {
                    echo "$id does not have a numeric index after 'caf_'";
                }
            } else {
                echo "$id does not start with 'caf_'";
            }
        }


        if (!get_post_meta($id, 'caf_taxonomy')) {
            return "<h2 style='background: #333348;color: #fff;font-size: 14px;line-height: 18px;padding: 10px;margin: 0;width: 100%;display: inline-block;text-align: center;border: none;text-shadow: none;box-shadow: none;'>" . esc_html__('Please select Taxonomy from specific CAF Filter. It is required to properly work for your Filter.', 'category-ajax-filter-pro') . "</h2>";
        }
        if (!get_post_meta($id, 'caf_terms')) {
            return "<h2 style='background: #333348;color: #fff;font-size: 14px;line-height: 18px;padding: 10px;margin: 0;width: 100%;display: inline-block;text-align: center;border: none;text-shadow: none;box-shadow: none;'>" . esc_html__('Please select Categories/Terms from specific CAF Filter. It is required to properly work for your Filter.', 'category-ajax-filter-pro') . "</h2>";
        }
        if (get_post_meta($id, 'caf_taxonomy')) {
            $tax = get_post_meta($id, 'caf_taxonomy', true);
            if (!empty($tax) && !is_array($tax)) {
                $tax = array($tax);
                if (get_post_meta($id, 'caf_terms', true)) {
                    $terms_sel = get_post_meta($id, 'caf_terms', true);
                    $terms_sel_def = $terms_sel;
                    $terms_sel = array();
                    foreach ($terms_sel_def as $index => $trm) {
                        $terms_sel[] = get_post_meta($id, 'caf_taxonomy', true) . "___" . $trm;
                    }
                    update_post_meta($id, 'caf_taxonomy', $tax);
                    $tax = get_post_meta($id, 'caf_taxonomy', true);
                    update_post_meta($id, 'caf_terms', $terms_sel);
                }
            }
        }
        include TC_CAF_PRO_PATH . 'includes/front-variables.php';
        include TC_CAF_PRO_PATH . 'includes/script-and-styles.php';
        if (($id && !empty($id) && get_post_type($id) == 'caf_posts' && is_numeric($id))) {
            if ($caf_filter_layout == 'filter-layout3') {
                $cl = 'sidebar';
            } else {
                $cl = '';
            }
            $pcl = '';
            if ($caf_link_target == 'popup') {
                $pcl = 'popup-active';
            }
            $caf_filter_relation = 'IN';
            if ($caf_filter_layout == "multiple-checkbox") {
                $caf_filter_relation = 'IN';
                if (get_post_meta($id, 'caf_filter_relation')) {
                    $caf_filter_relation = get_post_meta($id, 'caf_filter_relation', true);
                }
            }
            if ($caf_filter_layout == "alphabetical-layout") {
                $trm = 'all';
                $trm = apply_filters('tc_caf_filter_default_alpha', $trm, $id);
            }
            if (!is_array($tax)) {
                $tax = explode(",", $tax);
            }
            $tax = implode(",", $tax);
            $postid = '';
            if (get_the_id()) {
                $postid = get_the_id();
            }
            //var_dump($trm);
            //echo $b;
            $handle = "tc-caf-dynamic-style-" . $caf_filter_layout . "_" . $b;
            wp_enqueue_style($handle, TC_CAF_PRO_URL . '/assets/css/dynamic-styles.css');
            setDynamicFilterCss($id, $handle, $caf_filter_layout, $b, 'shortcode');
            setDynamicFilterCss($id, $handle, $caf_filter_layout, $b, 'options');
            echo '<div id="caf-post-layout-container" class="caf-post-layout-container ' . esc_attr($cl) . '
     ' . esc_attr($caf_filter_layout) . ' ' . esc_attr($caf_post_layout) . ' ' . esc_attr($pcl) . '
     data-target-div' . esc_attr($b) . '"
     data-post-type="' . esc_attr($caf_cpt_value) . '"
     data-tax="' . esc_attr($tax) . '"
     data-terms="' . esc_attr($trm) . '"
     data-per-page="' . esc_attr($caf_per_page) . '"
     data-selected-terms="' . esc_attr($trm2) . '"
     data-filter-id="' . esc_attr($id) . '"
     data-post-layout="' . esc_attr($caf_post_layout) . '"
     data-filter-layout="' . esc_attr($caf_filter_layout) . '"
     data-target-div="data-target-div' . esc_attr($b) . '"
     data-relation="' . esc_attr($caf_filter_relation) . '"
     data-default-term="' . esc_attr($caf_default_term) . '"
     data-scroll="' . esc_attr($caf_scroll_to_div) . '"
     data-scroll-desk="' . esc_attr($caf_scroll_to_div_desktop) . '"
     data-scroll-mob="' . esc_attr($caf_scroll_to_div_mobile) . '"
     current-post-id="' . esc_attr($postid) . '"
     data-order-by="' . esc_attr($caf_post_orders_by_front) . '"
     data-order-type="' . esc_attr($caf_post_order_type_front) . '"
     active-filters="'.esc_attr($caf_reset_button_fr) .'"
     active-filters-style="'.esc_attr($active_filters_display_fr) .'"
     >';
            if ($caf_filter_status == 'on' && $caf_post_layout != "carousel-slider") {
                if ($caf_filter_layout) {
                    //$filepath=TC_CAF_PATH."includes/layouts/filter/".$caf_filter_layout.".php";
                    $flayout = $caf_filter_layout . ".php";
                    if (str_contains($caf_filter_layout, '_')) {
                        $flayout = "caf-builder-filter-layout.php";
                    } else {
                        $flayout = $caf_filter_layout . ".php";
                    }
                    $template_path = "category-ajax-filter/layouts/filter/";
                    $default_path = TC_CAF_PRO_PATH . "includes/layouts/filter/";

                    $filepath = wcpt_get_template($flayout, "", $template_path, $default_path);
                    if (file_exists($filepath)) {
                        //echo $caf_filter_layout;
                        if (($caf_filter_layout == "multiple-taxonomy-filter") || ($caf_filter_layout == "multiple-taxonomy-filter-hor") || ($caf_filter_layout == "multiple-taxonomy-filter-hor-modern") || ($caf_filter_layout == "parent-child-filter")) {
                            $trm = implode(",", $terms_sel_tax);
                        }
                        include $filepath;
                    } else {
                        echo "<div class='error-of-filter-layout error-caf'>" . esc_html__('Filter Layout is not Available.', 'category-ajax-filter-pro') . "</div>";
                    }
                }
            }
            if (str_contains($caf_post_layout, 'caf_pl') || str_contains($caf_filter_layout, 'caf_fl')) {
                setDynamicCafBuilderLayoutCss($id, $handle,$caf_filter_layout, $caf_post_layout, $b, 'shortcode');
            }
            else{
            setDynamicFilterCss($id, $handle, $caf_post_layout, $b, 'shortcode');
            }
            do_action('caf_manage_sorting',$id);
            echo "<div id='manage-ajax-response' class='caf-row'>";
            if ($caf_post_layout) {
                echo '<div class="status"><i class="fa fa-spinner" aria-hidden="true"></i></div>';
                echo '<div class="content"></div>';
            }
            echo "</div>";
            echo "</div>";
        } else {
            if (empty($id)) {
                echo "<div class='error-of-missing-id error-caf'>" . esc_html__('Nothing Found, Missing id as an argument.', 'category-ajax-filter-pro') . ' <a href="https://caf.trustyplugins.com/docs/documentation/getting-started/" target="_blank">' . esc_html__('See Documentation', 'category-ajax-filter-pro') . "</a></div>";
            } else {
                echo "<div class='error-of-missing-id error-caf'>" . esc_html__('Nothing Found, ID Mismatched.', 'category-ajax-filter-pro') . ' <a href="https://caf.trustyplugins.com/docs/documentation/getting-started/" target="_blank">' . esc_html__('See Documentation', 'category-ajax-filter-pro') . "</a></div>";
            }
        }
        $output = ob_get_contents();
        ob_end_clean();
        $b++;
        return $output;
    }
    public function insertBaseData($trms_per, $filter_id)
    {
        //var_dump($trms_per);
        if (!get_option("caf_performance_" . $filter_id)) {
            $clicks = (int) 0;
            $per_arr = array("clicks" => $clicks, array("cats" => $trms_per));
            update_option("caf_performance_" . $filter_id, $per_arr);
        } else {
            $opt_arr = get_option("caf_performance_" . $filter_id, true);
            foreach ($trms_per as $index => $tr) {
                if (!isset($opt_arr[0]['cats'][$index])) {
                    $opt_arr[0]['cats'][$index] = $tr;
                }
            }
            update_option("caf_performance_" . $filter_id, $opt_arr);
        }
    }
    public function initialAnalyticsData($terms_per, $filter_id, $caf_perform, $caf_perform_term)
    {
        if (!empty($caf_perform_term)) {
            $terms_per = array($caf_perform_term);
        }
        $trms_per = array();
        foreach ($terms_per as $term1) {
            if (strpos($term1, '___') !== false) {
                $ln = strpos($term1, "___");
                $tx = substr($term1, 0, $ln);
                $trm = substr($term1, $ln + 3);
                $trms_per[$tx][] = array("id" => $trm, "clicks" => (int) 0, "today" => array("date" => date("m.d.y"), "clicks" => (int) 0));
            }
        }
        echo $this->insertBaseData($trms_per, $filter_id);
        $opt_arr = get_option("caf_performance_" . $filter_id, true);
        if (!empty($caf_perform) && $caf_perform != 'filter-all' && $caf_perform != 'pagination') {
            $clks = (int) $opt_arr['clicks'];
            $clicks = $clks + 1;
            $opt_arr['clicks'] = $clicks;
            foreach ($trms_per as $index => $tr) {
                if (isset($opt_arr[0]['cats'][$index])) {
                    $cats_id = $opt_arr[0]['cats'][$index];
                    foreach ($cats_id as $i => $cat_id) {
                        if ($cat_id['id'] == $tr[0]['id']) {
                            //var_dump($cat_id);
                            $cat_id['clicks'] = $cat_id['clicks'] + 1;
                            if ($cat_id['today']['date'] == date("m.d.y")) {
                                $td_cl = $cat_id['today']['clicks'] + 1;
                            } else {
                                $opt_arr[0]['cats'][$index][$i]['today']['date'] = date("m.d.y");
                                $td_cl = 1;
                            }
                            $opt_arr[0]['cats'][$index][$i]['today']['clicks'] = $td_cl;
                            $opt_arr[0]['cats'][$index][$i]['clicks'] = $cat_id['clicks'];
                        }
                    }
                }
            }
            update_option("caf_performance_" . $filter_id, $opt_arr);
        }
    }
    public function get_filter_posts_pro()
    {
        ob_start();
        // echo "<pre>";
        // print_r($_POST['params']);
        // echo "</pre>";
        $filter_id = sanitize_text_field($_POST['params']['filter-id']);
        $caf_security = 'disable';
        if (get_post_meta($filter_id, "caf_special_security", true)) {
            $caf_security = get_post_meta($filter_id, "caf_special_security", true);
        }
        $caf_cats_relation = 'IN';
        if (get_post_meta($filter_id, "caf_cats_relation", true)) {
            $caf_cats_relation = get_post_meta($filter_id, "caf_cats_relation", true);
        }

        if ($caf_security == 'enable') {
            if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'tc_caf_ajax_nonce')) {
                die('Permission denied');
            }
        }
        /*** Default response ***/
        $response = [
            'status' => 500,
            'message' => 'Something is wrong, please try again later ...',
            'content' => false,
            'found' => 0,
        ];
        $caf_perform = '';
        if (isset($_POST['params']['caf-perform'])) {
            $caf_perform = sanitize_text_field($_POST['params']['caf-perform']);
        }
        $caf_perform_term = '';
        if (isset($_POST['params']['caf-perform-term'])) {
            $caf_perform_term = sanitize_text_field($_POST['params']['caf-perform-term']);
        }
        $tax = sanitize_text_field($_POST['params']['tax']);
        $post_type = sanitize_text_field($_POST['params']['post-type']);
        $term = sanitize_text_field($_POST['params']['term']);
        $page = intval($_POST['params']['page']);
        $per_page = intval($_POST['params']['per-page']);
        $caf_post_layout = sanitize_text_field($_POST['params']['caf-post-layout']);
        $target_div = sanitize_text_field($_POST['params']['data-target-div']);
        $caf_filter_layout = sanitize_text_field($_POST['params']['data-filter-layout']);
        $caf_relation = sanitize_text_field($_POST['params']['data-relation']);
        $caf_default_term = sanitize_text_field($_POST['params']['data-default-term']);
        $caf_crnt_id = sanitize_text_field($_POST['params']['current-post-id']);
        $caf_default_first = '';
        //date_default_timezone_set('NZ');
        //echo date("m.d.y");
        //var_dump($term,$tax);
        // var_dump($opt_arr,$term);
        $terms_per = explode(',', $term);
        $status = 'Disable';
        if (get_option('caf_enable_analytics_' . $filter_id)) {
            $status = get_option('caf_enable_analytics_' . $filter_id);
        }
        //echo $status;
        if ($status == 'Enable') {
            echo $this->initialAnalyticsData($terms_per, $filter_id, $caf_perform, $caf_perform_term);
        }
        $opt_arr = get_option("caf_performance_" . $filter_id, true);
        //   echo "<pre>";
        //   print_r($opt_arr);
        //   echo "/<pre>";
        if (isset($_POST['params']['first'])) {
            $caf_default_first = sanitize_text_field($_POST['params']['first']);
        }
        if ($caf_filter_layout == "multiple-checkbox") {
            $ope = "IN";
        } else if ($caf_filter_layout == "multiple-checkbox2") {
            $ope = $caf_relation;
            if ($ope == 'OR') {
                $ope = 'IN';
            }
        } else {
            $ope = $caf_cats_relation;
        }
        $ope = apply_filters('tc_caf_multiple_check_filter_relation', $ope, $filter_id);
        //echo $ope;
        //if($per_page=='-1') {$per_page='5';}
        /*** Check if term exists ***/
        $terms = explode(',', $term);
        if (!is_array($terms)) {
            $response = [
                'status' => 501,
                'message' => 'Term doesn\'t exist',
                'content' => 0,
            ];
            die(json_encode($response));
        } else {
            $tax = explode(',', $tax);
            //var_dump($tax);
            if ($terms == 'all') {
                $opr = "IN";
            } else {
                $opr = $ope;
            }
            //var_dump($terms);
            if (is_array($tax)) {
                //var_dump($terms);
                $trms = array();
                foreach ($terms as $term) {
                    if (strpos($term, '___') !== false) {
                        $ln = strpos($term, "___");
                        $tx = substr($term, 0, $ln);
                        $trm = substr($term, $ln + 3);
                        $trms[$tx][] = $trm;
                    }
                }
                $tx1 = array();
                foreach ($tax as $tx) {
                    if (isset($trms[$tx])) {
                        $tx1[] = array('taxonomy' => $tx, 'field' => 'term_id', 'terms' => $trms[$tx], 'operator' => $ope);
                    }
                }
            }
            if ($caf_default_first) {
                if ($caf_default_term) {
                    if ($caf_default_term != 'all') {
                        if (strpos($caf_default_term, '___') !== false) {
                            $ln = strpos($caf_default_term, "___");
                            $tx = substr($caf_default_term, 0, $ln);
                            $trm = substr($caf_default_term, $ln + 3);
                            $trms3[$tx] = $trm;
                        }
                        $tx1 = array();
                        $tx1[] = array('taxonomy' => $tx, 'field' => 'term_id', 'terms' => $trms3[$tx], 'operator' => $ope);
                    }
                }
            }
            $caf_taxo_relation = "OR";
            // echo $caf_filter_layout;
            if ($caf_filter_layout == "multiple-taxonomy-filter") {
                $caf_taxo_relation = "OR";
            } else if ($caf_filter_layout == "multiple-taxonomy-filter2") {
                if (get_post_meta($filter_id, 'caf_taxo_relation')) {
                    $caf_taxo_relation = get_post_meta($filter_id, 'caf_taxo_relation', true);
                }
            } else {
                $caf_taxo_relation = 'OR';
            }
            //echo $caf_taxo_relation;
            //var_dump($term);
            $tx1['relation'] = $caf_taxo_relation;
            $tax_qry = $tx1;
            $tax_qry = apply_filters('tc_caf_filter_posts_tax_query', $tax_qry, $filter_id, $terms);
        }
        $default_order_by = 'title';
        $default_order_by = apply_filters('tc_caf_filter_posts_order_by', $default_order_by);
        if (get_post_meta($filter_id, 'caf_post_orders_by')) {
            $caf_post_orders_by = get_post_meta($filter_id, 'caf_post_orders_by', true);
            $default_order_by = $caf_post_orders_by;
        }
        $default_order = "asc";
        $default_order = apply_filters('tc_caf_filter_posts_order', $default_order);
        if (get_post_meta($filter_id, 'caf_post_order_type')) {
            $caf_post_order_type = get_post_meta($filter_id, 'caf_post_order_type', true);
            $default_order = $caf_post_order_type;
        }
        if(isset($_POST['params']['data-order-by'])) {
            $default_order_by=$_POST['params']['data-order-by'];
        }
        if(isset($_POST['params']['data-order-type'])) {
            $default_order=$_POST['params']['data-order-type'];
        }

        /*** Setup query ***/
        $args = [
            'paged' => $page,
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => $per_page,
            'tax_query' => $tax_qry,
            'orderby' => $default_order_by,
            'order' => $default_order,
        ];
        if (isset($_POST['params']['search_string'])) {
            $search_string = sanitize_text_field($_POST['params']['search_string']);
            $args = array_merge($args, array('s' => $search_string));
        }
        if ($caf_filter_layout == "alphabetical-layout") {
            global $wpdb;
            if ($term == 'all') {
                $args = [
                    'paged' => $page,
                    'post_type' => $post_type,
                    'post_status' => 'publish',
                    'posts_per_page' => $per_page,
                    'orderby' => $default_order_by,
                    'order' => $default_order,
                ];
            } else {
                $first_char = $term;
                if ($first_char == '0-9') {
                    $first_char = '^[0-9]+';
                    $postids = $wpdb->get_col($wpdb->prepare("
SELECT      ID
FROM        $wpdb->posts
WHERE       SUBSTR($wpdb->posts.post_title,1,1) REGEXP %s and
$wpdb->posts.post_type='%2s'
ORDER BY    $wpdb->posts.post_title", $first_char, $post_type));
                } else {
                    $postids = $wpdb->get_col($wpdb->prepare("
SELECT      ID
FROM        $wpdb->posts
WHERE       SUBSTR($wpdb->posts.post_title,1,1) = %s and
$wpdb->posts.post_type='%2s'
ORDER BY    $wpdb->posts.post_title", $first_char, $post_type));
                }
                //var_dump($postids);
                if (!empty($postids)) {
                    $args = [
                        'paged' => $page,
                        'post_type' => $post_type,
                        'post_status' => 'publish',
                        'posts_per_page' => $per_page,
                        'post__in' => $postids,
                        'orderby' => $default_order_by,
                        'order' => $default_order,
                    ];
                    if (isset($_POST['params']['search_string'])) {
                        $search_string = sanitize_text_field($_POST['params']['search_string']);
                        $args = array_merge($args, array('s' => $search_string));
                    }
                } else {
                    $args = [];
                }
            }
        }

        $args = apply_filters('tc_caf_filter_posts_query', $args, $filter_id, $caf_crnt_id);
        $qry = new WP_Query($args);
        //   echo "<pre>";
        //   print_r($args);
        //   echo "</pre>";

        if (isset($_POST["params"]["load_more"])) {
            //do something
        } else {
            echo '<div class="status"></div>';
        }
        if ($caf_post_layout) {
            include_once TC_CAF_PRO_PATH . 'includes/front-functions.php';
            $layout = $caf_post_layout . ".php";

            if (str_contains($caf_post_layout, '_')) {

                $layout = "caf-builder-layout.php";
            } else {
                $layout = $caf_post_layout . ".php";
            }

            if (str_contains($caf_post_layout, 'elem_loop_')) {

                $filepath = TC_CAF_PRO_PATH . "includes/layouts/post/caf-elementor-loop-template.php";
                if (file_exists($filepath)) {
                    include $filepath;
                }
            } else {
                $template_path = "category-ajax-filter/layouts/post/";
                $default_path = TC_CAF_PRO_PATH . "includes/layouts/post/";
                $filepath = wcpt_get_template($layout, "", $template_path, $default_path);
                if (file_exists($filepath)) {
                    include $filepath;
                } else {
                    echo "<div class='error-of-post-layout error-caf'>" . esc_html('Post Layout is not Available.', 'tc_caf') . "</div>";
                    $response = [
                        'status' => 404,
                        'message' => 'No posts found',
                        //'content' =>'ok',
                    ];
                }
            }
        }
        //include_once TC_CAF_PATH.'includes/layouts/post/post-layout1.php';
        $response['content'] = ob_get_clean();
        die(json_encode($response));
        //die();
    }
    public function caf_performance()
    {
        return "ok";
    }
    public function get_filter_post_pro()
    {
        ob_start();
        //echo $_POST['nonce'];
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'tc_caf_ajax_nonce')) {
            die('Permission denied');
        }

        /*** Default response ***/
        $response = [
            'status' => 500,
            'message' => 'Something is wrong, please try again later ...',
            'content' => false,
            'found' => 0,
        ];
        $id = sanitize_text_field($_POST['id']);
        $args = [
            'p' => $id,
        ];
        $qry = new WP_Query($args);
        if ($qry->have_posts()) : while ($qry->have_posts()) : $qry->the_post();
                global $post;
                // $content=$post->post_content;
                //$content=wpautop($content);
                //echo $content;
                //add_filter( 'the_content', 'shortcode_unautop' );
                //echo do_shortcode(apply_filters('the_content', $post->post_content));
                //echo apply_filters( 'the_content', $content );
                // add_filter( 'the_content', 'do_shortcode', 11 );
                //echo the_content();
                echo preg_replace('#\[[^\]]+\]#', '', get_the_content());
            endwhile;
            wp_reset_postdata();
        else :
            echo "<div class='error-of-empty-result error-caf'>No Result Found</div>";
        endif;
        //$thispost = get_post( $id );
        //echo $thispost->post_content;
        $response = [
            'status' => 200,
            'message' => 'ok',
        ];
        //include_once TC_CAF_PATH.'includes/layouts/post/post-layout1.php';
        //$response['content'] = ob_get_clean();
        //die(json_encode($response));
        die();
    }
    public function conditionally_add_scripts_and_styles_pro($posts)
    {
        //var_dump($posts);
        if (empty($posts)) {
            return $posts;
        }

        $shortcode_found = false; // use this flag to see if styles and scripts need to be enqueued
        $short_id = array();
        foreach ($posts as $post) {
            if (stripos($post->post_content, '[caf_filter') !== false) {
                $str = get_string_between_pro($post->post_content, "[caf_filter id=", "]");
                if ($str) {
                    $short_ids = array();
                    if (strpos($str, "'") !== false) {
                        $short_ids = trim(str_replace("'", '', $str));
                    }
                    if (strpos($str, '"') !== false) {
                        $short_ids = trim(str_replace('"', '', $str));
                    }
                }
                
                //if (strpos($short_ids, 'caf_') === 0) {
                if (isset($short_ids) && strpos($short_ids, 'caf_') === 0) {    

                }
                else {
                $short_id[] = $short_ids;
                $shortcode_found = true; // bingo!
                }
                break;
            }
        }
        //var_dump($short_ids);
        //die;
        if ($shortcode_found) {
            //    var_dump($short_id);

            $caf_post_layout = 'post-layout1';
            $caf_filter_layout = 'filter-layout1';
            wp_enqueue_style('tc-caf-pro-common-style', TC_CAF_PRO_URL . 'assets/css/common/common.css', '', TC_CAF_PRO_PLUGIN_VERSION);
            $id = $short_id[0];
            $b = 1;
            if (get_post_meta($id, 'caf_post_layout')) {
                $caf_post_layout = get_post_meta($id, 'caf_post_layout', true);
            }
            if (get_post_meta($id, 'caf_filter_layout')) {
                $caf_filter_layout = get_post_meta($id, 'caf_filter_layout', true);
                $handle = "tc-caf-dynamic-style-" . $caf_filter_layout . "_" . $b;
                wp_enqueue_style($handle, TC_CAF_PRO_URL . 'assets/css/dynamic-styles.css');
                setDynamicFilterCss($id, $handle, $caf_filter_layout, $b, 'options');
                setDynamicFilterCss($id, $handle, $caf_filter_layout, $b, 'conditional');
                setDynamicFilterCss($id, $handle, $caf_post_layout, $b, 'conditional');
            }

            /*===========================================================
            ====================ENQUEUE POST LAYOUT CSS==================
            =============================================================*/
            $layout = $caf_post_layout . ".css";
            $filepath = get_stylesheet_directory() . "/category-ajax-filter/css/post/" . $layout;
            if (file_exists($filepath)) {
                wp_enqueue_style('tc-caf-pro-' . $caf_post_layout, get_stylesheet_directory_uri() . '/category-ajax-filter/css/post/"' . $layout, '', TC_CAF_PRO_PLUGIN_VERSION);
            } else {
                if (str_contains($caf_post_layout, 'elem_loop_')) {
                    // do nothing
                } else {
                    wp_enqueue_style('tc-caf-pro-' . $caf_post_layout, TC_CAF_PRO_URL . 'assets/css/post/"' . $layout, '', TC_CAF_PRO_PLUGIN_VERSION);
                }
            }
            /*===========================================================
            ====================ENQUEUE FILTER LAYOUT CSS==================
            =============================================================*/
            $flayout = $caf_filter_layout . ".css";
            $filepath = get_stylesheet_directory() . "/category-ajax-filter/css/filter/" . $flayout;
            if (file_exists($filepath)) {
                wp_enqueue_style('tc-caf-pro-' . $caf_filter_layout, get_stylesheet_directory_uri() . '/category-ajax-filter/css/filter/"' . $flayout, '', TC_CAF_PRO_PLUGIN_VERSION);
            } else {
                wp_enqueue_style('tc-caf-pro-' . $caf_filter_layout, TC_CAF_PRO_URL . 'assets/css/filter/"' . $flayout, '', TC_CAF_PRO_PLUGIN_VERSION);
            }

            /*===========================================================
            ====================ENQUEUE COMMON CSS==================
            =============================================================*/
            wp_enqueue_style('tc-caf-font-awesome-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/font-awesome.min.css', '', TC_CAF_PRO_PLUGIN_VERSION);
            wp_enqueue_style('tc-caf-font-awesome-all-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/all.min.css', '', TC_CAF_PRO_PLUGIN_VERSION);
            wp_enqueue_script('jquery');
            wp_enqueue_script('tc-caf-frontend-scripts-pro', TC_CAF_PRO_URL . 'assets/js/script.js', array('jquery'), TC_CAF_PRO_PLUGIN_VERSION);
        }
        return $posts;
    }
    public function tc_caf_enqueue_scripts_pro()
    {
        wp_register_script('tc-caf-frontend-scripts-pro', TC_CAF_PRO_URL . 'assets/js/script.js', array('jquery'), TC_CAF_PRO_PLUGIN_VERSION);
        wp_localize_script('tc-caf-frontend-scripts-pro', 'tc_caf_ajax', array('ajax_url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('tc_caf_ajax_nonce'), 'plugin_path' => TC_CAF_PRO_URL));
        for ($i = 1; $i <= 3; $i++) {
            wp_register_style('tc-caf-filter-layout' . $i, TC_CAF_PRO_URL . 'assets/css/filter/filter-layout' . $i . '.css', array(), TC_CAF_PRO_PLUGIN_VERSION, 'all');
        }
        for ($i = 1; $i <= 4; $i++) {
            wp_register_style('tc-caf-post-layout' . $i, TC_CAF_PRO_URL . 'assets/css/post/post-layout' . $i . '.css', array(), TC_CAF_PRO_PLUGIN_VERSION, 'all');
        }
        ///$d=apply_filters_ref_array('tc_caf_post_layouts', $layouts);
        wp_enqueue_style('tc-caf-pro-common-style', TC_CAF_PRO_URL . 'assets/css/common/common.css', '', TC_CAF_PRO_PLUGIN_VERSION);
        wp_register_style('tc-caf-font-awesome-style', TC_CAF_PRO_URL . 'assets/css/fontawesome/css/font-awesome.min.css', array(), TC_CAF_PRO_PLUGIN_VERSION, 'all');
        wp_enqueue_script('tc-caf-frontend-scripts-pro', TC_CAF_PRO_URL . 'assets/js/script.js', array('jquery'));
        //wp_enqueue_script('tc-caf-pro-builder-front-script', TC_CAF_PRO_URL . 'assets/js/custom-builder12a.js', array('jquery'));
    }
    public function tc_caf_pro_filter_prev_text($text, $filter_id)
    {
        $caf_prev_text = "Prev";
        if (get_post_meta($filter_id, 'caf_prev_text')) {
            $caf_prev_text = get_post_meta($filter_id, 'caf_prev_text', true);
        }
        return $caf_prev_text;
    }
    public function tc_caf_pro_filter_next_text($text, $filter_id)
    {
        $caf_next_text = "Next";
        if (get_post_meta($filter_id, 'caf_next_text')) {
            $caf_next_text = get_post_meta($filter_id, 'caf_next_text', true);
        }
        return $caf_next_text;
    }
    public function remove_class_filter($tag, $class_name = '', $method_name = '', $priority = 10)
    {
        global $wp_filter;
        // var_dump($wp_filter);
        // Check that filter actually exists first
        if (!isset($wp_filter[$tag])) {
            //echo "yes";
            return false;
        }
        /**
         * If filter config is an object, means we're using WordPress 4.7+ and the config is no longer
         * a simple array, rather it is an object that implements the ArrayAccess interface.
         *
         * To be backwards compatible, we set $callbacks equal to the correct array as a reference (so $wp_filter is updated)
         *
         * @see https://make.wordpress.org/core/2016/09/08/wp_hook-next-generation-actions-and-filters/
         */
        if (is_object($wp_filter[$tag]) && isset($wp_filter[$tag]->callbacks)) {
            // Create $fob object from filter tag, to use below
            $fob = $wp_filter[$tag];
            $callbacks = &$wp_filter[$tag]->callbacks;
        } else {
            $callbacks = &$wp_filter[$tag];
        }
        // Exit if there aren't any callbacks for specified priority
        if (!isset($callbacks[$priority]) || empty($callbacks[$priority])) {
            return false;
        }
        // Loop through each filter for the specified priority, looking for our class & method
        foreach ((array) $callbacks[$priority] as $filter_id => $filter) {
            // Filter should always be an array - array( $this, 'method' ), if not goto next
            if (!isset($filter['function']) || !is_array($filter['function'])) {
                continue;
            }
            // If first value in array is not an object, it can't be a class
            if (!is_object($filter['function'][0])) {
                continue;
            }
            // Method doesn't match the one we're looking for, goto next
            if ($filter['function'][1] !== $method_name) {
                continue;
            }
            // Method matched, now let's check the Class
            if (get_class($filter['function'][0]) === $class_name) {
                // WordPress 4.7+ use core remove_filter() since we found the class object
                if (isset($fob)) {
                    // Handles removing filter, reseting callback priority keys mid-iteration, etc.
                    $fob->remove_filter($tag, $filter['function'], $priority);
                } else {
                    // Use legacy removal process (pre 4.7)
                    unset($callbacks[$priority][$filter_id]);
                    // and if it was the only filter in that priority, unset that priority
                    if (empty($callbacks[$priority])) {
                        unset($callbacks[$priority]);
                    }
                    // and if the only filter for that tag, set the tag to an empty array
                    if (empty($callbacks)) {
                        $callbacks = array();
                    }
                    // Remove this filter from merged_filters, which specifies if filters have been sorted
                    unset($GLOBALS['merged_filters'][$tag]);
                }
                return true;
            }
        }
        return false;
    }
}








function wcpt_locate_template($template_name, $template_path = '', $default_path = '')
{
    // Set variable to search in woocommerce-plugin-templates folder of theme.
    if (!$template_path) :
        $template_path = 'category-ajax-filter-pro/layouts/post/';
    endif;
    // Set default plugin templates path.
    if (!$default_path) :
        $default_path = plugin_dir_path(__FILE__) . 'layouts/post/'; // Path to the template folder
    endif;
    // Search template file in theme folder.
    $template = locate_template(array(
        $template_path . $template_name,
        $template_name,
    ));
    // Get plugins template file.
    if (!$template) :
        $template = $default_path . $template_name;
    endif;
    return apply_filters('wcpt_locate_template', $template, $template_name, $template_path, $default_path);
}
function wcpt_get_template($template_name, $args = array(), $tempate_path = '', $default_path = '')
{
    if (is_array($args) && isset($args)) :
        extract($args);
    endif;
    $template_file = wcpt_locate_template($template_name, $tempate_path, $default_path);
    /*if ( ! file_exists( $template_file ) ){
    //    _doing_it_wrong( __FUNCTION__, sprintf( '<code>%s</code> does not exist.',
    // $template_file ), '1.0.0' );
    $file='not found';
    }
    else
    {
    $file=$template_file;
    }*/
    return $template_file;
}
// $licenseKey = get_option("CategoryAjaxFilterPro_lic_Key", "");
// $liceEmail = get_option("CategoryAjaxFilterPro_lic_email", "");
// CategoryAjaxFilterProBase::addOnDelete(function () {
//     delete_option("CategoryAjaxFilterPro_lic_Key");
// });
// if (CategoryAjaxFilterProBase::CheckWPPlugin($licenseKey, $liceEmail, $this->licenseMessage, $this->responseObj, __FILE__)) {
new CAF_PRO_admin_filters();
new CAF_PRO_ACTIONS();
new CAF_PRO_FILTERS();
//}
function caf_side_meta_box_pro()
{
?>
    <ul class='caf-pro-announcements'>
        <li>1. Upcoming Events.</li>
        <li class="button"><a href="https://trustyplugins.com" target="_blank"><span class="dashicons dashicons-visibility"></span> View Demo</a></li>
    </ul>
<?php
}
function setDynamicFilterCss($id, $handle, $caf_layout, $b, $type)
{
    static $d = array();
    //echo $type."==".$caf_layout."<br/>";
    if (in_array($caf_layout, $d)) {
        if ($type != "shortcode") {
            return;
        }
    }

    include TC_CAF_PRO_PATH . 'includes/front-variables.php';
    if ($type == "options") {
        wp_add_inline_style($handle, $cm_settings);
    }
    // if (str_contains($caf_layout, '_')) {
    //     include TC_CAF_PRO_PATH . '/includes/caf-builder-styles.php';
    // }
    if (str_contains($caf_post_layout, 'elem_loop_')) {
            include TC_CAF_PRO_PATH . '/includes/caf-elementor-styles.php';
    }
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
        case "alphabetical-layout":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/alphabetical-layout-css.php";
            break;
        case "multiple-checkbox":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/multiple-checkbox-css.php";
            break;
        case "tabfilter-layout1":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/tabfilter-layout1-css.php";
            break;
        case "multiple-taxonomy-filter":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/multiple-taxonomy-filter-css.php";
            break;
        case "multiple-taxonomy-filter-hor":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/multiple-taxonomy-filter-hor-css.php";
            break;
        case "multiple-taxonomy-filter-hor-modern":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/multiple-taxonomy-filter-hor-modern-css.php";
            break;
        case "parent-child-filter":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/parent-child-filter-css.php";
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
        case "post-layout5":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout5-css.php";
            break;
        case "post-layout6":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout6-css.php";
            break;
        case "post-layout7":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout7-css.php";
            break;
        case "carousel-slider":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/carousel-slider-css.php";
            break;
        case "post-layout9":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout9-css.php";
            break;
        case "post-layout10":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout10-css.php";
            break;
        case "post-layout11":
            include TC_CAF_PRO_PATH . "/includes/layouts/dynamic-css/post-layout11-css.php";
            break;
    }
    $d[] = $caf_layout;
}
function setDynamicCafBuilderLayoutCss($id, $handle,$caf_filter_layout,$caf_layout, $b, $type)
{
    static $d = array();
    //echo $type."==".$caf_layout."<br/>";
    if (in_array($caf_layout, $d)) {
        if ($type != "shortcode") {
            return;
        }
    }
    include TC_CAF_PRO_PATH . 'includes/front-variables.php';

    if (str_contains($caf_filter_layout, 'caf_fl')) {
        include TC_CAF_PRO_PATH . '/includes/layouts/dynamic-css/caf-builder-filter-layout-css.php';
    }
    if (str_contains($caf_post_layout, 'caf_pl')) {
            include TC_CAF_PRO_PATH . '/includes/layouts/dynamic-css/caf-builder-post-layout-css.php';
    }
   
  
    $d[] = $caf_layout;
}
add_filter('wp_list_categories', 'caf_cat_count_span');
function caf_cat_count_span($links)
{
    $links = str_replace('</a> (', '</a> <span class="count_link">(', $links);
    $links = str_replace(')', ')</span>', $links);
    return $links;
}
function camelCasetoCssString($styles)
{
    $css = '';
    foreach ($styles as $key => $st) {
        $css .= $key . ":" . $st . ";";
        $css = strtolower(preg_replace('/(?:[a-z]|[A-Z]+)\K(?=[A-Z]|\d+)/', '-', $css));
    }
    return $css;
}

                                        /* Start Post Layout Api Functions*/

if(current_user_can('manage_options')) {
add_action('rest_api_init','caf_post_layout_init_fun');
}
function caf_post_layout_init_fun(){
    register_rest_route('caf-custom-builder/v1', '/post-types/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_post_types',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-date/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_date',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-posts/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_posts',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/save-builder-layout2/', array(
        'methods' => 'POST',
        'callback' => 'caf_save_rest_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/layouts/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_layouts',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/options/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_rest_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/delete-options/', array(
        'methods' => 'GET',
        'callback' => 'caf_delete_rest_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/add-options/', array(
        'methods' => 'GET',
        'callback' => 'caf_add_rest_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/rename-layout-label/', array(
        'methods' => 'POST',
        'callback' => 'caf_rename_rest_layout',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-image-size/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_image_size',
        'permission_callback' => '__return_true',
    ));
}

function caf_get_post_types($data)
{
    $results = [];
    $post_types = get_post_types($args = array(), $output = 'names', $operator = 'and');
    foreach ($post_types  as $post_type) {
        $results[] = ['value' => $post_type, 'label' => $post_type];
    }
    $layouts = get_option('caf_custom_post_layout');
    $builder_index = $data['builder_index'];
    $title = $layouts[$builder_index]['key'];
    $title = "caf_pl_" . $title . "_" . $builder_index;
    $allData = get_option($title);
    echo json_encode(array("status" => "success", "results" => $results, "extra_data" => $allData['extra_data']));
}

function caf_get_date($data)
{
    $id = $data['id'];
    $format = $data['format'];
    $results = [];
    $dt = get_the_date($format, $id);
    $results = ["date" => $dt];
    echo json_encode(array("status" => "success", "results" => $results));
}

function get_all_meta($type)
{
    global $wpdb;
    $result = $wpdb->get_results($wpdb->prepare(
        "SELECT post_id,meta_key,meta_value FROM wp_posts,wp_postmeta WHERE post_type = %s
          AND wp_posts.ID = wp_postmeta.post_id",
        $type
    ), ARRAY_A);
    return $result;
}

function acf_all()
{
    $options = array();
    $acf = get_all_meta('acf');
    var_dump($acf);
    foreach ($acf as $key => $value) {
        $options['post_type'][$value['post_id']]['post_id'] = $value['post_id'];
        $test = substr($value['meta_key'], 0, 6);
        if ($test === 'field_') {
            $post_types = maybe_unserialize($value['meta_value']);
            $options['post_type'][$value['post_id']]['key'][] = $post_types['key'];
            $options['post_type'][$value['post_id']]['key'][] = $post_types['name'];
            $options['post_type'][$value['post_id']]['key'][] = $post_types['type'];
        }
        if ($value['meta_key'] == 'rule') {
            $post_types = maybe_unserialize($value['meta_value']);

            $options['post_type'][$value['post_id']]['post_types'] = $post_types['value'];
        }
    }
    return $options;
}

function caf_get_posts($data)
{
    $post_type = $data['post_type'];
    $builder_index = $data['builder_index'];
    $query = new WP_Query(array(
        'post_type' => $post_type,
        'post_status' => 'publish',
        'post_per_page' => -1
    ));

    $results = [];
    $taxo = get_object_taxonomies($post_type);
    $imageArray = [];
    while ($query->have_posts()) {
        global $post;
        $query->the_post();
        $post_id = get_the_ID();
        $excerpt = get_the_excerpt();
        $content = get_post_type_object($post_type);
        $post_url = get_permalink();
        $imageurl = get_the_post_thumbnail_url();
        $meta_fields = get_post_custom($post_id);
        $trms = [];
        if ($taxo) {
            foreach ($taxo as $tax) {
                $terms = wp_get_post_terms($post_id, $tax);
                $trms[$tax] = $terms;
            }
        }
        $imageArray = ["sizes" => get_intermediate_image_sizes()];
        foreach (get_intermediate_image_sizes() as $size) {
            $imageArray[$size] = get_the_post_thumbnail_url($post, $size);
        }
        $results[] = [
            "label" => get_the_title(),
            "value" => $post_id,
            "id" => $post_id,
            "key" => $post_id,
            'title' => get_the_title(),
            "description" => get_the_content(),
            "excerpt" => $excerpt,
            "url" => $post_url,
            "image" => $imageurl,
            "imageArray" => $imageArray,
            "taxonomies" => $taxo,
            "categories" => $trms,
            "author" => get_the_author(),
            "date" => get_the_date('d-m-y'),
            "meta_fields" => $meta_fields,
            "customtext" => "Custom text",
            "commentcount" => get_comments_number()

        ];
        $layouts = get_option('caf_custom_post_layout');
        $builder_index = $data['builder_index'];
        $title = $layouts[$builder_index]['key'];
        $title = "caf_pl_" . $title . "_" . $builder_index;
        $allData = get_option($title);
    }
    wp_reset_query();
    echo json_encode(array("status" => "success", "results" => $results, "extra_data" => $allData['extra_data']));
}

function caf_save_rest_option($data)
{
    ob_start();
    $data_layouts = json_decode($data['json_data']);
    $extra_data = json_decode($data['extraData']);
    $opt = 'caf_custom_post_layout';
    $index = $data['index'];
    $layouts = get_option($opt);
    $title = $layouts[$index]['key'];
    $title = "caf_pl_" . $title . "_" . $index;
    update_option($title, array("post_layout" => $data_layouts, "extra_data" => $extra_data));
    $updatedData = get_option($title);
    echo json_encode(array("status" => "success", "data_layouts" => $updatedData['post_layout'], "extra_data" => $updatedData['extra_data']));
}

function caf_get_layouts($data)
{
    ob_start();
    $layouts = [];
    if (get_option('caf_custom_post_layout')) {
        $layouts = get_option('caf_custom_post_layout');
        $layout_saved = [];
        foreach ($layouts as $key => $layout) {
            $title = $layout['key'];
            $title = "caf_pl_" . $title . "_" . $key;
            if (get_option($title)) {
                $layout_saved[$key] = true;
            } else {
                $layout_saved[$key] = false;
            }
        }
    }
    echo json_encode(array("status" => "success", "layouts" => $layouts, "layouts_saved" => $layout_saved));
}

function caf_get_rest_option($data)
{
    ob_start();
    $layouts = get_option('caf_custom_post_layout');
    $builder_index = $data['builder_index'];
    $layout = $layouts[$builder_index]['key'];
    $title = "caf_pl_" . $layout . "_" . $builder_index;
    if (get_option($title)) {
        $allData = get_option($title);
        echo json_encode(array("status" => "success", "layout" => $allData['post_layout'], "extra_data" => $allData['extra_data']));
    } else {
        echo json_encode(array("status" => "success", "layout" => null, "extra_data" => null));
    }
}

function caf_delete_rest_option($data)
{
    ob_start();
    $index = $data['index'];
    $options = get_option('caf_custom_post_layout');
    if ($options[$index]) {
        $layout = $options[$index]['key'];
        $title = "caf_pl_" . $layout . "_" . $index;
        unset($options[$index]);
        delete_option($title);
        update_option('caf_custom_post_layout', $options);
        echo json_encode(array("status" => "success", "layouts" => get_option('caf_custom_post_layout')));
    }
}

function caf_add_rest_option($data)
{
    ob_start();
    $opt = 'caf_custom_post_layout';
    $title = $data['title'];
    $key =   $data['title'];
    $key =   strtolower(str_replace(' ', '', $key));
    if (get_option($opt)) {
        $custom_layouts = get_option($opt);
        $custom_layouts[] = array("key" => $key, "label" => $title);
        update_option($opt, $custom_layouts);
    } else {
        $custom_layouts[] = array("key" => $key, "label" => $title);
        update_option($opt, $custom_layouts);
    }
    echo json_encode(array("status" => "success", "layouts" => get_option($opt)));
}

function caf_rename_rest_layout($data)
{
    ob_start();
    $index = $data['index'];
    $new_label = $data['title'];
    $options = get_option('caf_custom_post_layout');

    if ($options[$index]) {
        $options[$index]['label'] = $new_label;
        update_option('caf_custom_post_layout', $options);
        $updated_option = get_option('caf_custom_post_layout');
        echo json_encode(array("status" => "success", "title" => $updated_option[$index]));
    }
}

function caf_get_image_size($data){
    
    $res = json_decode($data['image-data']);
    $post_id = $res->post_id;
    $url = $res->url;
    $size = $res->size;
    $imageResult ="";
    $post_thumbnail_url = get_the_post_thumbnail_url($post_id, 'full');
    if ($post_thumbnail_url != "" ) {
        $imageResult = get_the_post_thumbnail( $post_id, $size );
    } else {
        if ($url) {
            $height = '150px ';
            $width  = '150px';
            $attachment_id = attachment_url_to_postid($url);
            $image_res = wp_get_attachment_image_src($attachment_id, $size);
            if(($attachment_id !='0') && ($image_res != false)){
                $width = $image_res[1].'px';
                $height= $image_res[2].'px';
                $imageResult = "<img src='" . $url . "' width=$width height=$height >";
            }
            else {
                $imageResult = "<img src='" . $url . "' width=$width height=$height >";
            }
        }else{
            $imageResult = "<img src='" . $url . "' width=$width height=$height >";
        }
    } 
    echo json_encode(array("status" => "success", "result" => $imageResult));
    
}

                                                /* Start Filter Layout Api Functions*/

if(current_user_can('manage_options')) {
add_action('rest_api_init', 'caf_post_filter_init_fun');
}
function caf_post_filter_init_fun()
{
    register_rest_route('caf-custom-builder/v1', '/add-filter-options/', array(
        'methods' => 'GET',
        'callback' => 'caf_add_rest_option_filter',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/filter-layouts/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_filter_layouts',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/delete-filter-options/', array(
        'methods' => 'GET',
        'callback' => 'caf_delete_filter_rest_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-taxonomy/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_taxonomy',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-terms/', array(
        'methods' => 'POST',
        'callback' => 'caf_get_terms',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/save-filter-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_save_filter_rest_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-filter-options/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_filter_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/rename-filter-layout-label/', array(
        'methods' => 'POST',
        'callback' => 'caf_rename_rest_filter_layout',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/verify-taxonomy-terms/', array(
        'methods' => 'GET',
        'callback' => 'caf_verify_taxonomy_terms',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-customfields/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_custom_fields',
        'permission_callback' => '__return_true',
    ));
   
}

function caf_get_custom_fields($data)
{
    $post_type = $data['post-type'];
    $query = new WP_Query(array(
        'post_type' => $post_type,
        'post_status' => 'publish',
        'post_per_page' => -1
    ));
    $results = [];
    while ($query->have_posts()) {
        global $post;
        $query->the_post();
        $post_id = get_the_ID();
        $meta_fields = get_post_custom($post_id);
        if ($meta_fields) {
            foreach ($meta_fields as $custom_field => $csVal) {
                $fieldObj = get_field_object($custom_field);
                $results[] = array("key" => $custom_field, "data" => $fieldObj);   
            }
        }

        break;
    }
    wp_reset_query();
    echo json_encode(array("status" => "success", "custom_fields" => $results));
}

function caf_verify_taxonomy_terms($data)
{
    $taxonomy = json_decode($data['taxonomy']);
    $taxonomyData = [];
    foreach ($taxonomy as $key => $value) {
        $terms = get_terms(array(
            'taxonomy'   => $value,
            'hide_empty' => false,
        ));
        $terms_ids  = [];
        if ($terms) {
            foreach ($terms as $term) {
                array_push($terms_ids, $term->term_id);
            }
            $taxonomyData[$value] = $terms_ids;
        } else {
            $taxonomyData[$value] = [];
        }
    }
    echo json_encode(array("status" => "success", "taxonomy_data" => $taxonomyData));
}
function caf_rename_rest_filter_layout($data)
{
    ob_start();
    $index = $data['index'];
    $new_label = $data['title'];
    $options = get_option('caf_custom_post_filter_layout');
    if ($options[$index]) {
        $options[$index]['label'] = $new_label;
        update_option('caf_custom_post_filter_layout', $options);
        $updated_option = get_option('caf_custom_post_filter_layout');
        echo json_encode(array("status" => "success", "title" => $updated_option[$index]));
    }
}
function caf_get_filter_option($data)
{
    ob_start();
    $filter_layouts = get_option('caf_custom_post_filter_layout');
    $index = $data['builder_index'];
    $title = $filter_layouts[$index]['key'];
    $filter_opt = "caf_fl_" . $title . "_" . $index;
    if (get_option($filter_opt)) {
        echo json_encode(array("status" => "success", "filter_data" => get_option($filter_opt)));
    } else {
        echo json_encode(array("status" => "success", "filter_data" => null));
    }
}
function caf_save_filter_rest_option($data)
{
    ob_start();
    $data_layouts = json_decode($data['json_data']);
    $extra_data = json_decode($data['extraData']);
    $alldata = array('filter_layout' => $data_layouts, 'extra_data' => $extra_data);
    $opt = 'caf_custom_post_filter_layout';
    $index = $data['index'];
    $layouts = get_option($opt);
    $title = $layouts[$index]['key'];
    $filter_opt = "caf_fl_" . $title . "_" . $index;
    if (get_option($filter_opt)) {
        update_option($filter_opt, $alldata);
    } else {
        update_option($filter_opt, $alldata);
    }
    echo json_encode(array("status" => "success", "filter_data" => get_option($filter_opt)));
}

function StyledTermData($out)
{

    $dom = new DOMDocument;
    $dom->loadHTML($out);

    $xpath = new DOMXPath($dom);

    // Select all <li> elements
    $liElements = $xpath->query('//li');

    foreach ($liElements as $li) {
        // Get the text content of the <a> tag
        $termName = $xpath->query('.//a', $li)->item(0)->nodeValue;
        if ($termName == 'undefined' || $termName == '') {
            return '0';
        }
        $classValue = $li->getAttribute('class');
        $numericValue = intval(preg_replace('/[^0-9]/', '', $classValue));

        // Get the count from the "(0)" span
        $count = $xpath->query('.//span', $li)->item(0)->nodeValue;

        // Create the new div element
        $newDiv = $dom->createElement('div');
        $newDiv->setAttribute('class', 'trusty-manage-bar-sec-label');

        // Create the label element
        $label = $dom->createElement('label');
        $label->setAttribute('for', 'category-list-id' . $numericValue);

        // Create the input element
        $input = $dom->createElement('input');
        $input->setAttribute('class', 'category-list check');
        $input->setAttribute('type', 'checkbox');
        $input->setAttribute('term-name', $termName);
        $input->setAttribute('name', 'category-list[]');
        $input->setAttribute('value', 'category___' . $numericValue);
        $input->setAttribute('id', 'category-list-id' . $numericValue);

        // Append elements
        $label->appendChild($input);
        $label->appendChild($dom->createTextNode($termName." ".$count));
        $newDiv->appendChild($label);

        // Create the font-awesome icon
        $icon = $dom->createElement('i');
        $icon->setAttribute('class', 'fa fa-cog caf-term-setting');
        $icon->setAttribute('aria-hidden', 'true');
        $li->setAttribute('count',$count);
        // Append the icon to the div
        $newDiv->appendChild($icon);
        $li->setAttribute('term-id',$numericValue);
        $ulElements = $xpath->query('.//ul', $li);
        if ($ulElements->length > 0) {
            $li->setAttribute('class', $li->getAttribute('class') . ' tc-caf-has-child');
            if (strpos($li->getAttribute('class'), 'tc-caf-has-child') !== false) {
                // Append the iconPlus element
                $iconPlus = $dom->createElement('i');
                $iconPlus->setAttribute('class', 'fa fa-plus caf-plus');
                $iconPlus->setAttribute('aria-hidden', 'true');
                $newDiv->appendChild($iconPlus);
            }
        }

        // Replace the original <li> content with the new div
        //$li->nodeValue = '';
        // $li->appendChild($newDiv);
        // $li->insertBefore($newDiv,$xpath->query('.//a', $li));
        $li->insertBefore($newDiv, $li->getElementsByTagName('a')->item(0));
    }

    // Output the modified HTML
    //echo $dom->saveHTML();
    $res = $dom->saveHTML();

    $stripped_html = strip_tags($res, '<li><input><a><ul><div><label><i><span>');
    return $stripped_html;
}
function caf_get_taxonomy($data)
{
    ob_start();
    $post_type = $data['post-type'];
    $taxonomy_names = get_object_taxonomies($post_type);
    $taxoData = [];
    foreach ($taxonomy_names as $taxo) {
        $data1 = "";
        $data1 .= "<ul class='each-tax-data $taxo' data-name='$taxo'>";
        $data1 .= "<div class='caf-term-title-main'>";
        $data1 .= "<h2 style='display:inline-block;width:100%;font-weight: 600;text-transform: capitalize;padding: 0;margin: 0;font-size:22px'>" . $taxo . "</h2>
        <div class='caf-terms-cat-btn'>
            <a class='select-all-btn' href='' style='color: rgb(253, 75, 42); text-decoration: underline;'>Select All</a>
            <div class='caf-btn-bdr'>|</div>
            <a class='deselect-btn' href='' style='color: rgb(0, 0, 0); text-decoration: none;'>Select None</a>
        </div>
        </div>
        <hr style='margin-top:0'>";
        $data1 .= '<div class="trusty-separate-bars"><div class="trusty-separate-bar tr-name">Name</div><div class="trusty-separate-bar tr-sett">Setting</div><div class="trusty-separate-bar tr-icon">Icon</div><div class="trusty-separate-bar tr-parent">Parent Dropdown <i class="fa fa-info-circle" aria-hidden="true"></i><span>This feature will only work if you use parent child category filter layout.</span></div></div>';
        $out = wp_list_categories(array(
            'echo' => '0',
            'show_count' => true,
            'use_desc_for_title' => false,
            'hide_empty' => false,
            'taxonomy' => $taxo,
            'order' => 'ASC',
            'orderby' => 'name',
            'title_li' => '',
            'style' => 'list',
        ));
         $res = StyledTermData($out);
        if ($res != '0') {
            $data1 .= $res;
        } else {
            $data1 .= $out;
        }
        $data1 .= "</ul>";

        $taxoData[] = array("key" => $taxo, "label" => $taxo, 'term_data' => $data1, "post_type" => $post_type);
    }

    $response = array("status" => "success", "taxonomy_list" => $taxoData);
    header('Content-Type: application/json');
    echo json_encode($response);
}


function caf_add_rest_option_filter($data)
{
    ob_start();
    $opt = 'caf_custom_post_filter_layout';
    $title = $data['title'];
    $key =    $data['title'];
    $key =    strtolower(str_replace(' ', '', $key));
    if (get_option($opt)) {
        $custom_layouts = get_option($opt);
        $custom_layouts[] = array("key" => $key, "label" => $title);
        update_option($opt, $custom_layouts);
    } else {
        $custom_layouts[] = array("key" => $key, "label" => $title);
        update_option($opt, $custom_layouts);
    }
    echo json_encode(array("status" => "success", "filter_layouts" => get_option($opt)));
}
function caf_get_filter_layouts($data)
{
    ob_start();
    $layouts = [];
    if (get_option('caf_custom_post_filter_layout')) {
        $layouts = get_option('caf_custom_post_filter_layout');
        $filter_saved = [];
        foreach ($layouts as $key => $filter) {
            $title = $filter['key'];
            $title = "caf_fl_" . $title . "_" . $key;
            if (get_option($title)) {
                $filter_saved[$key] = true;
            } else {
                $filter_saved[$key] = false;
            }
        }
    }
    echo json_encode(array("status" => "success", "filter_layouts" => $layouts, "filter_saved" => $filter_saved));
}

function caf_delete_filter_rest_option($data)
{
    ob_start();
    $index = $data['index'];
    $options = get_option('caf_custom_post_filter_layout');
    if ($options[$index]) {
        $layout = $options[$index]['key'];
        $title = "caf_fl_" . $layout . "_" . $index;
        unset($options[$index]);
        delete_option($title);
        update_option('caf_custom_post_filter_layout', $options);
        echo json_encode(array("status" => "success", "filter_layouts" => get_option('caf_custom_post_filter_layout')));
    }
}

                                        /* Start New Look Builder Layout Api Functions*/


if(current_user_can('manage_options')) {
    add_action('rest_api_init', 'caf_builder_layout_init_fun');
}

function caf_builder_layout_init_fun(){
   
    register_rest_route('caf-custom-builder/v1', '/get-layouts-list/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_layouts_list',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-post-types/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_post_types_list',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/delete-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_delete_layout_permissions',
        'permission_callback'=> '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/clone-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_clone_layout',
        'permission_callback'=> '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/export-default-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_export_default_layout',
        'permission_callback'=> '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/export-builder-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_export_builder_layout',
        'permission_callback'=> '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/clone-builder-layout/', array(
        'methods' => 'GET',
        'callback' => 'caf_clone_builder_layout',
        'permission_callback'=> '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/restore-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_restore_layout',
        'permission_callback'=> '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/delete-layout-permanent/', array(
        'methods' => 'POST',
        'callback' => 'caf_delete_layout_permanent',
        'permission_callback'=> '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/save-builder-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_save_builder_layout_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/delete-builder-layout/', array(
        'methods' => 'GET',
        'callback' => 'caf_delete_builder_layout',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/delete-builder-layout-permanent/', array(
        'methods' => 'GET',
        'callback' => 'caf_delete_builder_layout_permanent',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/restore-builder-layout/', array(
        'methods' => 'GET',
        'callback' => 'caf_restore_builder_layout',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-posts-list/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_posts_list',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-layout-data/', array(
        'methods' => 'POST',
        'callback' => 'caf_get_layout_data',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/move-to-trash/', array(
        'methods' => 'POST',
        'callback' => 'caf_move_to_trash',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/bulk-layouts-restore/', array(
        'methods' => 'POST',
        'callback' => 'caf_bulk_layouts_restore',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/bulk-layouts-delete-permanent/', array(
        'methods' => 'POST',
        'callback' => 'caf_bulk_layouts_delete_permanent',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/rename-builder-layout-label/', array(
        'methods' => 'POST',
        'callback' => 'caf_rename_builder_layout_label',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/update-builder-layout/', array(
        'methods' => 'POST',
        'callback' => 'caf_update_builder_layout_option',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-preview-posts/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_preview_posts',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('caf-custom-builder/v1', '/get-trash-layouts-list/', array(
        'methods' => 'GET',
        'callback' => 'caf_get_trash_layouts_list',
        'permission_callback' => '__return_true',
    ));
}
function caf_get_preview_posts($data){
    ob_start();
    $queryData = json_decode($data['query_data'],true);
    $queryArgs = $queryData['query'];
    $query = new WP_Query($queryArgs);
    $postsList = [];
    $taxo = get_object_taxonomies($post_type);
    $imageArray = [];
    while ($query->have_posts()) {
        global $post;
        $query->the_post();
        $post_id = get_the_ID();
        $excerpt = get_the_excerpt();
        $content = get_post_type_object($post_type);
        $post_url = get_permalink();
        $imageurl = get_the_post_thumbnail_url();
        $meta_fields = get_post_custom($post_id);

        $trms = [];
        if ($taxo) {
            foreach ($taxo as $tax) {
                $terms = wp_get_post_terms($post_id, $tax);
                $trms[$tax] = $terms;
            }
        }
        $imageArray = ["sizes" => get_intermediate_image_sizes()];
        $thumbnail_id = get_post_thumbnail_id($post_id);
        foreach ($imageArray['sizes'] as $size) {
            $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, $size);
            $imageArray[$size] = esc_url($thumbnail_url[0]);
        }
        $postsList[] = [
            "label" => get_the_title(),
            "value" => $post_id,
            "id" => $post_id,
            "key" => $post_id,
            'title' => get_the_title(),
            "description" => get_the_content(),
            "excerpt" => $excerpt,
            "url" => $post_url,
            "image" => $imageurl,
            "imageArray" => $imageArray,
            "taxonomies" => $taxo,
            "categories" => $trms,
            "author" => get_the_author(),
            "date" => get_the_date('d-m-y'),
            "meta_fields" => $meta_fields,
            "customtext" => "Custom text",
            "commentcount" => get_comments_number(),
        ];
    }
    wp_reset_query();
    $prev = false;
    $current_page = intval($queryArgs['paged']);
    if($current_page>1){
        $prev = true;
    }
    $nextbtn = false ;
   
    if($query->max_num_pages > $queryArgs['paged']){
        $nextbtn = true;
    }
    if($queryData['pagination_type'] == 'number' || $queryData['pagination_type'] == 'number2'){
        echo json_encode(array("status" => "success", "posts_list"=>$postsList,"next"=>$nextbtn,"load_more"=>$nextbtn,"current_page"=>$current_page,"prev"=>$prev,"total_page"=>$query->max_num_pages));
    }
    if($queryData['pagination_type'] =='load-more'){
        echo json_encode(array("status" => "success", "posts_list"=>$postsList,"load_more"=>$nextbtn,"current_page"=>$current_page,"total_page"=>$query->max_num_pages,"next"=>$nextbtn,"prev"=>$prev));
    }
}
function caf_update_builder_layout_option($data){
    ob_start();
    $layout_data = json_decode($data['layout_data']);
    $title = $data['layout_key'];
    update_option($title, $layout_data);
    echo json_encode(array("status" => "success", "layout_data"=>get_option($title)));
}
function caf_rename_builder_layout_label($data)
{
    ob_start();
    $index = $data['index'];
    $new_label = $data['label'];
    $options = get_option('caf_builder_layouts_list');

    if ($options[$index]) {
        $options[$index]['label'] = $new_label;
        update_option('caf_builder_layouts_list', $options);
        $updated_option = get_option('caf_builder_layouts_list');
        $title = "caf_".$options[$index]['key']."_".$index;
        if(get_option($title)){
            $newlayoutData = get_option($title);
            $newlayoutData->common_data->layout_name = $updated_option[$index]['label'];
            update_option($title,$newlayoutData);
            echo json_encode(array("status" => "success", "label" => $updated_option[$index]['label']));
        }else{
        echo json_encode(array("status" => "error", "msg" => "Data Not Updated"));
        }
    }
}
function caf_get_layout_data($data){
    //ob_start();
    $layout_key = $data['layout_key'];
    if(get_option($layout_key)){
        echo json_encode(array("status" => "success", "layout_data" => get_option($layout_key))); 
    }else{
        echo json_encode(array("status" => "error", "layout_data" => [], "message"=>"No Result Found")); 
    }
}
function caf_move_to_trash($data){
    $postIds = json_decode($data['post_ids']);
    $oldPanel =[];
    $builderPost =[];
    if(!empty($postIds)){
        foreach($postIds as $pid){
            if(str_contains($pid, 'bl_')){
                array_push($builderPost, preg_replace('/\D/', '', $pid));
            }else{
                array_push($oldPanel,$pid);
            }
        }
    
        if(!empty($oldPanel)){
            foreach ($oldPanel as $post_id) {
                if (get_post_status($post_id)) {
                    wp_trash_post($post_id);
                }
            }
        }

        if(!empty($builderPost)){
            foreach($builderPost as $index){
            $opt = 'caf_builder_layouts_list';
            $savedLayouts = get_option($opt);
            $savedLayouts[$index]['post_status']='trash';
            update_option($opt, $savedLayouts);
            }
        }
        echo json_encode(array("status" => "success","message"=>"Filters Trash Successfully")); 
    }else{
        echo json_encode(array("status" => "error", "message" => "Something went's Wrong")); 
    }
}
function caf_bulk_layouts_restore($data){
    $postIds = json_decode($data['post_ids']);
    $oldPanel =[];
    $builderPost =[];
    if(!empty($postIds)){
        foreach($postIds as $pid){
            if(str_contains($pid, 'bl_')){
                array_push($builderPost, preg_replace('/\D/', '', $pid));
            }else{
                array_push($oldPanel,$pid);
            }
        }
    
        if(!empty($oldPanel)){
            foreach ($oldPanel as $post_id) {
                if (get_post_status($post_id)) {
                    wp_untrash_post($post_id);
                }
            }
        }

        if(!empty($builderPost)){
            foreach($builderPost as $index){
            $opt = 'caf_builder_layouts_list';
            $savedLayouts = get_option($opt);
            $savedLayouts[$index]['post_status']='draft';
            update_option($opt, $savedLayouts);
            }
        }
        echo json_encode(array("status" => "success","message"=>"Filters Restored Successfully")); 
    }else{
        echo json_encode(array("status" => "error", "message" => "Something went's Wrong")); 
    }
}
function caf_bulk_layouts_delete_permanent($data){
    $postIds = json_decode($data['post_ids']);
    $oldPanel =[];
    $builderPost =[];
    if(!empty($postIds)){
        foreach($postIds as $pid){
            if(str_contains($pid, 'bl_')){
                array_push($builderPost, preg_replace('/\D/', '', $pid));
            }else{
                array_push($oldPanel,$pid);
            }
        }
    
        if(!empty($oldPanel)){
            foreach ($oldPanel as $post_id) {
                if (get_post_status($post_id)) {
                    wp_delete_post($post_id, true);
                }
            }
        }

        if(!empty($builderPost)){
            $options = get_option('caf_builder_layouts_list');
            foreach($builderPost as $index){
                if ($options[$index]) {   
                    $layout = $options[$index]['key'];
                    $title = "caf_" . $layout . "_" . $index;
                    unset($options[$index]);
                    delete_option($title);
                }
            }
            update_option('caf_builder_layouts_list', $options);
        }
        echo json_encode(array("status" => "success","message"=>"Filters Deleted Successfully")); 
    }else{
        echo json_encode(array("status" => "error", "message" => "Something went's Wrong")); 
    }
}

function caf_delete_layout_permissions($request) {
    $post_id = intval($request['post_id']);
    if (get_post_status($post_id)) {
        wp_trash_post($post_id);
        echo json_encode(array("status" => "success", 'message' => 'Post deleted successfully.'));
    }
    else {
       echo json_encode(array("status" => "error", 'message' => 'Failed to delete post.'));
    }
}
function duplicate_post($post_id) {
    // Get the original post
    $post = get_post($post_id);

    // If post doesn't exist, return
    if (!$post) {
        return;
    }

    // Set up the new post arguments
    $new_post = array(
        'post_title'    => $post->post_title .' -(Copy)',  // Modify title to indicate it's a copy
        'post_content'  => $post->post_content,
        'post_status'   => 'draft', // Set as draft, you can set as 'publish' too
        'post_author'   => $post->post_author,
        'post_type'     => $post->post_type,
        'post_excerpt'  => $post->post_excerpt,
        'post_category' => wp_get_post_categories($post_id), // Get the categories
    );

    // Insert the post into the database
    $new_post_id = wp_insert_post($new_post);

    // If you want to copy post meta
    $post_meta = get_post_meta($post_id);
    foreach ($post_meta as $key => $value) {
        if (is_array($value)) {
            $value = maybe_unserialize($value[0]);
        }
        update_post_meta($new_post_id, $key, $value);
    }

    // If the original post has featured image, copy it
    $thumbnail_id = get_post_thumbnail_id($post_id);
    if ($thumbnail_id) {
        set_post_thumbnail($new_post_id, $thumbnail_id);
    }
    $taxonomies = get_object_taxonomies($post->post_type); 
    if($taxonomies){
        foreach ($taxonomies as $taxonomy) {
            $terms = wp_get_post_terms($post_id, $taxonomy);
            wp_set_post_terms($new_post_id, wp_list_pluck($terms, 'term_id'), $taxonomy);
        }
    }
    return $new_post_id; // Return the new post ID
}
function caf_clone_layout($request) {
    $post_id = intval($request['post_id']);
    $new_post_id = duplicate_post($post_id);
    if ($new_post_id) {
    echo json_encode(array("status" => "success", 'message' => 'Filter Clone successfully.'));
    }
    else {
       echo json_encode(array("status" => "error", 'message' => 'Failed to clone filter.'));
    }
}

function caf_export_default_layout($request) {
    $post_id = intval($request['post_id']);
    $result['result'] = '';
    if ($post_id) {
        $meta = get_post_meta($post_id);
        $meta['result'] = 'success';
        $json = json_encode($meta);
        $file_path = TC_CAF_PRO_PATH . "admin/json/general.json"; 
        $file_url = TC_CAF_PRO_URL . "admin/json/general.json";
        $fh = fopen($file_path, 'w');
        if ($fh) {
            fwrite($fh, $json);
            fclose($fh);
            $result['result'] = 'success';
            $result['file'] = $file_url;
            $result['filename'] = "caf-{$post_id}.json";
            echo json_encode($result);
        } else {
            echo json_encode(array('result' => 'error', 'message' => 'Cannot write to file.'));
        }
    } else {
        echo json_encode(array('result' => 'error', 'message' => 'Invalid post ID.'));
    }






    // $post_id = intval($request['post_id']);
    // $result['result'] = '';
    // if ($post_id) {
    //     $postid = $post_id;
    //     $meta = get_post_meta($postid);
    //     $meta['result'] = 'success';
    //     $json = json_encode($meta);
    //     $file = TC_CAF_PRO_PATH . "admin/json/general.json";
    //     $fh = fopen($file, 'w') or die("can't open file");
    //     if (fwrite($fh, $json) == true) {
    //         fclose($fh);
    //         $result['result'] = 'success';
    //         $result['file'] = TC_CAF_PRO_URL . "admin/json/general.json";
    //         $result['filename'] = "caf-" . $postid;
    //         echo json_encode($result);
    //     }
    // }
    //wp_die();

    // $post = get_post($post_id);
    
    // if (!$post) {
    //     return new WP_Error('post_not_found', 'Post not found', array('status' => 404));
    // }

    // // Prepare post data
    // $meta = get_post_meta($post_id);
    // $categories = wp_get_post_categories($post_id, array('fields' => 'names'));
    // $tags = wp_get_post_tags($post_id, array('fields' => 'names'));
    // $attachments = get_attached_media('', $post_id);
    // $attachments_urls = array();

    // foreach ($attachments as $attachment) {
    //     $attachments_urls[] = wp_get_attachment_url($attachment->ID);
    // }

    // // Prepare the export data
    // $export_data = array(
    //     'post_id' => $post->ID,
    //     'post_title' => $post->post_title,
    //     'post_content' => $post->post_content,
    //     'post_excerpt' => $post->post_excerpt,
    //     'post_status' => $post->post_status,
    //     'post_date' => $post->post_date,
    //     'post_author' => get_the_author_meta('display_name', $post->post_author),
    //     'meta' => $meta,
    //     'categories' => $categories,
    //     'tags' => $tags,
    //     'attachments' => $attachments_urls,
    // );

    // // Encode the data into JSON format
    // $json_data = json_encode($export_data, JSON_PRETTY_PRINT);

    // // Set headers for JSON file download
    // header('Content-Type: application/json');
    // header('Content-Disposition: attachment; filename='.$post->post_title.'_'.$post_id . '.json"');
    // header('Content-Length: ' . strlen($json_data));

    // // Output the JSON data and exit
    // echo $json_data;
    // exit();
}
function caf_export_builder_layout($request) {
    $index = intval($request['index']);
    $options = get_option('caf_builder_layouts_list');
    if ($options[$index]) {   
        $layout = $options[$index]['key'];
        $layout_label =  $options[$index]['label'];
        $title = "caf_" . $layout . "_" . $index;
        if(get_option($title)){
        $baseLayoutData = get_option($title);
        $json_data = json_encode($baseLayoutData, JSON_PRETTY_PRINT);
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename='.$layout_label.'.json"');
        echo $json_data;
}else{
    echo json_encode(array("status" => "error", 'message' => 'Failed to export filter.'));
}
}else{
    echo json_encode(array("status" => "error", 'message' => 'Index id Not Found.'));
}
exit;

}

function caf_clone_builder_layout($request) {
    $index = intval($request['index']);
    $options = get_option('caf_builder_layouts_list');
    if ($options[$index]) {   
        $layout = $options[$index]['key'];
        $layout_label =  $options[$index]['label'];
        $title = "caf_" . $layout . "_" . $index;
        if(get_option($title)){
        $baseLayoutData = get_option($title);
        $copy_suffix = "_Copy";
        $new_layout_name = $layout_label.$copy_suffix;
        $layout_key = save_new_layout_list($new_layout_name);
        
        $prifix = "caf_";
        $new_layout_key = $prifix.$layout_key;
        $baseLayoutData->common_data->layout_key = $new_layout_key;
        $baseLayoutData->common_data->layout_name = $new_layout_name;
        update_option($new_layout_key, $baseLayoutData);
        echo json_encode(array("status" => "success", 'message' => 'Filter Clone successfully.',"key"=>$layout_key));
        }else{
            echo json_encode(array("status" => "error", 'message' => 'Failed to clone filter.'));
        }
    }else{
        echo json_encode(array("status" => "error", 'message' => 'Index id Not Found.'));
    }
}

function caf_delete_layout_permanent($request) {
    $post_id = intval($request['post_id']);
    if (wp_delete_post($post_id, true)) {
        echo json_encode(array("status" => "success", 'message' => 'Post deleted successfully.'));
    }
    else {
       echo json_encode(array("status" => "error", 'message' => 'Failed to delete post.'));
    }
}

function caf_restore_layout($request) {
    $post_id = intval($request['post_id']);
    if (get_post_status($post_id)) {
        wp_untrash_post($post_id);
        echo json_encode(array("status" => "success", 'message' => 'Post Restore successfully.'));
    }
    else {
       echo json_encode(array("status" => "error", 'message' => 'Failed to Restore Post.'));
    }
}

function caf_get_post_types_list(){
    $results = [];
    $post_types = get_post_types();
    foreach ($post_types  as $post_type) {
        $results[] = ['value' => $post_type, 'label' => $post_type];
    }
    echo json_encode(array("status" => "success", "post_types" => $results));
}
function  caf_get_layouts_list($data){
    $args = array(
        'post_type' => 'caf_posts',
        'posts_per_page' => -1, 
        'post_status' => array('publish','draft'),
    );
    $posts = get_posts($args);
    $opt = 'caf_builder_layouts_list';
    $blList = get_option($opt);
    $filteredBlList =[];
    if(!empty($blList)){
    $filteredBlList = array_filter($blList, function ($item) {
    return (!isset($item['post_status']) || $item['post_status'] !== 'trash');
    });
    }
    $results = [];
    if(!empty($posts)){
        foreach($posts as $post){
            $post->shortcode= "[caf_filter id='".$post->ID."']";
            $post->layout_source= "Old Panel";
            $post->list_index = "";
            $results[]= $post;
        }
        
    }
    if(!empty($filteredBlList)){
        foreach($filteredBlList as $key=>$layout){
                $title = "caf_".$layout['key']."_".$key;
                //$post_status ="false";
            // if(get_option($title)){
            //     $layoutData = get_option($title);
            //     //$post_status = $layoutData->common_data->layout_publish; 
            // }
            $layout['shortcode']= "[caf_filter id='caf_".$key."']";
            $layout['layout_source'] = "Builder";
            $layout['list_index'] = $key;
            $layout['ID']= "caf_".$layout['key']."_".$key;
            $layout['post_title']=$layout['label'];
            //$layout['post_status']=$post_status;
            $results[]= $layout;
        }
    }
    if(count($results)>0){   
        $perPage = isset($data['perPage']) ? (int)$data['perPage'] : 10;
        $currentPage = isset($data['page']) ? (int)$data['page'] : 1;
        $startIndex = ($currentPage - 1) * $perPage;
        $paginatedResults = array_slice($results, $startIndex, $perPage);
        $totalItems = count($results);
        $totalPages = ceil($totalItems / $perPage);
    echo json_encode(array("status" => "success", "layouts_list" => $paginatedResults,"current_page"=>$currentPage,"total_page"=>$totalPages,"total_filters"=>$totalItems));
    }
    else{
        echo json_encode(array("status" => "success", "layouts_list" => $results));
    }
}
function  caf_get_trash_layouts_list($data){
    $args = array(
        'post_type' => 'caf_posts',
        'posts_per_page' => -1, 
        'post_status' => array('trash'),
    );
    $posts = get_posts($args);
    $opt = 'caf_builder_layouts_list';
    $blList = get_option($opt);
    $filteredBlList =[];
    if(!empty($blList)){
    $filteredBlList = array_filter($blList, function ($item) {
    return ($item['post_status'] == 'trash');
    });
    }
    $results = [];
    if(!empty($posts)){
        foreach($posts as $post){
            $post->shortcode= "[caf_filter id='".$post->ID."']";
            $post->layout_source= "Old Panel";
            $post->list_index = "";
            $results[]= $post;
        }
        
    }
    if(!empty($filteredBlList)){
        foreach($filteredBlList as $key=>$layout){
                $title = "caf_".$layout['key']."_".$key;
                //$post_status ="false";
            // if(get_option($title)){
            //     $layoutData = get_option($title);
            //     //$post_status = $layoutData->common_data->layout_publish; 
            // }
            $layout['shortcode']= "[caf_filter id='caf_".$key."']";
            $layout['layout_source'] = "Builder";
            $layout['list_index'] = $key;
            $layout['ID']= "caf_".$layout['key']."_".$key;
            $layout['post_title']=$layout['label'];
            //$layout['post_status']=$post_status;
            $results[]= $layout;
        }
    }
    if(count($results)>0){   
        $perPage = isset($data['perPage']) ? (int)$data['perPage'] : 10;
        $currentPage = isset($data['page']) ? (int)$data['page'] : 1;
        $startIndex = ($currentPage - 1) * $perPage;
        $paginatedResults = array_slice($results, $startIndex, $perPage);
        $totalItems = count($results);
        $totalPages = ceil($totalItems / $perPage);
    echo json_encode(array("status" => "success", "layouts_list" => $paginatedResults,"current_page"=>$currentPage,"total_page"=>$totalPages,"total_trash_filters"=>$totalItems));
    }
    else{
        echo json_encode(array("status" => "success", "layouts_list" => $results));
    }
}
function caf_save_builder_layout_option($data)
{
    ob_start();
    $layout_data = json_decode($data['layout_data']);
    $layout_name = $layout_data->common_data->layout_name;
    $layout_key = save_new_layout_list($layout_name);
    $prifix = "caf_";
    $title =   $prifix.$layout_key ;
    $layout_data->common_data->layout_key = $title;
    update_option($title, $layout_data);
    echo json_encode(array("status" => "success", "layout_data"=>get_option($title),'layout_key'=>$title));
}
function save_new_layout_list($layout_name){
    ob_start();
    $opt = 'caf_builder_layouts_list';
    $title = $layout_name;
    $key =   $layout_name;
    $key =   strtolower(trim($key));
    $key =   str_replace(' ', '', $key);
    if (get_option($opt)) {
        $layouts = get_option($opt);
        $layouts[] = array("key" => $key, "label" => $title,"post_status"=>"draft");
        update_option($opt, $layouts);
    } else {
        $layouts[] = array("key" => $key, "label" => $title,"post_status"=>"draft");
        update_option($opt, $layouts);
    }
    $layoutsList = get_option($opt);
    $lastIndex = array_key_last($layoutsList);
    return $key."_".$lastIndex;
    // $lastIndex = array_key_last($layoutsList);
    // return $lastIndex;
}
function caf_delete_builder_layout($data)
{
    ob_start();
    $index = $data['index'];
    $options = get_option('caf_builder_layouts_list');
    if ($options[$index]) {
        $options[$index]['post_status']= "trash";
        update_option('caf_builder_layouts_list', $options);
        echo json_encode(array("status" => "success", "message" => "Layout Trashed Successfully"));
    }else{
        echo json_encode(array("status" => "success", "error" => "Layout Not Found"));
    }
}
function caf_delete_builder_layout_permanent($data)
{
    ob_start();
    $index = $data['index'];
    $options = get_option('caf_builder_layouts_list');
    if ($options[$index]) {
        $layout = $options[$index]['key'];
        $title = "caf_" . $layout . "_" . $index;
        unset($options[$index]);
        delete_option($title);
        update_option('caf_builder_layouts_list', $options);
        echo json_encode(array("status" => "success", "message" => "Layout Deleted Successfully"));
    }else{
        echo json_encode(array("status" => "success", "error" => "Layout Not Found"));
    }
}
function caf_restore_builder_layout($data)
{
    ob_start();
    $index = $data['index'];
    $options = get_option('caf_builder_layouts_list');
    if ($options[$index]) {
        $options[$index]['post_status']= "draft";
        update_option('caf_builder_layouts_list', $options);
        echo json_encode(array("status" => "success", "message" => "Layout Restored Successfully"));
    }else{
        echo json_encode(array("status" => "success", "error" => "Layout Not Found"));
    }
}
function caf_get_posts_list($data)
{
    $post_type = $data['post_type'];
    $query = new WP_Query(array(
        'post_type' => $post_type,
        'post_status' => 'publish',
        'post_per_page' => -1
    ));
    $postsList = [];
    $taxo = get_object_taxonomies($post_type);
    $imageArray = [];
    while ($query->have_posts()) {
        global $post;
        $query->the_post();
        $post_id = get_the_ID();
        $excerpt = get_the_excerpt();
        $content = get_post_type_object($post_type);
        $post_url = get_permalink();
        $imageurl = get_the_post_thumbnail_url();
        $meta_fields = get_post_custom($post_id);

        $trms = [];
        if ($taxo) {
            foreach ($taxo as $tax) {
                $terms = wp_get_post_terms($post_id, $tax);
                $trms[$tax] = $terms;
            }
        }
        $imageArray = ["sizes" => get_intermediate_image_sizes()];
        $thumbnail_id = get_post_thumbnail_id($post_id);
        foreach ($imageArray['sizes'] as $size) {
            $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, $size);
            $imageArray[$size] = esc_url($thumbnail_url[0]);
        }
        $postsList[] = [
            "label" => get_the_title(),
            "value" => $post_id,
            "id" => $post_id,
            "key" => $post_id,
            'title' => get_the_title(),
            "description" => get_the_content(),
            "excerpt" => $excerpt,
            "url" => $post_url,
            "image" => $imageurl,
            "imageArray" => $imageArray,
            "taxonomies" => $taxo,
            "categories" => $trms,
            "author" => get_the_author(),
            "date" => get_the_date('d-m-y'),
            "meta_fields" => $meta_fields,
            "customtext" => "Custom text",
            "commentcount" => get_comments_number(),
        ];
    }
    wp_reset_query();
    echo json_encode(array("status" => "success", "posts_list" => $postsList));
}


// add_shortcode('test_image_url','test_image_url');

// function test_image_url(){
//     ob_start();
//     $post_type ='post';
//     $query = new WP_Query(array(
//         'post_type' => $post_type,
//         'post_status' => 'publish',
//         'post_per_page' => -1
//     ));
//     $postsList = [];
//     $taxo = get_object_taxonomies($post_type);
//     $imageArray = [];
//     while ($query->have_posts()) {
//         global $post;
//         $query->the_post();
//         $post_id = get_the_ID();
//         $excerpt = get_the_excerpt();
//         $content = get_post_type_object($post_type);
//         $post_url = get_permalink();
//         $imageurl = get_the_post_thumbnail_url();
//         $meta_fields = get_post_custom($post_id);

//         $trms = [];
//         if ($taxo) {
//             foreach ($taxo as $tax) {
//                 $terms = wp_get_post_terms($post_id, $tax);
//                 $trms[$tax] = $terms;
//             }
//         }
//         $imageArray = ["sizes" => get_intermediate_image_sizes()];
//         $thumbnail_id = get_post_thumbnail_id($post_id);
//         foreach ($imageArray['sizes'] as $size) {
//             $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, $size);
//             $imageArray[$size] = esc_url($thumbnail_url[0]);
//         }
//         $postsList[] = [
//             "label" => get_the_title(),
//             "value" => $post_id,
//             "id" => $post_id,
//             "key" => $post_id,
//             'title' => get_the_title(),
//             "description" => get_the_content(),
//             "excerpt" => $excerpt,
//             "url" => $post_url,
//             "image" => $imageurl,
//             "imageArray" => $imageArray,
//             "taxonomies" => $taxo,
//             "categories" => $trms,
//             "author" => get_the_author(),
//             "date" => get_the_date('d-m-y'),
//             "meta_fields" => $meta_fields,
//             "customtext" => "Custom text",
//             "commentcount" => get_comments_number(),

//         ];
//     }
//     wp_reset_query();
//     echo "<pre>";
//     print_r($postsList);
//     echo "</pre>";
//     $output = ob_get_contents();
//     ob_end_clean();
//     return $output;
// }

/* start api for testing puspose*/
add_action('rest_api_init', function () {
    register_rest_route('caf-custom-builder/v1', '/upload-icon/', array(
        'methods' => 'POST',
        'callback' => 'handle_image_upload',
        'permission_callback' => '__return_true',
    ));
});

function handle_image_upload($data) 
{  
    ob_start();
        $plugin_dir = __DIR__;
        $base_url = home_url();
        $target_dir = $plugin_dir . '/loader-icons/';
        
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
    
        // Empty folder before saving new image
        // $files = glob($target_dir . '*'); // Get all files in the folder
        // foreach ($files as $file) {
        //     if (is_file($file)) {
        //         unlink($file); // Delete the files
        //     }
        // }
    
        // Handle file upload
        if (!empty($_FILES['file'])) {
            $file = $_FILES['file'];
            $file_name = basename($file['name']);
            $file_count = count(glob($target_dir . '*'));
            $new_file_name = 'caf-loader-img-' . ($file_count + 1).'.' . pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $target_file = $target_dir . $new_file_name;
            if (move_uploaded_file($file['tmp_name'], $target_file)) {  
                $path =  $base_url.'/wp-content/plugins/category-ajax-filter-pro/admin/loader-icons/'. $new_file_name;
            echo json_encode(array("status" => "success", "message" => "File uploaded successfully","fileName" => $file_name,"fileUrl" =>$path));
            } else {
                echo json_encode(array("status" => "error", "message" =>"Upload Failed"));
            }
        }else{
            echo json_encode(array("status" => "error", "message" =>"No File Provided"));
        }
}
/* end api for testing puspose*/

function modify_category_filter_menu() {
    global $submenu;
    $main_lic_key="CategoryAjaxFilterPro_lic_Key";
    $lic_key_name =Category_Ajax_Filter_Pro_Base::get_lic_key_param($main_lic_key);
    $LicKey=get_option($lic_key_name,"");
    $caf_addon_status=get_option('_addon_caf_bulider');
    if(!empty($LicKey) && $caf_addon_status == "Yes"){
        foreach ($submenu['edit.php?post_type=caf_posts'] as $key => $menu_item) {
            if ($menu_item[0] == 'Category Filter') {
                // Add custom query parameters to the URL
                $submenu['edit.php?post_type=caf_posts'][$key][2] = add_query_arg('builder', '1', $menu_item[2]);
            }
        }
    }
}
add_action('admin_menu', 'modify_category_filter_menu', 100); 