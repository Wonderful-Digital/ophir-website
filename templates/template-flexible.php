<?php

/**
 * Template Name: Flexible layout
 * Template Post Type: page
 */

get_header();
while (have_posts()) :
	the_post();
	the_content();
endwhile;
ophir_render_flexible_sections();

get_footer();
