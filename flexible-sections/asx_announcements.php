<?php
$row = get_row(true);

if (empty($row))
    return;

$acf_fc_layout = $row['acf_fc_layout'];
$background = get_sub_field('background_color');
$section_id = get_sub_field('section_id');

$section_id = $section_id ?: 'section-tables';

$pageSize = get_sub_field('page_size');
$startYear = get_sub_field('start_year');
$note = get_sub_field('note');
$body = get_sub_field('body');
$heading = get_sub_field('heading');

?>
<section id="<?= $section_id ?>" class="table section-<?= $background?> <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
        <div class="container px-20 py-40 px-lg-150 py-lg-100 d-flex flex-column gap-70"  data-yourir="announcements pageSize=<?= $pageSize ?> startYear=<?= $startYear ?>">
            <div class="table_item d-flex flex-wrap gap-10">
                <h2 class="heading-xl w-100"><span><?= $heading ?></span></h2>
                <div class="w-100 tab-container">
                    <nav>
                        <div class="nav nav-tabs d-flex gap-20 overflow-x-auto overflow-y-hidden me-n20 pe-20"
                             role="tablist">
                            <?php

                            for($i = 1; $i <= ((int)date('Y')+1 - (int)$startYear); $i++) {
                                ?>
                                <button type="button"
                                        class="nav-link pb-8 tab-menu" data-yourir="navYear<?= $i ?>"></button>
                            <?php
                            } ?>

                        </div>
                    </nav>
                    <div class="tab-content">
                        <div class="">
                            <div class="tab-content overflow-x-auto overflow-y-hidden me-n20 pe-20 pt-20">
                                <table class="tablepress tablepress-id-6 text-nowrap dataTable no-footer" data-yourir="ifnot isEmpty">
                                    <thead>
                                    <tr class="row-1">
                                        <?php  foreach ($body as $item) { ?>
                                            <th><?= $item['heading'] ?></th>
                                        <?php } ?>
                                    </tr>
                                    </thead>
                                    <tbody data-yourir="items">
                                    <tr>
                                        <?php  foreach ($body as $item) { ?>
                                            <?php if($item['yourir_filed_types'] === 'normal'){ ?>

                                            <td>
                                                <?php foreach($item['yourir_fields'] as $field){ ?>
                                                    <span data-yourir="<?= $field['yourir_field'] ?? '' ?>"></span>
                                                <?php } ?>
                                            </td>
                                            <?php } else { ?>
                                            <td><a href="#"><?= $item['yourir_link_title'] ?? '' ?></a> - <span data-yourir="<?= $item['yourir_link_field'] ?? '' ?>"></span></td>
                                            <?php } ?>
                                        <?php } ?>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="dataTables_paginate paging_simple_numbers" data-yourir="ifnot isEmpty">

                                    <!--<button class="paginate_button previous" data-yourir="prevPage"><span class="button-icon outline"><span class="icon icon-arrow-left"></span></span></button>-->
                                    <div class="paginate_wrapper">
                                        <button class="paginate_button first-page" data-yourir="firstPage">
                                            <span class="button-icon outline"><span class="icon icon-double-arrow-left"></span></span>
                                        </button>
                                        <button class="paginate_button previous" data-yourir="prevPage">
                                            <span class="button-icon outline"><span class="icon icon-arrow-left"></span></span>
                                        </button>
                                        <button class="paginate_button" role="link" data-yourir="navPage1"></button>
                                        <button class="paginate_button" role="link" data-yourir="navPage2"></button>
                                        <button class="paginate_button" role="link" data-yourir="navPage3"></button>
                                        <button class="paginate_button" role="link" data-yourir="navPage4"></button>
                                        <button class="paginate_button" role="link" data-yourir="navPage5"></button>
                                        <button class="paginate_button next" data-yourir="nextPage">
                                            <span class="button-icon outline"><span class="icon icon-arrow-right"></span></span>
                                        </button>
                                        <button class="paginate_button last-page" data-yourir="lastPage">
                                            <span class="button-icon outline"><span class="icon icon-double-arrow-right"></span></span>
                                        </button>
                                    </div>
                                    <!--<button class="paginate_button next" data-yourir="nextPage"><span class="button-icon outline"><span class="icon icon-arrow-right"></span></span></button>-->
                                </div>
                                <div data-yourir="if isEmpty">
                                    No results
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="summary paragraph-xs js-splitText">
                    <?= $note ?>
                </div>
            </div>
        </div>
    </section>