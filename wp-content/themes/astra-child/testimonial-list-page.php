<?php
 error_reporting(0);
/**
 * Template Name: Testimonial list page
 *
 
 */
 
get_header(); 

?>
<main style="padding:0px;">

<!--<section id="hero_in" class="general" style="">
	<div class="wrapper">
		<div class="container  text-center">
			 <div class="row">
				<div class="col-md-12">
					<p class="fadeInUp webinarlistitle"><span></span>Upcoming Webinars</p>
				</div>
			</div>
		</div>
</div>
</section>-->
<section class="product-list1">

<div class="container margin_60_35" style="padding:0px;">
<div class="row">


<?php 

	/*if ( have_posts() ) : while ( have_posts() ) : the_post();

		get_template_part( 'content', get_post_format() );

	endwhile; endif; */
	$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
	
    $args = array(
        'post_type'      => 'testimonial',
		
         'posts_per_page' => 12,
		 's' => $s,     
		 'sentence' => true, 
		 'exact' => false,
		'paged' => $paged
    );

    $loop = new WP_Query( $args );
	
	//$terms = get_terms($taxonomy);
		//print_r($terms);
$items = 0;
    while ( $loop->have_posts() ) : $loop->the_post();
       
		
		
		
		?>
			
		
							
				
				
			
						
						<div class="col-md-4 testimony-box">
						<div class="webbox">
							<?php the_post_thumbnail(); ?>
						<div class="conbox">
						<h3 class="tboxtitle"><?php echo strip_tags(substr(get_the_title(),0,90)); ?></h3>
						<p class="cl-position"><?php the_field('position'); ?></p>
						<div class="testimony-content"><?php the_content(); ?></div>
						
						</div>
						
						<div class="regibox">
						<a class="btn-shutter-more1" style="cursor: pointer;" onclick="openForm<?php the_field('testimonial_id'); ?>()" target="_blank">
						<?php
						if( has_term( 'video', 'testimonial-type') ) 
						{ 
						?>
							<span>Watch Now</span>
							<?php
							}
							?> 
                       <?php
						if( has_term( 'content', 'testimonial-type') ) 
						{ 
						?>
							<span>Read More</span>
							<?php
							}
							?>  							
							</a>
							<script>
								
							
						
					j=jQuery.noConflict();
					j(document).ready(function () {

							j("html,.closep").click(function (e) {
								 if (!j(event.target).closest('.watcme').length) {
									 j('html').removeClass("bodfix");
								 }
							});

							j(".watcme").click(function (e) {
								j('html').addClass("bodfix");
							});

						});

					function openForm<?php the_field('testimonial_id'); ?>() {

					document.getElementById("downloadForm<?php the_field('testimonial_id'); ?>").style.display = "block";

					}	
					function closeForm<?php the_field('testimonial_id'); ?>() {
						document.getElementById("downloadForm<?php the_field('testimonial_id'); ?>").style.display = "none";
						}
					// Get the modal
					var modal = document.getElementById("downloadForm<?php the_field('testimonial_id'); ?>");

					// When the user clicks anywhere outside of the modal, close it
					window.onclick = function(event) {
					  if (event.target == modal) {
						modal.style.display = "none";

					  }
					}
					</script>

						</div>
						<div class="modal-popup" id="downloadForm<?php the_field('testimonial_id'); ?>">
						
						  <div class="embed-container">
						  <p class="closep" onclick="closeForm<?php the_field('testimonial_id'); ?>()" style="cursor: pointer;"><i class="fa fa-times" aria-hidden="true"></i></p>
							<?php the_field('video_link'); ?>
							<?php the_field('video_inline_code'); ?>
							<?php
							if( has_term( 'content', 'testimonial-type') ) 
						    { 
						    ?>
							<div class="exd-content">
							<h3 class="tboxtitle"><?php echo strip_tags(substr(get_the_title(),0,90)); ?></h3>
						<p class="cl-position"><?php the_field('position'); ?></p>
						<div class="testimony-content1"><?php the_content(); ?></div>
						</div>
							<?php
							}
							?>  							
							
						</div>
							
						</div>
							
						</div>
						</div>	
						
						

					
			
			
		<?php
       
		$items++; 
    endwhile;
	if($items==0)
	{
		?>
		<div class="col-12 text-center">No items found.</div>
		<?php
	}
	?>
	
	
</div>
<!-- Download form -->


	</div>
	<div class="row">
	<div class="col-md-12 paginations text-right">
	<?php
	$total_pages = $loop->max_num_pages;
	//$total_pages = $items;
	//echo $items;
	
    if ($total_pages > 1){

        $current_page = max(1, get_query_var('paged'));
	
        echo paginate_links(array(
            /*'base' => get_pagenum_link(1) . '%_%',*/
            'format' => '/page/%#%',
            'current' => $current_page,
            'total' => $total_pages,
            'prev_text'    => __('« prev'),
            'next_text'    => __('next »'),
        ));
    }    
	?>
	</div>
	<?php

    wp_reset_query();

	
?>

</div>
</div>
</section>

	
</main>


<?php get_footer(); ?>
