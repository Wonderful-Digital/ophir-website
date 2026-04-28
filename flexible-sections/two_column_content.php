<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$columns = get_sub_field("columns");

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-two-column-content';

?>

<div id="<?= $section_id ?>" class="two-column-content <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container two-column-content_inner px-20 px-lg-150 py-50 py-lg-100">
	    <?php if (!empty($heading) && !empty($description)): ?>
        <div class="two-column-content_top d-lg-flex mb-50">
                <h2 class="two-column-content_heading heading-l flex-none pe-50 me-lg-50 mb-20 mb-lg-0 js-splitText">
                    <?= $heading ?>
                </h2>
            <div class="two-column-content_summary summary pe-lg-100 js-splitText">
                <?= $description ?>
            </div>
        </div>
        <?php endif; ?>
        <div class="two-column-content_bottom d-flex flex-column flex-lg-row gap-50">
            <?php foreach ($columns as $item):
                $heading_item = $item['heading'];
                $content = $item['content'];
                $icon_id = $item['icon'];
                $icon_url = ophir_get_image_url($icon_id);
                $icon_atl = ophir_get_image_alt_text($icon_id);
//                $lottie_file_url = $item['lottie_file'];
                ?>
                <div class="two-column-content_col flex-1 bg-primary-grey3 py-40 px-20  py-lg-50 px-lg-40">
                    <?php if (!empty($icon_url) && !empty($heading_item)): ?>
                        <div class="two-column-content__top d-flex gap-15 mb-20 mb-lg-25">
                            <div class="icon_sm flex-none" >
                                <img src="<?= $icon_url ?>" alt="<?= $icon_atl ?>" class="w-100 h-100 object-fit-cover">
                            </div>
                            <h4 class="heading-s">
                                <span><?= $heading_item ?></span>
                            </h4>
                        </div>
                    <?php endif; ?>
                    <div class="summary">
                        <?php echo wpautop($content) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
