<?php
$row = get_row(true);

if (empty($row))
	return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$image_id = get_sub_field('image');
$image_position = get_sub_field('image_position') ?: 'center';
$background = get_sub_field('background');
$padding_top = get_sub_field('padding_top');
$sub_heading = get_sub_field('sub_heading');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button_type = get_sub_field('cta_button_type');
$cta_button = get_sub_field('cta_button');
$cta_button_text = get_sub_field('cta_button_text');
$cta_button_form_id = get_sub_field('cta_button_form_id');

$cta_video_type = get_sub_field('cta_video_type');
$cta_video_preview_image = get_sub_field('cta_video_preview_image');
$cta_video_upload = get_sub_field('cta_video_upload');
$cta_vimeo_url = get_sub_field('cta_vimeo_url');

$image_url = ophir_get_image_url($image_id);
$image_alt = ophir_get_image_alt_text($image_id);
$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-text-image-left';

?>
<section id="<?= $section_id ?>" class="section-animation single-image section-<?= $background ?>  js-scrollParallax <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container single-image_inner d-lg-flex px-20 pt-<?= $padding_top ?> pb-50 px-lg-150 pt-lg-150 pb-lg-100">
        <div class="single-image_left me-lg-50 mb-50 mb-lg-0 overflow-hidden">
            <img class="w-100 h-100 am-img-scale" style="object-position: center <?= $image_position ?>" src="<?=  $image_url ?>" alt="<?= $image_alt ?>"/>
        </div>
        <div class="single-image_right d-flex flex-column align-self-end gap-25 pb-lg-50 ps-lg-50">
            <h2 class="single-image_heading heading-xl js-splitText">
	            <?= $heading ?>
            </h2>
            <h4 class="single-image_author paragraph-xxl js-splitText"><?= $sub_heading ?></h4>
            <div class="single-image_summary summary js-splitText"><?= $description ?></div>
	        <?php
	        ophir_render_cta_button( [
		        'cta_type'                 => $cta_button_type,
		        'cta_button'               => $cta_button,
		        'cta_button_form_id'       => $cta_button_form_id,
		        'cta_button_text'          => $cta_button_text,
		        'cta_video_type'           => $cta_video_type,
		        'cta_preview_image'        => $cta_video_preview_image,
		        'cta_video_upload'         => $cta_video_upload,
		        'cta_vimeo_url'            => $cta_vimeo_url,
		        'cta_attr'                 => 'class="button outline '. ($background === 'dark' ? 'button-secondary"' : '"'),
                'before'                   => '<div class="am-up">',
                'after'                    => '</div>',
	        ] );
	        ?>
        </div>
    </div>
</section>






