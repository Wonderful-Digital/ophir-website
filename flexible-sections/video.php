<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf

$video_type = get_sub_field('video_type');
$preview_image_id = get_sub_field('preview_image');
$vimeo_url = get_sub_field('vimeo_url');
$heading = get_sub_field('heading')?:"";

$preview_image_url = ophir_get_image_url($preview_image_id);
$preview_image_alt = ophir_get_image_alt_text($preview_image_id);
$video_url = "";
$video_uploaded_url = get_sub_field('video_upload');

if ($video_type === 'video_upload') {
    $video_url = $video_uploaded_url;
} elseif ($video_type === 'vimeo_url') {
    $url = explode("?", $vimeo_url);
    $video_url = $url[0];
}

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-video';


?>


<div id="<?=$section_id?>" class="video section-dark <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container video_inner px-20 px-lg-150">
        <?php if (trim($heading) !== ''): ?>
        <h3 class="video_heading mb-10"><?= $heading ?></h3>
        <?php endif; ?>

        <div class="video_play position-relative">
            <div class="h-100 ratio ratio-16x9">
                <img src="<?= $preview_image_url ?>" alt="<?= $preview_image_alt ?>" class="object-fit-cover">
            </div>
            <a class="video_button-play position-absolute top-50 start-50 z-1 translate-middle" data-background-url="<?= $preview_image_url ?>"
               data-modal-toggle="modalVideoPlayDefault" href="<?= $video_url ?>" role="button">
                <span class="icon icon-play"></span>
            </a>
        </div>
    </div>
</div>