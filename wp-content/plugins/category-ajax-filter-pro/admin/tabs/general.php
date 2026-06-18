<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
?>
<div class="tab-pane tab-pad active" id="general" role="tabpanel" aria-labelledby="general-tab">
	<div class="manage-top-dash general-tab text">
		<?php echo esc_html__('General Settings', 'category-ajax-filter-pro'); ?></div>
	<div id="tabs-panel">
	<!---- START QUERY OPTIONS TOGGLE ---->
	<div class="tab-panel query">
		<div class="tab-header active" data-content="query"><i class="fa fa-check-square-o left" aria-hidden="true"></i>
         <?php echo esc_html__('Query Options', 'category-ajax-filter-pro'); ?> <i class="fa fa-angle-down" aria-hidden="true"></i></div>
		<div class="tab-content query active">
<?php do_action("tc_caf_before_custom_post_type_select_row");?>

	<!---- START FULL ROW CUSTOM POST TYPE ---->
	<div class='col-sm-12 row-bottom'>
	<!-- FORM GROUP -->
	<div class="form-group row">
    <label for="custom-post-type-select" class="col-sm-12 col-form-label"><?php echo esc_html__('Custom Post Type', 'category-ajax-filter-pro'); ?><span class="info">
       <?php echo esc_html__('Select your post type to filter. Default: Post', 'category-ajax-filter-pro'); ?>
        </span></label>
    <div class="col-sm-12">
    <select class="form-control tc_caf_object_field tc_caf_select" data-field-type='select' id="custom-post-type-select" name="custom-post-type-select">
	<option value="post"><?php echo esc_html__('Post', 'category-ajax-filter-pro'); ?></option>
    <?php
foreach ($cpost_types as $cpost_type) {
    if ($select == $cpost_type) {$sel = 'selected';} else { $sel = '';}
    echo "<option value='" . esc_attr($cpost_type) . "' ".esc_attr($sel).">" . esc_html($cpost_type) . "</option>";
}
?>
    </select>
	</div>
	</div>
    <!-- FORM GROUP -->

    </div>
	<!---- END FULL ROW CUSTOM POST TYPE ---->
  <?php do_action("tc_caf_after_caf_post_type_row");?>

	<!---- START FULL ROW TAXONOMY ---->
	<div class='col-sm-12 row-bottom'>
	<!---- FORM GROUP ---->
  <?php
    $taxo = get_object_taxonomies($select);
    do_action("tc_caf_post_multiple_taxonomies", $taxo, $tax, $select);
?>
    <!---- FORM GROUP ---->
 </div>
	<!---- END FULL ROW TAXONOMY ---->
<?php do_action("tc_caf_after_caf_post_tax_row");?>
	<!---- START FULL ROW TERMS ---->
  <?php
$terms = get_terms(array('taxonomy' => $tax, 'hide_empty' => false));
    $taxo = get_object_taxonomies($select);
    do_action("tc_caf_post_multiple_taxonomies_terms", $tax, $terms_sel);

?>
	<!---- END FULL ROW TERMS ---->
   <?php do_action("tc_caf_after_caf_post_terms_row", $terms);?>
	</div>


	</div>
  <?php do_action("tc_caf_after_caf_query_tab");?>
	<!---- END QUERY OPTIONS TOGGLE ---->

	</div>
	</div>