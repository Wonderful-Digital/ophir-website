<?php


function ophir_render_flexible_sections($post_id = false) {
	if (have_rows('flexible_sections', $post_id)) :
		while (have_rows('flexible_sections', $post_id)) : the_row();
			$layout = get_row_layout();
			get_template_part(
				sprintf('flexible-sections/%s', $layout),
				null,
				array(
					'layout' => $layout,
					'row' => get_row(true),
				)
			);
		endwhile;
	endif;
}
