<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$content = get_sub_field('block_content');
$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-disclaimer';

?>

<section id="<?= $section_id ?>" class="disclaimer section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container px-20 px-lg-150 pt-25 pb-40 pb-lg-100 summary paragraph-xs js-splitText">
        <?php echo wpautop($content)?>
    </div>
</section>