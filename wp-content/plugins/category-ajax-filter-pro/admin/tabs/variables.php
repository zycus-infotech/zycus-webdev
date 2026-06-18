<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
global $post;
$args = array(
    'public' => true,
);
$output = 'names';
$cpost_types = get_post_types($args, $output);
$pos = array_search('attachment', $cpost_types);
unset($cpost_types[$pos]);
$pos = array_search('popup', $cpost_types);
unset($cpost_types[$pos]);
$pos = array_search('post', $cpost_types);
unset($cpost_types[$pos]);
//$pos = array_search('product', $cpost_types);
//unset($cpost_types[$pos]);
ksort($cpost_types, SORT_ASC);
/*---- GENERAL TAB USED DEFAULT VARIABLES ----*/
$select = 'post';
$tax = 'category';
$terms_sel = array();
/*---- APPEARANCE TAB USED DEFAULT VARIABLES ----*/
$caf_sec_bg_color = "#ffffff00";
$caf_filter_status = 'on';
$caf_filter_layout = 'filter-layout1';
$caf_filter_primary_color = '#fff';
$caf_filter_sec_color = '#262626';
$caf_filter_sec_color2 = '#fcb040';
$caf_post_primary_color = '#262626';
$caf_post_sec_color = '#fcb040';
$caf_post_sec_color2 = '#262626';
$caf_post_layout = 'post-layout1';
$caf_col_opt = array("caf_col_desktop_large" => '3', "caf_col_desktop" => '3', "caf_col_tablet" => '2', "caf_col_mobile" => '1');
$caf_image_size = "large";
$caf_post_image_overlay_color = '#23282d';
$caf_post_animation = 'animate-off';
$caf_empty_res = "No Result.";
$caf_link_target = "new_window";
$caf_per_page = '3';
$caf_pagi_type = 'number';
/*---- TYPOGRAPHY TAB USED DEFAULT VARIABLES ----*/
$caf_filter_font = "inherit";
$caf_filter_transform = "capitalize";
$caf_filter_font_size = '12';
$caf_post_font = "inherit";
$caf_post_title_transform = "capitalize";
$caf_post_title_font_size = '12';
$caf_post_title_font_color = '#23282d';
$caf_post_desc_font_size = '12';
$caf_post_desc_font_color = '#23282d';
/*---- ADVANCED TAB USED DEFAULT VARIABLES ----*/
$caf_special_post_class = '';
$caf_special_security = 'disable';
/*---- GENERAL TAB SUBMITTED VARIABLE VALUES ----*/
//echo $post->ID;


//var_dump($post);
if (isset($GLOBALS['post'])) {
if (get_post_meta($post->ID, 'caf_cpt_value')) {
    $select = get_post_meta($post->ID, 'caf_cpt_value', true);
}
if (get_post_meta($post->ID, 'caf_taxonomy')) {
    $tax = get_post_meta($post->ID, 'caf_taxonomy', true);
    //var_dump($tax);
    if (class_exists("TC_CAF_PRO")) {
        if (!empty($tax) && !is_array($tax)) {
            $tax = array($tax);
            if (get_post_meta($post->ID, 'caf_terms', true)) {
                $terms_sel = get_post_meta($post->ID, 'caf_terms', true);
                $terms_sel_def = $terms_sel;
                foreach ($terms_sel_def as $index => $trm) {
                    $terms_sel[] = get_post_meta($post->ID, 'caf_taxonomy', true) . "___" . $trm;
                }
                update_post_meta($post->ID, 'caf_taxonomy', $tax);
                $tax = get_post_meta($post->ID, 'caf_taxonomy', true);
                update_post_meta($post->ID, 'caf_terms', $terms_sel);
            }
        }
    }
}
if (get_post_meta($post->ID, 'caf_terms')) {
    $terms_sel = get_post_meta($post->ID, 'caf_terms', true);
}
/*---- APPEARANCE TAB SUBMITTED VARIABLE VALUES ----*/
if (get_post_meta($post->ID, 'caf_sec_bg_color')) {
    $caf_sec_bg_color = get_post_meta($post->ID, 'caf_sec_bg_color', true);
}
if (get_post_meta($post->ID, 'caf_filter_status')) {
    $caf_filter_status = get_post_meta($post->ID, 'caf_filter_status', true);
}
if (get_post_meta($post->ID, 'caf_filter_layout')) {
    $caf_filter_layout = get_post_meta($post->ID, 'caf_filter_layout', true);
}
if (get_post_meta($post->ID, 'caf_filter_primary_color')) {
    $caf_filter_primary_color = get_post_meta($post->ID, 'caf_filter_primary_color', true);
}
if (get_post_meta($post->ID, 'caf_filter_sec_color')) {
    $caf_filter_sec_color = get_post_meta($post->ID, 'caf_filter_sec_color', true);
}
if (get_post_meta($post->ID, 'caf_filter_sec_color2')) {
    $caf_filter_sec_color2 = get_post_meta($post->ID, 'caf_filter_sec_color2', true);
}
if (get_post_meta($post->ID, 'caf_post_layout')) {
    $caf_post_layout = get_post_meta($post->ID, 'caf_post_layout', true);
}
if (get_post_meta($post->ID, 'caf_col_opt')) {
    $caf_col_opt = get_post_meta($post->ID, 'caf_col_opt', true);
}
if (get_post_meta($post->ID, 'caf_post_primary_color')) {
    $caf_post_primary_color = get_post_meta($post->ID, 'caf_post_primary_color', true);
}
if (get_post_meta($post->ID, 'caf_post_sec_color')) {
    $caf_post_sec_color = get_post_meta($post->ID, 'caf_post_sec_color', true);
}
if (get_post_meta($post->ID, 'caf_post_sec_color2')) {
    $caf_post_sec_color2 = get_post_meta($post->ID, 'caf_post_sec_color2', true);
}
if (get_post_meta($post->ID, 'caf_image_size')) {
    $caf_image_size = get_post_meta($post->ID, 'caf_image_size', true);
}
if (get_post_meta($post->ID, 'caf_post_animation')) {
    $caf_post_animation = get_post_meta($post->ID, 'caf_post_animation', true);
}
if (get_post_meta($post->ID, 'caf_empty_res')) {
    $caf_empty_res = get_post_meta($post->ID, 'caf_empty_res', true);
}
if (get_post_meta($post->ID, 'caf_link_target')) {
    $caf_link_target = get_post_meta($post->ID, 'caf_link_target', true);
}
if (get_post_meta($post->ID, 'caf_per_page')) {
    $caf_per_page = get_post_meta($post->ID, 'caf_per_page', true);
}
if (get_post_meta($post->ID, 'caf_pagination_type')) {
    $caf_pagi_type = get_post_meta($post->ID, 'caf_pagination_type', true);
}
/*---- TYPOGRAPHY TAB SUBMITTED VARIABLE VALUES ----*/
if (get_post_meta($post->ID, 'caf_filter_font')) {
    $caf_filter_font = get_post_meta($post->ID, 'caf_filter_font', true);
}
if (get_post_meta($post->ID, 'caf_filter_transform')) {
    $caf_filter_transform = get_post_meta($post->ID, 'caf_filter_transform', true);
}
if (get_post_meta($post->ID, 'caf_filter_font_size')) {
    $caf_filter_font_size = get_post_meta($post->ID, 'caf_filter_font_size', true);
}
if (get_post_meta($post->ID, 'caf_post_font')) {
    $caf_post_font = get_post_meta($post->ID, 'caf_post_font', true);
}
if (get_post_meta($post->ID, 'caf_post_title_transform')) {
    $caf_post_title_transform = get_post_meta($post->ID, 'caf_post_title_transform', true);
}
if (get_post_meta($post->ID, 'caf_post_title_font_size')) {
    $caf_post_title_font_size = get_post_meta($post->ID, 'caf_post_title_font_size', true);
}
if (get_post_meta($post->ID, 'caf_post_title_font_color')) {
    $caf_post_title_font_color = get_post_meta($post->ID, 'caf_post_title_font_color', true);
}
if (get_post_meta($post->ID, 'caf_post_desc_font_size')) {
    $caf_post_desc_font_size = get_post_meta($post->ID, 'caf_post_desc_font_size', true);
}
if (get_post_meta($post->ID, 'caf_post_desc_font_color')) {
    $caf_post_desc_font_color = get_post_meta($post->ID, 'caf_post_desc_font_color', true);
}
/*---- ADVANCED TAB SUBMITTED VARIABLE VALUES ----*/
if (get_post_meta($post->ID, 'caf_special_post_class')) {
    $caf_special_post_class = get_post_meta($post->ID, 'caf_special_post_class', true);
}
if (get_post_meta($post->ID, 'caf_special_security')) {
    $caf_special_security = get_post_meta($post->ID, 'caf_special_security', true);
}
//echo "post type ".$select;
//echo "taxonomy ".$tax;
}



if (isset($type) && $type == "conditional") {
    $post = new stdClass();
    $post->ID = $id;
} else {
    global $post;
}
$caf_post_orders_by = 'title';
$caf_post_order_type = 'asc';
$caf_prev_text = 'Prev';
$caf_next_text = 'Next';
$caf_load_more_text = 'Load More';
$caf_pagination_status = 'on';
$sorting_status = 'on';
$caf_post_desc_font = 'inherit';
$caf_post_desc_transform = 'capitalize';
$caf_post_desc_font_size = '12';
$caf_filter_more_btn = 'off';
$caf_filter_more_val = '4';
$caf_filter_search = 'off';
$caf_reset_button='on';
$active_filters_display='without_tax';
$caf_filter_search_layout = 'search-layout1';
$default_all_text = 'All';
$caf_want_to_check = "I want to check out";
$caf_check_everything = 'Everything';
$caf_filter_relation = "OR";
$caf_read_more_text = 'Read More';
$caf_f_p_text = 'Search Here....';
$caf_default_term = '';
$caf_cats_relation = "IN";
$caf_taxo_relation = "OR";
$caf_all_ed = "enable";
$caf_term_dy = 'enable';
$caf_scroll_to_div = 'desktop';
$caf_scroll_to_div_desktop = "-100";
$caf_scroll_to_div_mobile = "-100";
$caf_hor_button_text = "Filter";
$caf_post_author = "show";
$caf_post_date = "show";
$caf_post_comments = "show";
$caf_post_cats = "show";
$caf_post_rd = "show";
$caf_post_dsc = "show";
$caf_post_title = "show";
$caf_post_image = "show";
$caf_post_date_format = "d, M Y";
$caf_terms_icon = '';
$caf_search_button = "Search";
$cm_settings = '';
$caf_term_parent_tab = '';
//var_dump($post);
if (isset($GLOBALS['post'])) {
  
    if (get_post_meta($post->ID, 'caf_term_parent_tab')) {
        $caf_term_parent_tab = get_post_meta($post->ID, 'caf_term_parent_tab', true);
    }
    if (get_post_meta($post->ID, 'caf_terms_icon')) {
        $caf_terms_icon = get_post_meta($post->ID, 'caf_terms_icon', true);
    }
    if (get_post_meta($post->ID, 'caf_post_orders_by')) {
        $caf_post_orders_by = get_post_meta($post->ID, 'caf_post_orders_by', true);
    }
    if (get_post_meta($post->ID, 'caf_post_order_type')) {
        $caf_post_order_type = get_post_meta($post->ID, 'caf_post_order_type', true);
    }
    if (get_post_meta($post->ID, 'caf_prev_text')) {
        $caf_prev_text = get_post_meta($post->ID, 'caf_prev_text', true);
    }
    if (get_post_meta($post->ID, 'caf_next_text')) {
        $caf_next_text = get_post_meta($post->ID, 'caf_next_text', true);
    }
    if (get_post_meta($post->ID, 'caf_load_more_text')) {
        $caf_load_more_text = get_post_meta($post->ID, 'caf_load_more_text', true);
    }
    if (get_post_meta($post->ID, 'caf_pagination_status')) {
        $caf_pagination_status = get_post_meta($post->ID, 'caf_pagination_status', true);
    }
    if (get_post_meta($post->ID, 'sorting_status')) {
        $sorting_status = get_post_meta($post->ID, 'sorting_status', true);
    }
    if (get_post_meta($post->ID, 'caf_post_desc_font')) {
        $caf_post_desc_font = get_post_meta($post->ID, 'caf_post_desc_font', true);
    }
    if (get_post_meta($post->ID, 'caf_post_desc_transform')) {
        $caf_post_desc_transform = get_post_meta($post->ID, 'caf_post_desc_transform', true);
    }
    if (get_post_meta($post->ID, 'caf_post_desc_font_size')) {
        $caf_post_desc_font_size = get_post_meta($post->ID, 'caf_post_desc_font_size', true);
    }
    if (get_post_meta($post->ID, 'caf_filter_more_btn')) {
        $caf_filter_more_btn = get_post_meta($post->ID, 'caf_filter_more_btn', true);
    }
    if (get_post_meta($post->ID, 'caf_filter_more_val')) {
        $caf_filter_more_val = get_post_meta($post->ID, 'caf_filter_more_val', true);
    }
    if (get_post_meta($post->ID, 'caf_filter_search')) {
        $caf_filter_search = get_post_meta($post->ID, 'caf_filter_search', true);
    }
    if (get_post_meta($post->ID, 'caf_filter_search_layout')) {
        $caf_filter_search_layout = get_post_meta($post->ID, 'caf_filter_search_layout', true);
    }
    if (get_post_meta($post->ID, 'caf_reset_button')) {
        $caf_reset_button = get_post_meta($post->ID, 'caf_reset_button', true);
    }
    if (get_post_meta($post->ID, 'active_filters_display')) {
        $active_filters_display = get_post_meta($post->ID, 'active_filters_display', true);
    }
    if (get_post_meta($post->ID, 'caf_default_all_text')) {
        $default_all_text = get_post_meta($post->ID, 'caf_default_all_text', true);
    }
    if (get_post_meta($post->ID, 'caf_want_to_check')) {
        $caf_want_to_check = get_post_meta($post->ID, 'caf_want_to_check', true);
    }
    if (get_post_meta($post->ID, 'caf_check_everything')) {
        $caf_check_everything = get_post_meta($post->ID, 'caf_check_everything', true);
    }
    if (get_post_meta($post->ID, 'caf_filter_relation')) {
        $caf_filter_relation = get_post_meta($post->ID, 'caf_filter_relation', true);
    }
    if (get_post_meta($post->ID, 'caf_read_more_text')) {
        $caf_read_more_text = get_post_meta($post->ID, 'caf_read_more_text', true);
    }
    if (get_post_meta($post->ID, 'caf_f_p_text')) {
        $caf_f_p_text = get_post_meta($post->ID, 'caf_f_p_text', true);
    }
    if (get_post_meta($post->ID, 'caf_search_button')) {
        $caf_search_button = get_post_meta($post->ID, 'caf_search_button', true);
    }
    if (get_post_meta($post->ID, 'caf_default_term')) {
        $caf_default_term = get_post_meta($post->ID, 'caf_default_term', true);
    }
    if (get_post_meta($post->ID, 'caf_cats_relation')) {
        $caf_cats_relation = get_post_meta($post->ID, 'caf_cats_relation', true);
    }
    if (get_post_meta($post->ID, 'caf_taxo_relation')) {
        $caf_taxo_relation = get_post_meta($post->ID, 'caf_taxo_relation', true);
    }
    if (get_post_meta($post->ID, 'caf_all_ed')) {
        $caf_all_ed = get_post_meta($post->ID, 'caf_all_ed', true);
    }
    if (get_post_meta($post->ID, 'caf_term_dy')) {
        $caf_term_dy = get_post_meta($post->ID, 'caf_term_dy', true);
    }
    if (get_post_meta($post->ID, 'caf_scroll_to_div')) {
        $caf_scroll_to_div = get_post_meta($post->ID, 'caf_scroll_to_div', true);
    }
    if (get_post_meta($post->ID, 'caf_scroll_to_div_desktop')) {
        $caf_scroll_to_div_desktop = get_post_meta($post->ID, 'caf_scroll_to_div_desktop', true);
    }
    if (get_post_meta($post->ID, 'caf_scroll_to_div_mobile')) {
        $caf_scroll_to_div_mobile = get_post_meta($post->ID, 'caf_scroll_to_div_mobile', true);
    }
    if (get_post_meta($post->ID, 'caf_hor_button_text')) {
        $caf_hor_button_text = get_post_meta($post->ID, 'caf_hor_button_text', true);
    }
    if (get_post_meta($post->ID, 'caf_post_author')) {
        $caf_post_author = get_post_meta($post->ID, 'caf_post_author', true);
    }
    if (get_post_meta($post->ID, 'caf_post_date')) {
        $caf_post_date = get_post_meta($post->ID, 'caf_post_date', true);
    }
    if (get_post_meta($post->ID, 'caf_post_comments')) {
        $caf_post_comments = get_post_meta($post->ID, 'caf_post_comments', true);
    }
    if (get_post_meta($post->ID, 'caf_post_cats')) {
        $caf_post_cats = get_post_meta($post->ID, 'caf_post_cats', true);
    }
    if (get_post_meta($post->ID, 'caf_post_rd')) {
        $caf_post_rd = get_post_meta($post->ID, 'caf_post_rd', true);
    }
    if (get_post_meta($post->ID, 'caf_post_dsc')) {
        $caf_post_dsc = get_post_meta($post->ID, 'caf_post_dsc', true);
    }
    if (get_post_meta($post->ID, 'caf_post_title')) {
        $caf_post_title = get_post_meta($post->ID, 'caf_post_title', true);
    }
    if (get_post_meta($post->ID, 'caf_post_image')) {
        $caf_post_image = get_post_meta($post->ID, 'caf_post_image', true);
    }
    if (get_post_meta($post->ID, 'caf_post_date_format')) {
        $caf_post_date_format = get_post_meta($post->ID, 'caf_post_date_format', true);
    }
    if (get_post_meta($post->ID, 'caf_cum_css')) {
        $cm_settings = get_post_meta($post->ID, 'caf_cum_css', true);
    }
}
