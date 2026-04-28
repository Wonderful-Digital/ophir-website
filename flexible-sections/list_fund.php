<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];
$heading_section = get_sub_field("heading");
$right_blocks = get_sub_field('right_blocks');

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-list-fund';

?>


<section id="<?= $section_id ?>" class="three-card section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container three-card_inner px-20 py-50 px-lg-150 py-lg-100">
        <?php if (!empty($heading_section)): ?>
            <h2 class="three-card_heading heading-xl mb-50">
                <span><?= $heading_section ?></span>
            </h2>
        <?php endif; ?>
        <div class="three-card_list d-flex flex-column flex-lg-row gap-20">
            <?php foreach ($right_blocks as $right_block) {
                ?>
                <div class="position-relative flex-1 overflow-hidden">

                    <div class="card position-relative card_light card-fund">
                        <div class="card_content w-100 h-100 d-flex flex-column justify-content-end gap-25">
                            <div class="card_top mb-auto">
                                <div class="d-inline-block card_top-tag heading-xxs text-white"><?= $right_block['chip_text'] ?></div>
                                <h4 class="card_top-title heading-xl"><?= $right_block['block_heading'] ?></h4>
                            </div>
                            <div class="card_bottom">
                                <div class="card_title js-splitText">
                                    <div class="card_return paragraph-m">Return</div>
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
                    <div class="card-bg position-absolute top-0 start-0 z-3 w-100 h-100 section-beige"></div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>