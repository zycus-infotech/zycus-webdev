<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
/**
 * Post Layout 1 => Simple blog
 *
 * This template can be overridden by copying it to
yourtheme/category-ajax-filter/layouts/post/post-layout5.php
 *
 * HOWEVER, on occasion CAF will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://caf.trustyplugins.com/documentation
 */


include_once TC_CAF_PATH.'includes/query-variables.php';
if ( $qry->have_posts() ) : while ( $qry->have_posts() ) : $qry->the_post();
global $post;
?>
<article id="caf-post-layout1" class="caf-post-layout1 caf-col-md-<?php echo esc_attr($caf_desktop_col); ?> caf-col-md-tablet<?php echo esc_attr($caf_tablet_col); ?> caf-col-md-mobile<?php echo esc_attr($caf_mobile_col); ?> caf-mb-5 <?php echo esc_attr($caf_special_post_class); ?> <?php echo esc_attr($caf_post_animation); ?>" data-post-id="<?php echo esc_attr(get_the_id()); ?>">
<div class="manage-layout1">
<?php
$caf_post_id = get_the_ID();
$title = get_the_title();

$image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), $caf_image_size);
$link = get_the_permalink();
$caf_content = get_the_excerpt();
$caf_content = preg_replace('#\[[^\]]+\]#', '', $caf_content);

// Get ACF field
$company_link = get_field('company_link');

if ($image && $image[0]) {
    echo "<div class='caf-featured-img-box'>";

    // If ACF link is available, wrap image with link
    if ($company_link) {
        echo "<a href='" . esc_url($company_link) . "' target='_blank'>";
    }

    echo "<img src='" . esc_url($image[0]) . "' alt='" . esc_attr($title) . "'>";

    if ($company_link) {
        echo "</a>";
    }

    echo "</div>";
	
		
}
else{
$image=TC_CAF_URL.'assets/img/unnamed.jpg';
echo "<div class='caf-featured-img-box' style='background:url(".esc_url($image).")'></div>";
	
}
$categories = get_the_category();
if ( ! empty( $categories ) ) {
	echo '<p class="custom-cat-name">' . esc_html( $categories[0]->name ) . '</p>';
}
/*echo "<div class='caf-meta-content'>";
/*echo"<span class='author caf-col-md-4 caf-pl-0'><i class='fa fa-user' aria-hidden='true'></i> ".get_the_author()."</span>";
echo"<span class='date caf-col-md-6 caf-pl-0'><i class='fa fa-calendar' aria-hidden='true'></i> ".get_the_date('d, M Y ')."</span>";
echo"<span class='comment caf-col-md-3 caf-pl-0'><i class='fa fa-comment' aria-hidden='true'></i> ".get_comments_number()."</span>";*/
	

/*echo "</div>";
echo "<div id='manage-post-area'>";
echo "<a href='".esc_url($link)."' target='".esc_attr($caf_link_target)."'><div class='caf-post-title'><h2>".esc_attr($title)."</h2></a></div>";	
echo "</div>";*/
?>


	
	
			
</div>
</article>
<?php
endwhile;
/**** Pagination*****/
if(isset($_POST["params"]["load_more"])) {
 //do something
}
else {
$caf_pagination->caf_ajax_pager($qry,$page,$caf_post_layout,$caf_pagi_type,$filter_id);
}
$response = [
                'status'=> 200,
                'found' => $qry->found_posts,
	            'message'=>'ok'
            ];
 wp_reset_postdata();
 else :
echo "<div class='error-of-empty-result error-caf'>".esc_html($caf_empty_res)."</div>";	
//$empty_res.='<div class="empty-response">No Posts Found.</div>';
//echo $empty_res;
$response = [
'status'  => 201,
'message' => 'No posts found',
'content' =>'' ,
];
 endif;