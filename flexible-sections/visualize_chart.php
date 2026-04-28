<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');
$note = get_sub_field('note');
$chart_short_code = get_sub_field('visualize_chart_shortcode');
$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-tables';

?>
<section id="<?= $section_id ?>" class="zing-chart section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container zing-chart_inner d-flex flex-wrap gap-10 py-35 px-20 px-lg-150">
        <h2 class="zing-chart_heading heading-xl w-100"><span><?= $heading ?></span></h2>
        <div class="zing-chart_summary summary w-100 fw-medium js-splitText">
            <?= $description ?>
        </div>
        <div class="zing-chart_embed w-100 overflow-hidden"><?= do_shortcode($chart_short_code) ?></div>
        <div class="zing-chart_summary summary paragraph-xs w-100 js-splitText">
            <?= $note ?>
        </div>
    </div>
</section>

