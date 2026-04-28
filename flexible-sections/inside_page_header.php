<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$heading = get_sub_field('heading');
$background = get_sub_field('background');
$links = get_sub_field("links");
$background = $background ?: 'dark';

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-inside-page-header';

?>
<section id="<?= $section_id ?>" class="inside-page-header position-sticky section-<?= $background ?> <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container inside-page-header_inner d-lg-flex align-items-center justify-content-between p-20 px-lg-150 py-25">
        <h3 class="inside-page-header_heading flex-none heading-m pe-50 mb-20 mb-lg-0">
            <span><?= $heading ?></span>
        </h3>
        <div class="inside-page-header_nav paragraph-s d-flex text-nowrap overflow-x-auto overflow-y-hidden gap-25 me-n20 pe-20 me-lg-0 pe-lg-0 text-white">
            <?php if ($links && count($links) > 0): ?>
                <?php foreach ($links as $item):
		            ophir_render_cta_button( [
			            'cta_type'           => $item['cta_type'],
			            'cta_button'         => $item['link'],
			            'cta_button_form_id' => $item['flyout_form'],
			            'cta_button_text'    => $item['cta_button_text'],
			            'cta_video_type'     => $item['cta_video_type'],
			            'cta_preview_image'  => $item['cta_video_preview_image'],
			            'cta_video_upload'   => $item['cta_video_upload'],
			            'cta_vimeo_url'      => $item['cta_vimeo_url'],
                        'is_button'          => false,
			            'before'             => '',
			            'after'              => '',
			            'cta_attr'           => 'class="js-scrollTo"'
		            ] );
                    ?>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>
