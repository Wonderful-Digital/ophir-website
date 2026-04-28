<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$heading = get_sub_field('heading');
$rows = get_sub_field('rows');
$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-content-rows';
?>
<section id="<?= $section_id ?>" class="content-rows section-grey <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container content-rows_inner d-flex flex-column gap-50 gap-lg-100 py-50 px-20 py-lg-100 px-lg-150">
        <h2 class="content-rows_heading heading-xl"><span><?= $heading ?></span></h2>
        <?php foreach ($rows as $row) { ?>
            <div class="content-rows_row d-flex flex-column flex-lg-row gap-20 gap-lg-50">
                <h3 class="content-rows_subheading heading-l pe-50 js-splitText">
                    <?= $row['row_heading'] ?>
                </h3>
                <div>
                    <div class="content-rows_summary summary js-splitText">
                        <?= wpautop($row['content']) ?>
                    </div>
                    <?php ophir_render_cta_button([
                         'cta_type'            => $row['cta_button_type'],
                         'cta_button'          => $row['cta_button'],
                         'cta_button_form_id'  => $row['cta_button_form_id'],
                         'cta_button_text'     => $row['cta_button_text'],
                         'cta_video_type'      => $row['cta_video_type'],
                         'cta_preview_image'   => $row['cta_video_preview_image'],
                         'cta_video_upload'    => $row['cta_video_upload'],
                         'cta_vimeo_url'       => $row['cta_vimeo_url'],
                         'before'              => '<div class="am-up">',
                         'after'               => '</div>',
                         'cta_attr'            => 'class="button outline mt-25 d-inline-block"'
                    ]) ?>
                </div>
            </div>
        <?php } ?>
    </div>
</section>