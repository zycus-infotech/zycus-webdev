<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
$button_text = 'Activate';
$LicKey = "";
if (get_option('_addon_caf_bulider')) {
    $option_val = get_option('_addon_caf_bulider');
    if ($option_val == 'Yes') {
        $button_text = 'Deactivate';
    }
}
// if (get_option('CategoryAjaxFilterPro_lic_Key')) {
//     $option_val = get_option('CategoryAjaxFilterPro_lic_Key');
//     if ($option_val != '') {
//         $LicKey = $option_val;
//     }
// }

$main_lic_key="CategoryAjaxFilterPro_lic_Key";
	    $lic_key_name =Category_Ajax_Filter_Pro_Base::get_lic_key_param($main_lic_key);
        $LicKey=get_option($lic_key_name,"");
        if(empty($LicKey)){
	        $LicKey=get_option($main_lic_key,"");
	        if(!empty($LicKey)){
	            update_option($lic_key_name,$LicKey) || add_option($lic_key_name,$LicKey);
		        update_option($main_lic_key,'');
            }
        }


?>
<div id='caf-addons-container'>
    <div class="caf-addon-outer">
        <div class="caf-addons-inner">
            <div class="caf-builder-heading">
                <img class="caf-builder-img" src="https://assets.elementor.com/apps/v1/images/image-optimizer.svg" alt="">
                <span class="caf-builder-badge"><?php esc_html_e('Premium', 'category-ajax-filter-pro'); ?></span>
            </div>
            <h3 class="caf-addon-title"><?php esc_html_e('CAF Builder', 'category-ajax-filter-pro'); ?></h3>
            <p class="caf-addon-author"><?php esc_html_e('By', 'category-ajax-filter-pro'); ?> <a href="https://trustyplugins.com/" target="_blank"><?php esc_html_e('Trusty Plugins', 'category-ajax-filter-pro'); ?></a></p>
            <div class="caf-addon-desc">
                <p><?php esc_html_e('Check out this incredibly useful plugin that will compress and optimize your images, giving you
                    leaner, faster websites.', 'category-ajax-filter-pro'); ?></p>
            </div>
            <p class="caf-addon-actions">
                <?php
                if (($button_text == 'Activate') && ($LicKey != "")) {

                ?>

                    <a href="<?php echo esc_url('http://localhost/caf-test/checkout/?add-to-cart=7777&lic-key=' . esc_html(sprintf('%s', $LicKey))); ?>" target="_blank" class="caf-addon-buy">
                        <?php esc_html_e('Buy Now', 'category-ajax-filter-pro'); ?>
                    </a>
                <?php
                }
                if ($LicKey == "") {
                    echo '<strong>';
                    esc_html_e('⚠ Please Activate License first', 'category-ajax-filter-pro');
                    echo  '</strong>';
                }
                if ($LicKey != "") {
                ?>
                    <a href="" class="caf-addon-activate" target="_blank">
                        <?php
                        printf( '%s', esc_html( $button_text ) );
                        ?>

                    </a>
                <?php } ?>
            </p>
        </div>
    </div>
</div>