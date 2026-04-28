<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Ophir
 */


$post = get_post();
$post_title = $post->post_title;
$post_content = $post->post_content;
$post_date = ophir_format_post_date($post->post_date);
$next_post = get_next_post();
$previous_post = get_previous_post();
$author_name = get_field("author_name", $post->ID);
$author_link_obj = get_field("link", $post->ID);
$author_link = $author_link_obj ? $author_link_obj['url'] : "";
$target = $author_link_obj ? $author_link_obj['target'] : "";
$post_category = ophir_get_primary_category($post->ID);
$post_url = get_permalink($post->ID);
$cta_author_type = get_field('cta_type', $post->ID);
$cta_author_type = $cta_author_type ?: 'link';
$cta_author_form_id = get_field('cta_form_id', $post->ID);
$yoast_title = ophir_get_yoast_title_from_post_id($post->ID);
$href_mailto = "mailto:?subject=$yoast_title&body=$post_url";
$page_article_listing_url = get_field("page_article_listing", "option");


$html_h3_author = "<h3 class='article-header_author'><span>$author_name</span></h3>";

$full_html_author = $html_h3_author;

if ($cta_author_type === 'link' && $author_link) {
    $full_html_author = "<a class='text-underline' title='$author_name' href='$author_link' 
            target='$target'> $html_h3_author</a> ";
} elseif ($cta_author_type === 'flyout_form' && $cta_author_form_id) {
    $cta_author_form_click_point = ophir_get_clickpoint_by_id($cta_author_form_id);
    $full_html_author = "<a class='text-underline' title='$author_name' href='#' data-button-trigger data-target='#$cta_author_form_click_point'>
                    $html_h3_author </a>";


}


?>


    <section class="container section-top article-header">
        <div class="article-header_date fw-medium">
            <span><?= $post_date ?></span>
        </div>
        <h1 class="article-header_title heading-xxl js-splitText">
            <?= $post_title ?>
        </h1>
        <h4 class="d-block article-header_time">
            <span>
                <?php if ($page_article_listing_url): ?>
                    <a href='<?php echo "$page_article_listing_url?cat=$post_category->slug" ?>'><?= $post_category->cat_name ?></a>
                <?php else: ?>
                    <?= $post_category->cat_name ?>
                <?php endif; ?> •
            <?php echo ophir_get_reading_time($post_content) ?>
            </span>
        </h4>
        <?php if ($author_name): ?>
            <?= $full_html_author ?>
        <?php endif; ?>
    </section>

    <section class="container article-content">
        <div class="article-content_inner d-flex position-relative flex-column flex-lg-row">
            <div class="article-content_left position-sticky start-0 d-flex d-lg-block z-3">
                <a title="Back to Insights" href="<?= $page_article_listing_url ?>" class="button outline">
                    <span>Back to Insights</span>
                    <span>Back to Insights</span>
                </a>
                <div class="article-content_socials d-flex flex-lg-column">
                    <a title="Linkedin" target="_blank"
                       href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $post_url ?>"
                       class="button-icon filled">
                        <span class="icon icon-linkin"></span>
                    </a>

                    <!--                <a target="_blank" href="https://www.facebook.com/sharer.php?u=-->
                    <?php //echo $post_url ?><!--"-->
                    <!--                   class="button-icon filled">-->
                    <!--                    <span class="icon icon-facebook"></span>-->
                    <!--                </a>-->
                    <!---->
                    <!--                <a target="_blank" href="https://twitter.com/share?url=-->
                    <?php //echo $post_url ?><!--"-->
                    <!--                   class="button-icon filled">-->
                    <!--                    <span class="icon icon-twitter"></span>-->
                    <!--                </a>-->
                    <a title="Send mail" target="_blank" href="<?= $href_mailto ?>" class="button-icon filled">
                        <span class="icon icon-mail"></span>
                    </a>
                    <a href="#" data-copy="<?= $post_url ?>" title="Share link" class="button-icon filled">
                        <span class="icon icon-return"></span>
                    </a>
                </div>
            </div>
            <div class="article-content_description">
                <?php the_content(); ?>
            </div>
        </div>
    </section>


    <section class="container article-next-prev">
        <div class="article-next-prev_inner d-flex">
            <div class="w-50 js_article-next-prev">
                <?php if ($previous_post) { ?>
                    <h4 class="article-next-prev_title">Previous</h4>
                    <span class="article-next-prev_time d-block fw-medium"><?php echo ophir_format_post_date($previous_post->post_date) ?></span>
                    <a title="<?php echo $previous_post->post_title ?>"
                       href="<?php echo get_permalink($previous_post->ID); ?>"
                       class="article-next-prev_name text-underline">
                        <?php echo $previous_post->post_title ?>
                    </a>

                <?php } ?>
            </div>
            <div class="w-50 js_article-next-prev">
                <?php if ($next_post) { ?>
                    <h4 class="article-next-prev_title">Next</h4>
                    <span class="article-next-prev_time d-block fw-medium"><?php echo ophir_format_post_date($next_post->post_date) ?></span>
                    <a title="<?php echo $next_post->post_title ?>" href="<?php echo get_permalink($next_post->ID); ?>"
                       class="article-next-prev_name text-underline">
                        <?php echo $next_post->post_title ?>
                    </a>
                <?php } ?>
            </div>
        </div>
    </section>

<?php ophir_render_flexible_sections(); ?>