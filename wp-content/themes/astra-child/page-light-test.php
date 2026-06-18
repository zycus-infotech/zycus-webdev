<?php
/* Template Name: Zycus Light Test */
?><!doctype html><html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<div style="max-width:900px;margin:60px auto;font-family:Inter,sans-serif;padding:0 24px">
<h1>Light template test</h1><p>This page does NOT call Astra get_header() — testing whether Elementor/ElementsKit still load.</p>
<?php while (have_posts()) { the_post(); the_content(); } ?>
</div>
<?php wp_footer(); ?>
</body></html>