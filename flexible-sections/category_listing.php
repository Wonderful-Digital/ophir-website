<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];

$category_ids = get_sub_field('categories');
$cat_slug_from_query = "";
$cat_slugs = [];
if (isset($_GET['cat'])) {
    $cat_slug_from_query = $_GET['cat']?:"";
}

if ($cat_slug_from_query) {
    $cat_slugs = explode("|", $cat_slug_from_query );
}

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-insights-listing';


$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

$current_page_id = get_the_ID();
$current_page_url = get_the_permalink();

$categories = get_categories([
    'include' => $category_ids
]);
$picked_categories = [];

foreach($category_ids as $id) {
    foreach($categories as $item) {
        if ( $item->term_id === $id) {
	        $picked_categories[] = $item;
        }
    }
}

$arg_query_post = [
    'post_status' => 'publish',
    'orderby' => array(
        'date' => 'DESC',
        'title' => 'ASC'
    ),
    'posts_per_page' => 11,
    'paged' => $paged,
    'category__in' => $category_ids
];

$category_ids_selected = [];
if ($cat_slugs) {
    foreach ($picked_categories as $item) {
        if (in_array($item->slug, $cat_slugs)) {
            $category_ids_selected[] = $item->term_id;
        }
    }

    if (count($category_ids_selected) > 0) {
        $arg_query_post['category__in'] = $category_ids_selected;
    }
}
$list = new WP_Query($arg_query_post);
?>


<section id="<?= $section_id ?>" class="insights-listing">
    <div class="container insights-listing_inner pt-20 pb-25 px-20 px-lg-150">
        <div class="insights-listing_filter d-flex flex-wrap gap-10 py-25">
            <?php if (!empty($category_ids_selected)) { ?>
            <a href="<?= $current_page_url ?>" class="button-icon is-selected">
                <span class="icon icon-close"></span>
            </a>
            <?php } ?>
            <?php

            foreach ($picked_categories as $cat_item):

                $parameter = $cat_slugs;
                $parameter[] = $cat_item->slug;
                $parameter = array_unique($parameter);
                $query_str_cat =  implode("|", $parameter);

                $clazz = "";
                if (in_array($cat_item->slug, $cat_slugs)) {

                    if (($key = array_search($cat_item->slug, $parameter)) !== false) {
                        unset($parameter[$key]);
                    }
                    $query_str_cat = implode("|", $parameter);
                    $clazz = "is-selected";
                }

                if ($query_str_cat) {
                    $href = "$current_page_url?cat=$query_str_cat";
                }else{
                    $href = $current_page_url;
                }


                ?>
                <a href='<?= $href ?>' class="button outline flex-none <?=$clazz?>">
                    <span><?= $cat_item->name ?></span>
                    <span><?= $cat_item->name ?></span>
                </a>
            <?php endforeach; ?>

        </div>
        <div class="insights-listing_items gap-20 my-25">

            <?php if ($list->have_posts()) :
                while ($list->have_posts()) :
                    $list->the_post();
                    $post_category = ophir_get_primary_category(get_the_ID());
                    $min_read = ophir_get_reading_time(get_the_content());
                    ?>

                    <a href="<?php echo get_permalink() ?>" class="insights-listing_item d-flex py-25">
                        <div class="flex-1">
                            <div class="insights-listing_date paragraph-s fw-medium text-reset mb-5">
                                <?php echo get_the_date('j M, Y') ?>
                            </div>
                            <h3 class="insights-listing_subheading heading-l mb-5">
                                <?= the_title() ?>
                            </h3>
                            <div class="insights-listing_time paragraph-s">
                                <?= $post_category->name ?> • <?= $min_read ?>
                            </div>
                        </div>
                        <div class="flex-none align-self-center">
                            <button type="button" class="button-icon outline">
                                <span class="icon icon-arrow-right"></span>
                            </button>
                        </div>
                    </a>

                <?php endwhile;
                wp_reset_postdata();
            endif; ?>
        </div>
        <div class="insights-listing_pagination d-flex align-items-center gap-20 my-20 pt-25 pb-10">

            <?php
            echo ophir_paginate_links(array(
                'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                'total' => $list->max_num_pages,
                'current' => max(1, get_query_var('paged')),
                'format' => '?paged=%#%',
                'show_all' => false,
                'type' => 'plain',
                'end_size' => 2,
                'mid_size' => 1,
                'prev_next' => true,
                'prev_text' => '<span class="icon icon-arrow-left"></span>',
                'next_text' => '<span class="icon icon-arrow-right"></span>',//sprintf(__('>', 'text-domain')),
                'add_args' => false,
                'add_fragment' => '',
            ));
            ?>
        </div>
    </div>
</section>



