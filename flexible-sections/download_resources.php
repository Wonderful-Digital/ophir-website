<?php
$row = get_row(true);

if (empty($row))
	return;

$acf_fc_layout = $row['acf_fc_layout'];

// acf
$heading = get_sub_field('heading');
$download_resources = get_sub_field('download_resources') ?: [];

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-download';
?>
<section id="<?= $section_id ?>" class="download section-grey <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
    <div class="container py-40 px-20 py-lg-100 px-lg-150">
        <h2 class="heading-xl mb-70"><?= $heading ?></h2>
        <div class="d-flex flex-wrap column-gap-50 row-gap-20 paragraph-s text-primary-black">
            <?php foreach ($download_resources as $download_resource) { ?>
                <a class="d-flex align-items-center gap-5 text-reset"
                    <?php if ($download_resource['file_source'] === 'internal') { ?>
                        href="<?= $download_resource['item']['url'] ?>"
                        download="download"
                    <?php } else { ?>
                        href="<?= $download_resource['file_url']['url'] ?>"
                        <?php if(!empty( $download_resource['file_url']['target'] )) { ?>
                            target="<?=$download_resource['file_url']['target'] ?>"
                       <?php }?>
                    <?php } ?>
                >
                <span class="icon_xs">
                    <img
                         <?php if ($download_resource['file_source'] === 'internal') { ?>
                             src="<?= site_url('/wp-content/themes/ophir/ophir/assets/images/icon/download.svg') ?>"
                             alt="<?= $download_resource['item']['title'] ?> (<?= size_format($download_resource['item']['filesize']) ?>)"
                         <?php } else { ?>
                             src="<?= site_url('/wp-content/themes/ophir/ophir/assets/images/icon/link-external.svg') ?>"
                             alt="<?= $download_resource['file_url']['title'] ?>"
                         <?php } ?>
                         class="w-100 h-100 object-fit-cover">
                </span>
                    <?php if ($download_resource['file_source'] === 'internal') { ?>
                        <span class="text-underline"><?= $download_resource['item']['title'] ?> (<?= size_format($download_resource['item']['filesize']) ?>)</span>
                    <?php } else { ?>
                        <span class="text-underline"><?= $download_resource['file_url']['title'] ?>
<!--                            --><?php //= !empty($download_resource['file_size']) ? '(' . size_format($download_resource['file_size']) . ')' : '' ?><!-- -->
                        </span>
                    <?php } ?>
                </a>
            <?php } ?>
        </div>
    </div>
</section>


