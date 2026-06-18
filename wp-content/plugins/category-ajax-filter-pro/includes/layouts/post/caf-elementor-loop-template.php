<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

include TC_CAF_PRO_PATH . 'includes/query-variables.php';
$i = 0;
do_action("caf_content_before_post_loop", $id);
if ($qry->have_posts()) : while ($qry->have_posts()) : $qry->the_post();
        global $post;
        $i++;
        // <article>
        do_action('caf_article_container_start', $id);
        if (str_contains($caf_post_layout, 'elem_loop_')) {

            $lastUnderscorePosition = strrpos($caf_post_layout, "_"); // Find the position of the last underscore
            if ($lastUnderscorePosition !== false) { // Check if underscore exists
                $template_id = substr($caf_post_layout, $lastUnderscorePosition + 1); // Extract substring starting from the position after the last underscore
            echo do_shortcode('[elementor-template id='.$template_id.' css="true"]');
        }
    }
        
        // </article>
        do_action("caf_article_container_end", $id);

    endwhile;
    /**** Pagination*****/
    if (isset($_POST["params"]["load_more"])) {
        //do something
    } else {
        $caf_pagination->caf_ajax_pager($qry, $page, $caf_post_layout, $caf_pagi_type, $filter_id);
    }
    $response = [
        'status' => 200,
        'found' => $qry->found_posts,
        'message' => 'ok',
    ];
    wp_reset_postdata();
else :

    // class='error-of-empty-result error-caf'
    do_action("caf_empty_result_error", $caf_empty_res);

    $response = [
        'status' => 201,
        'message' => 'No posts found',
        'content' => '',
    ];
endif;
