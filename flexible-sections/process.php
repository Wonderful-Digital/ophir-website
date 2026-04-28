<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$rows = get_sub_field('right_rows');

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-process';

?>
<section id="<?= $section_id ?>" class="progress section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container progress_inner position-relative d-lg-flex py-50 px-20 px-lg-150 pt-lg-150 pb-lg-100">
        <div class="progress_sticky position-sticky start-0 flex-none align-self-start mb-50 mb-lg-0 pe-lg-50">
            <h2 class="progress_heading heading-xl mb-25">
                <span><?= $heading ?></span>
            </h2>
            <div class="progress_summary summary js-splitText">
                <?= $description ?>
            </div>
        </div>
        <div class="progress_steps w-100">
            <?php foreach ($rows as $row) {
                ?>
                <div class="progress_step py-40 px-20 p-lg-50 bg-white">
                    <h3 class="progress_subheading heading-s d-flex align-items-center gap-15 mb-25">
                    <span class="icon_sm"
                    >
                         <?php if($row['icon']) { ?>
                             <img src="<?= ophir_get_image_url($row['icon']) ?>" alt="<?= $row['row_heading'] ?>" class="w-100 h-100 object-fit-cover">
                         <?php } ?>
                    </span>
                        <span><?= $row['row_heading'] ?></span>
                    </h3>
                    <div class="summary"> <?= $row['content'] ?></div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
