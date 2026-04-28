<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];
$heading_section = get_sub_field("heading");
$faqs = get_sub_field("faqs") ?: [];

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-faq';

?>

<section id="<?= $section_id ?>" class="faq section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container py-40 px-20 py-lg-100 px-lg-150">
        <h2 class="faq_heading heading-xl mb-20 mb-lg-70"><?= $heading_section ?></h2>
        <div class="accordion d-flex flex-column gap-10">
            <?php foreach ($faqs as $index => $item):
                $question = $item['question'];
                $answer = $item['answer'];

                ?>
                <div class="accordion-group rounded-0 px-25">
                    <div class="accordion-menu p-0 fw-medium text-reset gap-20 d-flex py-30">
                        <?= $question ?>
                        <span class="ms-auto icon icon-arrow-up"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="accordion-body p-0 summary pe-50 pb-30 mt-n5">
                            <?php echo wpautop($answer) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

