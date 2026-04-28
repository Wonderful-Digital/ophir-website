<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$content = get_sub_field('content');
$background = get_sub_field('background');
$background = $background?: 'beige';

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-overview';

?>

<section id="<?= $section_id ?>" class="overview section-<?=$background?> <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container overview_inner heading-l pt-40 px-20 pb-35 pt-lg-100 px-lg-150 js-splitText">
        <?php echo wpautop($content) ?>
    </div>
</section>