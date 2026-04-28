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
         class="section-side-nav d-md-flex align-items-center overflow-md-hidden right-images section-animation scroll-horizontal section-<?= $right_block_type === 'card' ? 'beige' : 'grey' ?> js-scrollParallax <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="scroll-horizontal-inner to-right right-images_inner" style="">
        <div class="scroll-horizontal-data d-md-flex overflow-lg-auto ps-20 ps-lg-150">
            <div class="flex-none right-images_text d-flex flex-column gap-25 align-self-end pb-20 pe-md-100">
                <h2 class="right-images_heading heading-xl js-splitText" style="display: flex; align-items: center; gap: 10px;">
	                <?= $heading ?>
                </h2>
                <div class="right-images_summary summary js-splitText"><?= $description ?></div>
                <div class="scroll-horizontal-data am-up d-flex d-md-none" style="display: flex; align-items: center; position: relative;">
                    <svg width="38" height="14" viewBox="0 0 38 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path id="Icon" d="M1 7H37M37 7L31 1M37 7L31 13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    </div>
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
                            <div class="card position-relative card_light card-fund">
                                <div class="card_content w-100 h-100 d-flex flex-column justify-content-end gap-25">
                                    <div class="card_top mb-auto">
                                        <div class="d-inline-block card_top-tag heading-xxs text-white"><?= $right_block['chip_text'] ?></div>
                                        <h4 class="card_top-title heading-xl"><?= $right_block['block_heading'] ?></h4>
                                    </div>
                                    <div class="card_bottom">
                                        <div class="card_title js-splitText">
                                            <div class="card_return paragraph-m">Net Return</div>
                                        </div>
                                        <div class="card_title js-splitText">
                                            <h3 class="card_return-title">
	                                            <?= $right_block['return_text'] ?>
                                            </h3>
                                        </div>
                                        <div class="card_title js-splitText">
                                            <div class="card_return-subtext paragraph-xs">
	                                            <?= $right_block['return_subtext'] ?>
                                            </div>
                                        </div>
                                        <div class="card_summary summary js-splitText">
	                                        <?= $right_block['block_description'] ?>
                                        </div>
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
		                                    'before'                   => '<div class="position-relative z-3 card_up mt-25">',
		                                    'after'                    => '</div>',
	                                    ] );
	                                    ?>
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





