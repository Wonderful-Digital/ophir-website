<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$items = get_sub_field('items');

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-logo';
?>

<section id="<?= $section_id ?>" class="testimonial section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container testimonial_inner pt-35 px-20 px-lg-150 pb-25">
        <div class="d-flex flex-lg-row flex-column gap-lg-0 gap-40">
            <?php foreach ($items as $item) { ?>
                <div class="testimonial_item text-center px-25">
                    <?php if (!empty(ophir_get_image_url($item['image'])) && !empty($item['title'])): ?>
                        <div class="testimonial_img rounded-circle overflow-hidden mx-auto mb-16">
                            <img src="<?= ophir_get_image_url($item['image']) ?>" alt="<?= $item['title'] ?>"/>
                        </div>
                    <?php endif; ?>
                        <?php
                        ophir_render_cta_button( [
                            'cta_type'                 => $item['cta_button_type'],
                            'cta_button'               => $item['link'],
                            'cta_button_form_id'       => $item['form_id'],
                            'cta_button_text'          => $item['title'],
                            'cta_video_type'           => $item['cta_video_type'],
                            'cta_preview_image'        => $item['cta_video_preview_image'],
                            'cta_video_upload'         => $item['cta_video_upload'],
                            'cta_vimeo_url'            => $item['cta_vimeo_url'],
                            'title_before'             => '<div class="testimonial_name paragraph-s fw-medium mb-20 text-primary-black"><span>',
                            'title_after'              => '</span></div>',
                            'is_button'                => false,
                            'is_force_use_button_text' => true,
                        ] );
                        ?>
<!--                        --><?php //if ($item['cta_button_type'] === 'none' && !empty($item['title'])): ?>
                        <?php if (!empty($item['title'])): ?>
                        <div class="testimonial_name paragraph-s fw-medium mb-20 text-primary-black">
                            <span><?= $item['title'] ?></span>
                        </div>
                         <?php endif; ?>
                    <h3 class="testimonial_quote mb-lg-20 text-primary-black heading-xs js-splitText">
                        <?= $item['content'] ?>
                    </h3>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

