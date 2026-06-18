<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
require_once TC_CAF_PRO_PATH . "admin/updates/class-category-ajax-filter-pro-base.php";
class CategoryAjaxFilterPro
{
    public $plugin_file = "caf-pro.php";
    public $response_obj;
    public $license_message;
    public $show_message=false;
    public $slug = "category-ajax-filter-pro";
    public $plugin_version='';
    public $text_domain='';
    public function __construct()
    {
        add_action( 'admin_print_styles', [ $this, 'set_admin_style' ] );
        $this->set_plugin_data();
        $main_lic_key="CategoryAjaxFilterPro_lic_Key";
	    $lic_key_name =Category_Ajax_Filter_Pro_Base::get_lic_key_param($main_lic_key);
         $license_key=get_option($lic_key_name,"");
        if(empty($license_key)){
	        $license_key=get_option($main_lic_key,"");
	        if(!empty($license_key)){
	            update_option($lic_key_name,$license_key) || add_option($lic_key_name,$license_key);
		        update_option($main_lic_key,'');
            }
        }
        $lice_email=get_option( "CategoryAjaxFilterPro_lic_email","");
        Category_Ajax_Filter_Pro_Base::add_on_delete(function(){
           update_option("CategoryAjaxFilterPro_lic_Key","");
        });
        require_once TC_CAF_PRO_PATH . 'admin/functions.php';

        
        if(Category_Ajax_Filter_Pro_Base::check_wp_plugin($license_key,$lice_email,$this->license_message,$this->response_obj,__FILE__)){
            add_action( 'admin_menu', [$this,'active_admin_menu'],99999);
            add_action( 'admin_post_CategoryAjaxFilterPro_el_deactivate_license', [ $this, 'action_deactivate_license' ] );
            add_action('wp_ajax_admin_verify_caf_builder_addon_license', [$this, 'verify_caf_builder_addon']);
            add_action('wp_ajax_nopriv_admin_verify_caf_builder_addon_license', [$this, 'verify_caf_builder_addon']);
            //$this->licenselMessage=$this->mess;
            //***Write you plugin's code here***
            // require_once TC_CAF_PRO_PATH . 'admin/functions.php';
        } else {
            if(!empty($license_key) && !empty($this->license_message)){
                $this->show_message=true;
             }
             update_option($license_key,"") || add_option($license_key,"");
            add_action('admin_post_CategoryAjaxFilterPro_el_activate_license', [$this, 'action_activate_license']);
            add_action('admin_menu', [$this, 'inactive_menu'], 99999);
        }
    }
    public function set_plugin_data(){
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		if ( function_exists( 'get_plugin_data' ) ) {
			$data = get_plugin_data( TC_CAF_PRO_PATH."/".($this->plugin_file));
			if ( isset( $data['Version'] ) ) {
				$this->plugin_version = $data['Version'];
			}
			if ( isset( $data['TextDomain'] ) ) {
				$this->text_domain = $data['TextDomain'];
			}
		}
    }
    private static function &get_server_array() {
		return $_SERVER;
	}
    private static function get_raw_domain(){
		if(function_exists("site_url")){
			return site_url();
		}
		if ( defined( "WPINC" ) && function_exists( "get_bloginfo" ) ) {
			return get_bloginfo( 'url' );
		} else {
			$server = self::get_server_array();
			if ( ! empty( $server['HTTP_HOST'] ) && ! empty( $server['SCRIPT_NAME'] ) ) {
				$base_url  = ( ( isset( $server['HTTPS'] ) && $server['HTTPS'] == 'on' ) ? 'https' : 'http' );
				$base_url .= '://' . $server['HTTP_HOST'];
				$base_url .= str_replace( basename( $server['SCRIPT_NAME'] ), '', $server['SCRIPT_NAME'] );
				
				return $base_url;
			}
		}
		return '';
	}
    private static function get_raw_wp(){
		$domain=self::get_raw_domain();
		return preg_replace("(^https?://)", "", $domain );
	}
	public static function get_lic_key_param($key){
		$raw_url=self::get_raw_wp();
		return $key."_s".hash('crc32b',$raw_url."vtpbdapps");
	}
    public function set_admin_style()
    {
        wp_register_style("CategoryAjaxFilterProLic", TC_CAF_PRO_URL . "admin/updates/_lic_style.css", 10);
        wp_enqueue_style("CategoryAjaxFilterProLic");
    }
    public function active_admin_menu()
    {

      //  add_menu_page("CategoryAjaxFilterPro", "CAF License", "activate_plugins", $this->slug, [$this, "Activated"], " dashicons-star-filled ");
        //add_submenu_page(  $this->slug, "CategoryAjaxFilterPro License", "License Info", "activate_plugins",  $this->slug."_license", [$this,"Activated"] );
        add_submenu_page(
            'edit.php?post_type=caf_posts',
            __('Category Ajax Filter PRO - License Manager', 'category-ajax-filter-pro'),
            __('License', 'category-ajax-filter-pro'),
            'manage_options',
            'category-ajax-filter-pro',
            array($this, 'activated'));
    }
    public function inactive_menu()
    {
       // add_menu_page("CategoryAjaxFilterPro", "Caf License", 'activate_plugins', $this->slug, [$this, "LicenseForm"], " dashicons-star-filled ");
        add_submenu_page(
            'edit.php?post_type=caf_posts',
            __('Category Ajax Filter PRO - License Manager', 'category-ajax-filter-pro'),
            __('License', 'category-ajax-filter-pro'),
            'manage_options',
            'category-ajax-filter-pro',
            array($this, 'license_form'));
    }
    public function verify_caf_builder_addon()
    {
        ob_start();
        $LicKey = "";
        $main_lic_key="CategoryAjaxFilterPro_lic_Key";
	    $lic_key_name =Category_Ajax_Filter_Pro_Base::get_lic_key_param($main_lic_key);
        $license_key=get_option($lic_key_name,"");

        if (get_option($lic_key_name,"")) {
            $option_val = get_option($lic_key_name,"");
            if ($option_val != "") {
                $LicKey = $option_val;
            } else {
                echo "License Not Avaliable";
                wp_die();
            }
        }
        if ($LicKey != "") {
            $ajax_call = "No";
            if (isset($_POST['ajax_call'])) {
                $ajax_call = $_POST['ajax_call'];
                if (get_option('_addon_caf_bulider')) {
                    $option_val = get_option('_addon_caf_bulider');
                    if ($option_val == 'Yes') {
                        update_option('_addon_caf_bulider', "No");
                        echo "refresh";
                        wp_die();
                    }
                }
            }

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://license.trustyplugins.com/wp-json/caf-custom-builder/v1/verify?purchase_key=' . $LicKey . '',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(),
                CURLOPT_HTTPHEADER => array(
                    'a: 2323'
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            $res = json_decode($response);
            $value = $res[0]->lictype_param;
            if ($ajax_call == 'Yes') {
                if ($value == "" || $value == 'No') {
                    esc_html_e('No', 'category-ajax-filter-pro');
                    update_option('_addon_caf_bulider', "No");
                } else {
                    printf('%s', esc_html($value));
                    update_option('_addon_caf_bulider', $value);
                }
            } else {
                if ($value == "") {
                    return "No";
                } else {
                    return $value;
                }
            }
        }
        wp_die();
    }
    public function action_activate_license()
    {
        $license_key=!empty($_POST['el_license_key'])?sanitize_text_field(wp_unslash($_POST['el_license_key'])):"";
        $license_email=!empty($_POST['el_license_email'])?sanitize_email(wp_unslash($_POST['el_license_email'])):"";
	    $main_lic_key="CategoryAjaxFilterPro_lic_Key";
	    $lic_key_name =Category_Ajax_Filter_Pro_Base::get_lic_key_param($main_lic_key);
        update_option($lic_key_name,$license_key) || add_option($lic_key_name,$license_key);
        update_option("CategoryAjaxFilterPro_lic_email",$license_email) || add_option("CategoryAjaxFilterPro_lic_email",$license_email);
        update_option('_site_transient_update_plugins','');

        if (!empty($licenseKey)) {
            update_option('_addon_caf_bulider', $this->verify_caf_builder_addon());
        }
        wp_safe_redirect(admin_url('edit.php?post_type=caf_posts&page=category-ajax-filter-pro'));
    }
    public function action_deactivate_license()
    {
        check_admin_referer( 'el-license' );
        $message="";
	    $main_lic_key="CategoryAjaxFilterPro_lic_Key";
	    $lic_key_name =Category_Ajax_Filter_Pro_Base::get_lic_key_param($main_lic_key);
        if(Category_Ajax_Filter_Pro_Base::remove_license_key(__FILE__,$message)){
            update_option($lic_key_name,"") || add_option($lic_key_name,"");
            update_option('_site_transient_update_plugins','');
        }
        
        wp_safe_redirect(admin_url('edit.php?post_type=caf_posts&page=category-ajax-filter-pro'));
    }
    public function activated()
    {
        ?>
         <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="CategoryAjaxFilterPro_el_deactivate_license"/>
            <div class="el-license-container">
                <h3 class="el-license-title"><i class="dashicons-before dashicons-star-filled"></i> <?php esc_html_e("Category Ajax Filter Pro License Info","category-ajax-filter-pro");?> </h3>
                <hr>
                <ul class="el-license-info">
                <li>
                    <div>
                        <span class="el-license-info-title"><?php esc_html_e("Status","category-ajax-filter-pro");?></span>

                        <?php if ( $this->response_obj->is_valid ) : ?>
                            <span class="el-license-valid"><?php esc_html_e("Valid","category-ajax-filter-pro");?></span>
                        <?php else : ?>
                            <span class="el-license-valid"><?php esc_html_e("Invalid","category-ajax-filter-pro");?></span>
                        <?php endif; ?>
                    </div>
                </li>

                <li>
                    <div>
                        <span class="el-license-info-title"><?php esc_html_e("License Type","category-ajax-filter-pro");?></span>
                        <?php echo esc_html($this->response_obj->license_title,"category-ajax-filter-pro"); ?>
                    </div>
                </li>

               <li>
                   <div>
                       <span class="el-license-info-title"><?php esc_html_e("License Expired on","category-ajax-filter-pro");?></span>
                       <?php echo esc_html($this->response_obj->expire_date,"category-ajax-filter-pro");
                       if(!empty($this->response_obj->expire_renew_link)){
                           ?>
                           <a target="_blank" class="el-blue-btn" href="<?php echo esc_url($this->response_obj->expire_renew_link); ?>">Renew</a>
                           <?php
                       }
                       ?>
                   </div>
               </li>

               <li>
                   <div>
                       <span class="el-license-info-title"><?php esc_html_e("Support Expired on","category-ajax-filter-pro");?></span>
                       <?php
                           echo esc_html($this->response_obj->support_end,"category-ajax-filter-pro");;
                        if(!empty($this->response_obj->support_renew_link)){
                            ?>
                               <a target="_blank" class="el-blue-btn" href="<?php echo esc_url($this->response_obj->support_renew_link); ?>">Renew</a>
                            <?php
                        }
                       ?>
                   </div>
               </li>
                <li>
                    <div>
                        <span class="el-license-info-title"><?php esc_html_e("Your License Key","category-ajax-filter-pro");?></span>
                        <span class="el-license-key"><?php echo esc_attr( substr($this->response_obj->license_key,0,9)."XXXXXXXX-XXXXXXXX".substr($this->response_obj->license_key,-9) ); ?></span>
                    </div>
                </li>
                </ul>
                <div class="el-license-active-btn">
                    <?php wp_nonce_field( 'el-license' ); ?>
                    <?php submit_button('Deactivate'); ?>
                </div>
            </div>
        </form>
    <?php
}

public function license_form()
{
    ?>
<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="CategoryAjaxFilterPro_el_activate_license"/>
    <div class="el-license-container">
        <h3 class="el-license-title"><i class="dashicons-before dashicons-star-filled"></i> <?php _e("Category Ajax Filter Pro Licensing", $this->slug);?></h3>
        <hr>
        <?php
if (!empty($this->showMessage) && !empty($this->licenseMessage)) {
        ?>
            <div class="notice notice-error is-dismissible">
                <p><?php echo _e($this->licenseMessage, $this->slug); ?></p>
            </div>
            <?php
}
    ?>
        <p><?php _e("Enter your license key here, to activate the product, and get full feature updates and premium support.", $this->slug);?></p>
        <div class="el-license-field">
            <label for="el_license_key"><?php _e("License code", $this->slug);?></label>
            <input type="text" class="regular-text code" name="el_license_key" size="50" placeholder="xxxxxxxx-xxxxxxxx-xxxxxxxx-xxxxxxxx" required="required">
        </div>
        <div class="el-license-field">
            <label for="el_license_key"><?php _e("Email Address", $this->slug);?></label>
            <?php
             $purchaseEmail = get_option("CategoryAjaxFilterPro_lic_email", get_bloginfo('admin_email'));
    ?>
            <input type="text" class="regular-text code" name="el_license_email" size="50" value="<?php echo esc_attr($purchaseEmail); ?>" placeholder="" required="required">
            <div><small><?php _e("We will send update news of this product by this email address, don't worry, we hate spam", $this->slug);?></small></div>
        </div>
        <div class="el-license-active-btn">
            <?php wp_nonce_field('el-license');?>
            <?php submit_button('Activate');?>
        </div>
    </div>
</form>
    <?php
}
}

new CategoryAjaxFilterPro();
require_once TC_CAF_PRO_PATH . 'admin/fa-icons/fa-icons-class.php';