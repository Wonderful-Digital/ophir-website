<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];
$heading_section = get_sub_field("heading");
$cards = get_sub_field("cards") ?: [];

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-list-card';

?>


<section id="<?= $section_id ?>" class="three-card section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container three-card_inner px-20 py-50 px-lg-150 py-lg-100">
        <?php if (!empty($heading_section)): ?>
            <h2 class="three-card_heading heading-xl mb-50">
                <span><?= $heading_section ?></span>
            </h2>
        <?php endif; ?>
        <div class="three-card_list d-flex flex-column flex-lg-row gap-20">
            <?php foreach ($cards as $card) {
                $heading_card = $card['heading'];
                $link = $card['link'];
                $description = $card['description'];
                $display_type = $card['display_type'] ?: 'background_image';
                $background_image_id = $card['background_image'];
                $text_beside_icon = $card['text_beside_icon'];
                $icon_id = $card['icon'];
                $background_image_url = '';
                $background_image_atl = '';
                $icon_url = '';
                $icon_atl = '';
	            $image_position = $card['background_image_position'] ?? 'center';
                if ($display_type === 'background_image') {
                    $background_image_url = ophir_get_image_url($background_image_id);
                    $background_image_atl = ophir_get_image_alt_text($background_image_id);
                    $text_beside_icon = '';
                } else {
                    $icon_url = ophir_get_image_url($icon_id);
                    $icon_atl = ophir_get_image_alt_text($icon_id);
                }

                $cta_type = $card['cta_type'];
                $cta_type = $cta_type ?: 'none';
                $flyout_form_id = $card['flyout_form'];

                $clazz_card = 'card_dark';
                if ($display_type === 'icon') {
                    $clazz_card = 'card_beige';
                }

                ?>
                <div class="position-relative flex-1 overflow-hidden">

                    <div class="card position-relative <?= $clazz_card ?>">
                        <?php
                        ophir_render_cta_button( [
	                        'cta_type'           => $cta_type,
	                        'cta_button'         => $link,
	                        'cta_button_form_id' => $flyout_form_id,
	                        'cta_button_text'    => '',
	                        'cta_video_type'     => $card['cta_video_type'],
	                        'cta_preview_image'  => $card['cta_video_preview_image'],
	                        'cta_video_upload'   => $card['cta_video_upload'],
	                        'cta_vimeo_url'      => $card['cta_vimeo_url'],
	                        'before'             => '',
	                        'after'              => '',
	                        'cta_attr'           => 'class="car_link position-absolute top-0 start-0 z-3 w-100 h-100"',
                            'is_button'          => false,
                            'is_show_title'      => false,
                        ] );
                        ?>
                        <?php if ($background_image_url): ?>
                            <div class="card_image h-100 position-absolute top-0 start-0 w-100">
                                <img src="<?= $background_image_url ?>" style="object-position: center <?= $image_position ?>" alt="<?= $background_image_atl ?>"
                                     class="w-100 h-100 object-fit-cover">
                            </div>
                        <?php endif; ?>
                        <div class="card_content py-40 px-20 p-lg-50 w-100 h-100 d-flex flex-column justify-content-end gap-25">
                            <div class="card_top mb-auto d-flex align-items-center gap-10">
                                <?php if ($icon_url): ?>
                                    <div class="card_icon flex-none icon_sm">
                                        <img src="<?= $icon_url ?>" alt="<?= $icon_atl ?>" class="w-100 h-100 object-fit-cover">
                                    </div>
                                <?php endif; ?>
                                <h4 class="card_subheading"><?= $text_beside_icon ?></h4>
                            </div>
                            <div class="card_bottom d-flex flex-column gap-25">
                                <h3 class="card_title heading-l js-splitText"><?= $heading_card ?></h3>
                                <div class="card_summary summary js-splitText"><?= $description ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-bg position-absolute top-0 start-0 z-3 w-100 h-100 section-beige"></div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>