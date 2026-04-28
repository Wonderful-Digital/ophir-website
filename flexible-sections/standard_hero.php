<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];
// acf

$heading = get_sub_field('heading');
$description = get_sub_field('description');
$background = get_sub_field("background");
$background = $background ?: 'dark';

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-standard-hero';
?>

<section id="<?= $section_id ?>" class="standard-hero  standard-hero_<?= $background ?> <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container standard-hero_inner px-20 px-lg-150 pt-150 pt-lg-200">
        <h1 class="standard-hero_title heading-xxl mb-20 js-splitText"><?= $heading ?></h1>
        <div class="standard-hero_summary summary paragraph-l js-splitText"><?php echo wpautop($description) ?></div>
    </div>
</section>