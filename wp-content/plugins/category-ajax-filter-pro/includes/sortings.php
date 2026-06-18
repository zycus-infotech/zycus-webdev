<?php
if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly
}
$caf_post_orders_by='title';
$caf_post_order_type='asc';
if (get_post_meta($id, 'caf_post_orders_by')) {
  $caf_post_orders_by = get_post_meta($id, 'caf_post_orders_by', true);
}
if (get_post_meta($id, 'caf_post_order_type')) {
  $caf_post_order_type = get_post_meta($id, 'caf_post_order_type', true);
}
?>
<div class='caf-manage-sorting-front'>
 <div class='caf-manage-sorting-wrap first-wrap'>
 <?php 
$order_by_text = 'Order By';
$order_by_text = apply_filters('tc_caf_pro_sorting_order_by_text', $order_by_text, $id);
echo esc_attr( __( $order_by_text, 'category-ajax-filter-pro' ) );
 ?> :
 <select class="caf-sort-front caf-sort-order-by">
 <option value="author" <?php if($caf_post_orders_by=='author') {echo 'selected';} ?>><?php echo esc_attr_e('Author','category-ajax-filter-pro');?></option>
 <option value="title" <?php if($caf_post_orders_by=='title') {echo 'selected';} ?>><?php echo esc_attr_e('Title','category-ajax-filter-pro');?></option>
 <option value="ID" <?php if($caf_post_orders_by=='ID') {echo 'selected';} ?>><?php echo esc_attr_e('Post ID','category-ajax-filter-pro');?></option>
 <option value="date" <?php if($caf_post_orders_by=='date') {echo 'selected';} ?>><?php echo esc_attr_e('Date','category-ajax-filter-pro');?></option>
 <option value="rand" <?php if($caf_post_orders_by=='rand') {echo 'selected';} ?>><?php echo esc_attr_e('Random','category-ajax-filter-pro');?></option>
 </select></div>

 <div class='caf-manage-sorting-wrap'>
 <?php 
$order_text = 'Order';
$order_text = apply_filters('tc_caf_pro_sorting_order_text', $order_text, $id);
echo esc_attr( __( $order_text, 'category-ajax-filter-pro' ) );
 ?>
  :
 <select class="caf-sort-front caf-sort-order-type">
 <option value="asc" <?php if($caf_post_order_type=='asc') { echo "selected";} ?>><?php echo esc_attr_e('Asc','category-ajax-filter-pro');?></option>
 <option value="desc" <?php if($caf_post_order_type=='desc') { echo "selected";} ?>><?php echo esc_attr_e('Desc','category-ajax-filter-pro');?></option>
 </select></div>

</div>

