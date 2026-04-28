<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf

$video_type = get_sub_field('video_type');
$preview_image_url = get_sub_field('preview_image');
$text_position = get_sub_field('text_position') ?: 'right';
$vimeo_url = get_sub_field('vimeo_url');
$heading = get_sub_field('heading')?:"";
$sub_heading = get_sub_field('sub_heading')?:"";
$description = get_sub_field('description')?:"";

$video_url = "";
$video_uploaded_url = get_sub_field('video_upload');

if ($video_type === 'video_upload') {
    $video_url = $video_uploaded_url;
} elseif ($video_type === 'vimeo_url') {
    $url = explode("?", $vimeo_url);
    $video_url = $url[0];
}

$cta_button_type = get_sub_field('cta_button_type');
$cta_button = get_sub_field('cta_button');
$cta_button_text = get_sub_field('cta_button_text');
$cta_button_form_id = get_sub_field('cta_button_form_id');

$cta_video_type = get_sub_field('cta_video_type');
$cta_video_preview_image = get_sub_field('cta_video_preview_image');
$cta_video_upload = get_sub_field('cta_video_upload');
$cta_vimeo_url = get_sub_field('cta_vimeo_url');

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-video-background';


?>

<section id="<?=$section_id?>" class="video-background section-animation <?= $text_position === 'left' ? 'reverse' : '' ?> <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <?php if($video_type === 'video_upload') {?>
    <video class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" defaultMuted playsinline autoplay muted loop poster="<?= $preview_image_url ?>">
        <source src="<?= $video_url ?>" type="video/mp4">
    </video>
    <?php } else {?>
        <div class="position-absolute inset-0 w-100 h-100 overflow-hidden">
            <div class="vimeo-wrapper position-relative h-100">
                <iframe src="<?= $video_url ?>?background=1&autoplay=1&loop=1&byline=0&title=0"
                        frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                <div class="position-absolute inset-0 w-100 h-100" style="z-index: 1"></div>
            </div>
        </div>
    <?php }?>

    <div class="video-background_text position-relative h-100">
        <div class="video-background_content container h-100 d-md-flex">
            <div class="d-md-flex align-items-end w-100">
                <div class="video-background_col flex-1"></div>
                <div class="video-background_col flex-1">
                    <h2 class="video-background_heading heading-xl js-splitText">
	                    <?= $heading ?>
                    </h2>
                    <h4 class="video-background_author paragraph-xxl js-splitText"><?= $sub_heading ?></h4>
                    <div class="video-background_summary summary js-splitText"><?= $description ?></div>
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
		                'cta_attr'                 => 'class="button button-secondary outline"',
		                'before'                   => '<div class="am-up">',
		                'after'                    => '</div>',
	                ] );
	                ?>
                </div>
            </div>
        </div>
    </div>
</section>