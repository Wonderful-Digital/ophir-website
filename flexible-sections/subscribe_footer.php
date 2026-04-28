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
$section_id = $section_id ?: 'section-subscribe-footer';

$disclaimer = get_field("disclaimer", "option") ?: "";
$copyright = get_field("copyright", "option") ?: "";
$address = get_field("address", "option") ?: "";
$footer_logo_id = get_field("logo", "option") ?: 0;

$footer_logo = ophir_get_image_url($footer_logo_id);

?>


<section id="<?= $section_id ?>" class="section-<?= $background ?> subscribe-footer d-md-flex flex-md-column justify-content-md-end <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="subscribe-cta section-<?= $background ?>">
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
    </div>
<!--    <footer class="footer section-dark border-top border-black-l20">-->
<!--        <div class="container footer_inner px-20 px-lg-150 py-25 py-lg-50 text-black-l50 paragraph-s">-->
<!--            <div class="d-flex flex-column flex-lg-row flex-lg-wrap gap-30 gap-lg-20 mb-30 justify-content-end">-->
<!--                <div class="footer_col">-->
<!--                    <a href="--><?php //= site_url('/') ?><!--" class="footer_logo d-inline-block mb-10">-->
<!--                        --><?php //if ($footer_logo) { ?>
<!--                            <img class="w-100" src='--><?php //= $footer_logo ?><!--' alt='--><?php //bloginfo('name'); ?><!--'/>-->
<!--                        --><?php //} ?>
<!--                    </a>-->
<!--                    <div class="">-->
<!--                        --><?php //= wpautop($address) ?>
<!--                    </div>-->
<!--                </div>-->
<!---->
<!--                --><?php
//                wp_nav_menu([
//                    'menu' => '',
//                    'menu_class' => '',
//                    'container' => '',
//                    'items_wrap' => '%3$s',
//                    'add_ul_class' => 'footer_col',
//                    'first_item_class' => 'footer_col-title fw-medium mb-20',
//                    'add_li_class' => '',
//                    'nav_menu_submenu_css_class' => 'd-flex flex-column gap-10 text-white',
//                    'echo' => true,
//                    'theme_location' => 'footer',
//                    'walker' => new Ophir_Link_Walker_Nav_Menu(),
//                ]);
//
//                ?>
<!---->
<!--            </div>-->
<!--            <div class="paragraph-xs">-->
<!--                --><?php //= $disclaimer; ?>
<!---->
<!--                <div class="d-flex flex-wrap gap-20 text-white pt-40">-->
<!--                    --><?php
//
//                    wp_nav_menu([
//                        'menu' => '',
//                        'menu_class' => '',
//                        'container' => '',
//                        'items_wrap'  => '%3$s',
//                        'add_ul_class'  => '',
//                        'add_li_class'  => '',
//                        'remove_li' => true,
//                        'nav_menu_submenu_css_class'=> '',
//                        'echo' => true,
//                        'theme_location' => 'footer-bottom',
//                        'walker' => new Ophir_Link_Walker_Nav_Menu(),
//                    ]);
//
//                    ?>
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </footer>-->
</section>