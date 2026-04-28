<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$heading = get_sub_field('heading');
$background = get_sub_field('background');
$text_type = get_sub_field('text_type');
$line_text = get_sub_field('line_text');
$items_of_text = get_sub_field('items_of_text');
$cta_button_type = get_sub_field('cta_button_type');
$cta_button = get_sub_field('cta_button');
$cta_button_text = get_sub_field('cta_button_text');
$cta_button_form_id = get_sub_field('cta_button_form_id');
$cta_video_type = get_sub_field('cta_video_type');
$cta_video_preview_image = get_sub_field('cta_video_preview_image');
$cta_video_upload = get_sub_field('cta_video_upload');
$cta_vimeo_url = get_sub_field('cta_vimeo_url');

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-subscribe';
?>
<section id="<?= $section_id ?>" class="subscribe-cta section-<?= $background ?> <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container subscribe-cta_inner gap-25 d-flex flex-column px-20 py-50 px-lg-150 py-lg-100">
        <h2 class="subscribe-cta_heading heading-xl mt-15 js-splitText"><?= $heading ?></h2>
        <div class="subscribe-cta_summary summary d-flex flex-wrap gap-10">
            <span>
                <?php if ($text_type === 'list') { ?>
                    <?php foreach ($items_of_text as $item) { ?>
                        <?= $item['item'] ?><?php if (next($items_of_text)) { ?><span>•</span><?php } ?>
                    <?php } ?>
                <?php } else { ?>
                    <?= $line_text ?>
                <?php } ?>
            </span>
        </div>
        <div class="pb-15">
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
                    'cta_attr'                 => 'class="button am-up '. ($background === 'dark"' ? 'button-secondary' : '"')
                ] );
                ?>
        </div>
    </div>
</section>

