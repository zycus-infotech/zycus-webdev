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
	$caf_post_id=get_the_ID();
	$title= get_the_title();
	
	$image = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), $caf_image_size );
	$link=get_the_permalink();
 $caf_content=get_the_excerpt();
 $caf_content= preg_replace('#\[[^\]]+\]#', '',$caf_content);
	if($image[0]) {
	echo "<a href='".esc_url($link)."' target='".esc_attr($caf_link_target)."'><div class='caf-featured-img-box' style='background:url(".esc_url($image[0]).")'></div></a>";
}
else{
$image=TC_CAF_URL.'assets/img/unnamed.jpg';
echo "<a href='".esc_url($link)."' target='".esc_attr($caf_link_target)."'><div class='caf-featured-img-box' style='background:url(".esc_url($image).")'></div></a>";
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

<div class='caf-meta-content'>
	
<!--<span class='<?php echo the_field('event_class'); ?> <?php echo the_field('kh_classs'); ?>'> <?php echo the_field('kh_type'); ?><?php echo the_field('event_type'); ?></span>-->
	

	

</div>
	

	<div class='caf-post-title'><a href='<?php echo $link; ?>' target='<?php echo $caf_link_target; ?>'><h2><?php echo $title; ?></h2></a>
	</div>	

<p class="d-t <?php echo the_field('event_class'); ?>"><i class='fa fa-calendar' aria-hidden='true'></i> <?php echo the_field('event_date'); ?></p>
	
		<div class="inne-s-div">
<div class='caf-content-read-more'><a class='<?php echo the_field('event_class'); ?> <?php echo the_field('kh_classs'); ?>' href='<?php echo $link; ?>' target='".esc_attr($caf_link_target)."'><?php echo the_field('button_link'); ?><?php echo the_field('button_label'); ?> <span class="vdarrow">→</span></a></div>
	

	<div class="s-share <?php echo the_field('event_class'); ?>">
       <div class="s-v"><a href="javascript:void(0);"><i class="fa fa-share-alt fa-lg" aria-hidden="true"></i></a></div>
      <div class="sr-items">
       <a
		class="twitter-share-button "
		target="_blank"
		rel="noopener noreferrer"
		data-size="large"
		href="https://twitter.com/intent/tweet?text=<?php echo $link; ?>"
		><i class="fa fa-twitter"></i></a>
    	<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $link; ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-linkedin"></i></a>
        <a href="mailto:?subject=From&nbsp;Zycus&nbsp;Knowledge&nbsp;Hub&amp;body=Great read on Zycus.com&nbsp;<?php echo $link; ?>" class="text_grays"><i class="fa fa fa-envelope"></i></a>
       </div>
	
    </div>
	</div>
			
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