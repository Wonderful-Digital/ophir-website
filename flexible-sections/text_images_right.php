<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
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

$right_blocks = get_sub_field('right_blocks');
$right_block_type = get_sub_field('right_block_type');

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-text-images-right';
?>

<section id="<?= $section_id ?>"
        class="section-animation scroll-horizontal right-images d-md-flex align-items-center overflow-md-hidden section-<?= $right_block_type === 'card' ? 'beige' : 'grey' ?> js-scrollParallax <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="scroll-horizontal-inner to-right right-images_inner" style="">
        <div class="scroll-horizontal-data d-md-flex overflow-lg-auto ps-20 ps-md-150">
            <div class="flex-none right-images_text d-flex flex-column gap-25 align-self-end pb-50 pe-md-100">
                <h2 class="right-images_heading heading-xl js-splitText">
                    <?= $heading ?>
                </h2>
                <div class="right-images_summary summary js-splitText"><?= $description ?></div>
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
		            'cta_attr'                 => 'class="button outline"',
		            'before'                   => '<div class="am-up">',
		            'after'                    => '</div>',
	            ] );
	            ?>
            </div>
            <div class="splide flex-1"
                 data-splide='{"gap":"0px", "perPage": 1, "arrows": false, "autoWidth": true, "type": "slide", "omitEnd": true, "focus": 0, "mediaQuery": "min", "breakpoints": { "769": { "destroy": true }}}'>
                <div class="splide__track d-md-flex">
                    <ul class="splide__list d-md-flex">
                        <?php foreach ($right_blocks as $right_block) { ?>
                            <li class="splide__slide position-relative overflow-hidden">
                                <div class="card position-relative card_<?= $right_block_type === 'card' ? 'dark' : 'light' ?>">
                                    <?php if ($right_block_type === 'card') { ?>
	                                    <?php
	                                    ophir_render_cta_button( [
		                                    'cta_type'                 => $right_block['block_cta_button_type'],
		                                    'cta_button'               => $right_block['block_cta_button'],
		                                    'cta_button_form_id'       => $right_block['block_cta_button_form_id'],
		                                    'cta_button_text'          => $right_block['block_cta_button_text'],
		                                    'cta_video_type'           => $right_block['block_cta_video_type'],
		                                    'cta_preview_image'        => $right_block['block_cta_video_preview_image'],
		                                    'cta_video_upload'         => $right_block['block_cta_video_upload'],
		                                    'cta_vimeo_url'            => $right_block['block_cta_vimeo_url'],
		                                    'cta_attr'                 => 'class="card_link position-absolute top-0 start-0 z-3 w-100 h-100"',
		                                    'before'                   => '',
		                                    'after'                    => '',
                                            'is_show_title'            => false
	                                    ] );
	                                    ?>

                                    <?php } ?>
                                    <?php if ($right_block_type === 'card') { ?>
                                        <div class="card_image h-100 position-absolute top-0 start-0 w-100">
                                            <img src="<?= ophir_get_image_url($right_block['background_image']) ?>"
                                                 alt="<?= $right_block['block_heading'] ?>"
                                                 class="w-100 h-100 object-fit-cover">
                                        </div>
                                    <?php } ?>

                                    <div class="card_content py-40 px-20 p-lg-50 position-absolute top-0 start-0 z-2 w-100 h-100 d-flex flex-column justify-content-end gap-25">
                                        <div class="card_top mb-auto d-flex align-items-center gap-10">
                                            <?php if ($right_block_type === 'icon'): ?>
                                                <div class="card_icon flex-none icon_sm">
                                                    <img src="<?= ophir_get_image_url($right_block['icon']) ?>" alt="<?= $right_block['block_heading'] ?>" class="w-100 h-100 object-fit-cover">
                                                </div>
                                                <h4 class="card_subheading"><?= $right_block['icon_text'] ?></h4>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card_bottom d-flex flex-column gap-25">
                                            <h3 class="card_title heading-l js-splitText"><?= $right_block['block_heading'] ?></h3>
                                            <div class="card_summary summary js-splitText"><?= $right_block['block_description'] ?></div>

                                            <?php if ($right_block_type === 'icon') { ?>
	                                            <?php
	                                            ophir_render_cta_button( [
		                                            'cta_type'                 => $right_block['block_cta_button_type'],
		                                            'cta_button'               => $right_block['block_cta_button'],
		                                            'cta_button_form_id'       => $right_block['block_cta_button_form_id'],
		                                            'cta_button_text'          => $right_block['block_cta_button_text'],
		                                            'cta_video_type'           => $right_block['block_cta_video_type'],
		                                            'cta_preview_image'        => $right_block['block_cta_video_preview_image'],
		                                            'cta_video_upload'         => $right_block['block_cta_video_upload'],
		                                            'cta_vimeo_url'            => $right_block['block_cta_vimeo_url'],
		                                            'cta_attr'                 => 'class="button outline"',
		                                            'before'                   => '<div class="position-relative z-3 card_up">',
		                                            'after'                    => '</div>',
	                                            ] );
	                                            ?>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-bg position-absolute top-0 start-0 z-3 w-100 h-100 section-<?= $right_block_type === 'card' ? 'beige' : 'grey' ?>"></div>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>





