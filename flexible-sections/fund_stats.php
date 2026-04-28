<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];
$columns = get_sub_field("columns") ?: [];

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-faq';

$allow_tags = "<br><span><div><a>";

?>


<section class="fund-stats section-dark <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container fund-stats_inner px-20 py-80 px-lg-150">
        <div class="fund-stats_list d-flex overflow-x-auto overflow-y-hidden gap-20 gap-lg-50 pe-20 pe-lg-0 me-n20 me-lg-0">
            <?php foreach ($columns as $column):
                $option_input = $column['option_input']?:'text';
                $heading = $column['heading_text'];
                $summary = $column['summary'];
                $sub_heading = "";
                if ($option_input === 'yourir') {
                    $heading = $column['heading'];
                    $sub_heading = $column['sub_heading'];
                }

                ?>
                <div class="flex-none fund-stats_item">
                    <h2 class="fund-stats_heading heading-lm mb-10"><?= strip_tags($heading,$allow_tags) ?>
                        <?php if ($sub_heading): ?>
                            <sub class="fund-stats_unit_price"><?= strip_tags($sub_heading,$allow_tags) ?></sub>
                        <?php endif; ?>
                    </h2>
                    <div class="fund-stats_summary paragraph-s text-beige-d20 summary"><?= strip_tags($summary,$allow_tags) ?></div>
                </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>