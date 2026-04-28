<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf

$background_type = get_sub_field('background_type');
$image_id = get_sub_field('background_image');
$image_position = get_sub_field('background_image_position') ?: 'center';
$vimeo_url = get_sub_field('vimeo_url');
$background_video_url = get_sub_field('background_video');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$heading_post = get_sub_field('heading_post');
$option_get_articles = get_sub_field('option_get_articles') ?: 'auto';
$articles_ids = get_sub_field('articles') ?: [];
$limit_post = get_sub_field('limit_post') ?: 5;
$image_url = ophir_get_image_url($image_id);
$image_alt = ophir_get_image_alt_text($image_id);
$video_url = "";

if ($background_type === 'video_upload') {
    $video_url = $background_video_url;
} elseif ($background_type === 'vimeo_url') {
    $url = explode("?", $vimeo_url);
    $video_url = $url[0];
}

if ($option_get_articles == 'auto') {
    $arg_query = array(
        'post_status' => 'publish',
        'orderby' => array(
            'date' => 'DESC',
            'title' => 'ASC'
        ),
        'posts_per_page' => $limit_post,
        'paged' => 1
    );
}else {
    $arg_query = array(
        'post_status' => 'publish',
        'orderby' => array(
            'date' => 'DESC',
            'title' => 'ASC'
        ),
        'post__in' => $articles_ids,
        'paged' => 1
    );
}
$posts = ophir_query_post($arg_query);


$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-home-hero';

?>

<section id="<?= $section_id ?>" class="hero-banner section-animation <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <?php if ($background_type === 'vimeo_url' && $video_url) { ?>
        <div class="position-absolute inset-0 w-100 vh-100 overflow-hidden">
            <div class="vimeo-wrapper position-relative h-100">
                <iframe src="<?= $video_url ?>?background=1&autoplay=1&loop=1&byline=0&title=0"
                        frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
            </div>
        </div>
    <?php } elseif ($background_type === 'video_upload' && $video_url) {
        ?>
        <video class="position-absolute top-0 start-0 w-100 vh-100 object-fit-cover" defaultMuted playsinline autoplay muted loop>
            <source src="<?= $video_url ?>" type="video/mp4">
        </video>
        <?php

    } elseif ($background_type === 'image' && $image_url !== '') { ?>
        <img class="hero-banner_bg am-img-scale vh-100" style="object-position: center <?= $image_position ?>" src="<?= $image_url ?>" alt="<?= $image_alt ?>"/>
    <?php } ?>
    <div class="hero-banner_gradient position-relative vh-100 d-flex flex-column justify-content-end">
        <div class="hero-banner_content container">
            <h1 class="hero-banner_title heading-xxl js-splitText"><?php echo $heading ?></h1>
            <div class="hero-banner_summary js-splitText"><?php echo $description ?>
            </div>

            <div class="hero-banner_wrapper-slider am-up">
                <a href="/news-and-insights" class="d-block" style="position: relative; z-index: 2; width: fit-content;">
                    <h6 class="hero-banner_wrapper-slider_title"><?php echo $heading_post ?></h6>
                </a>
                <div class="hero-banner_slider splide"
                     data-splide='{"gap":"30px", "perMove":"4", "type": "slide", "omitEnd": true, "focus": 0}'>
                    <div class="splide__arrows mw-100 d-flex align-items-center justify-content-end">
                        <button class="splide__arrow splide__arrow--prev w-auto h-auto bg-transparent">
                            <svg width="38" height="14" viewBox="0 0 38 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path id="Icon" d="M1 7H37M37 7L31 1M37 7L31 13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button class="splide__arrow splide__arrow--next w-auto h-auto bg-transparent">
                            <svg width="38" height="14" viewBox="0 0 38 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path id="Icon" d="M1 7H37M37 7L31 1M37 7L31 13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <div class="splide__track">
                        <ul class="splide__list">

                            <?php

                            if ($posts && count($posts) > 0) {
                                foreach ($posts as $post) {
                                    $post_date = ophir_format_post_date($post->post_date);
                                    $post_title = $post->post_title;
                                    $post_link = get_permalink($post->ID);
                                    ?>
                                    <li class="splide__slide pe-20">
                                        <div class="hero-banner_slider__date"><?php echo $post_date ?></div>
                                        <a title="<?php echo $post_title ?>" href="<?php echo $post_link ?>" class="hero-banner_slider__name">
                                                <?php echo $post_title ?>
                                        </a>
                                    </li>



                                <?php }
                            }
                            wp_reset_query();
                            ?>


                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--<div class="anchor-fixed-top"></div>-->




