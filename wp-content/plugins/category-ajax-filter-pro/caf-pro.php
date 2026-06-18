<?php
/*
Plugin Name: Category Ajax Filter PRO
Description: Filter posts/custom post types by category without page reload.Easy to sort/filter and display posts on page with Ajax. It Supports Divi, Elementor and other page builders.
Version: 8.8.2.5
Author: Trusty Plugins
Author URI: https://trustyplugins.com
License: GPL3
License URI: http://www.gnu.org/licenses/gpl.html
Text Domain: category-ajax-filter-pro
Domain Path: /languages
 */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
if (!defined('TC_CAF_PRO_PATH')) {
    define('TC_CAF_PRO_PATH', plugin_dir_path(__FILE__));
}
if (!defined('TC_CAF_PATH')) {
    define('TC_CAF_PATH', plugin_dir_path(__FILE__));
}
#[\AllowDynamicProperties]
class TC_CAF_PRO
{
    public function __construct()
    {
       // add_action('plugins_loaded', array($this, 'tc_caf_pro_load_plugin_data'));
        add_action('init', array($this, 'tc_caf_pro_load_text_domain'));
        add_action('init', array($this, 'tc_caf_pro_load_plugin_data'));
    }
    public function tc_caf_pro_load_text_domain()
    {
       load_plugin_textdomain('category-ajax-filter-pro', false, basename(dirname(__FILE__)) . '/languages/');
    }
    public function tc_caf_pro_load_plugin_data()
    {
        $this->tc_caf_plugin_constants();
        require_once TC_CAF_PRO_PATH . 'admin/admin.php';
        if ($this->check_license() == "Deactivated") {
            add_action('admin_notices', array($this, 'tc_caf_pro_license_error_notice'));
        }
        if (is_plugin_active('category-ajax-filter/category-ajax-filter.php')) {
            deactivate_plugins('category-ajax-filter/category-ajax-filter.php');
        }
    }

    public function check_license()
    {
        require_once TC_CAF_PRO_PATH . 'admin/admin.php';
        //wp_cache_flush();
        //wp_cache_delete("CategoryAjaxFilterPro_lic_Key","options");
        wp_cache_delete("alloptions", "options");
        // var_dump($GLOBALS['wp_object_cache']);
        $main_lic_key = "CategoryAjaxFilterPro_lic_Key";
        $lic_key_name = Category_Ajax_Filter_Pro_Base::get_lic_key_param($main_lic_key);
        $license_key = get_option($lic_key_name, "");
        if (empty($license_key)) {
            $license_key = get_option($main_lic_key, "");
            if (!empty($license_key)) {
                update_option($lic_key_name, $license_key) || add_option($lic_key_name, $license_key);
                update_option($main_lic_key, '');
            }
        }
        $lice_email = get_option("CategoryAjaxFilterPro_lic_email", "");
        if (Category_Ajax_Filter_Pro_Base::check_wp_plugin($license_key, $lice_email, $this->license_message, $this->response_obj, __FILE__)) {
            return "Activated";
        } else {
            return "Deactivated";
        }
    }



    public function tc_caf_pro_license_error_notice()
    {
        $message = 'The <b>Category Ajax Filter PRO </b> plugin requires to activate the license. Please Activate the license <a href="edit.php?post_type=caf_posts&page=category-ajax-filter-pro">here</a> and enjoy the features.';
        printf('<div class="notice notice-error"><p>%1$s</p></div>', wp_kses_post($message));
    }

    public function tc_caf_plugin_constants()
    {
        if (!defined('TC_CAF_PRO_URL')) {
            define('TC_CAF_PRO_URL', plugin_dir_url(__FILE__));
        }
        if (!defined('TC_CAF_PRO_PATH')) {
            define('TC_CAF_PRO_PATH', plugin_dir_path(__FILE__));
        }
        if (!defined('TC_CAF_PRO_PLUGIN_VERSION')) {
            define('TC_CAF_PRO_PLUGIN_VERSION', '8.8.2.5');
        }
    }
}
new TC_CAF_PRO();
