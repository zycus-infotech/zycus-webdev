<?php 
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
include TC_CAF_PRO_PATH.'includes/query-variables.php';
$target_div=".data-target-div".$b;
$post_css="";

$post_css.="#caf-post-layout-container".$target_div." ul#caf-layout-pagination {display: inline-block;width: 100%;margin: 0;padding: 0;list-style: none;text-align:center;}
#caf-post-layout-container".$target_div." ul#caf-layout-pagination li {display: inline-block;margin-bottom: 10px;}
#caf-post-layout-container".$target_div." ul#caf-layout-pagination li a {text-decoration: none;padding:5px 10px;font-size:16px;border-radius: 3px;margin-right: 1px;background-color: ".$caf_post_primary_color.";color: ".$caf_post_sec_color.";}
#caf-post-layout-container".$target_div." ul#caf-layout-pagination li span.current { background-color: ".$caf_post_sec_color.";color: ".$caf_post_primary_color.";text-decoration: none;padding:5px 10px;font-size:16px;border-radius: 3px;margin-right: 1px;}
#caf-post-layout-container".$target_div." .status i {color: ".$caf_post_sec_color.";}
";
wp_add_inline_style($handle,$post_css);