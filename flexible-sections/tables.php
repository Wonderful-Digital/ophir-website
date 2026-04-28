<?php

$background = get_sub_field('background_color');
$tables = get_sub_field('tables');

$section_id = get_sub_field('section_id');
$section_id = $section_id ?: 'section-tables';

?>
<?php if ($background === 'beige') { ?>
    <section id="<?= $section_id ?>" class="table section-beige <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
        <div class="container px-20 px-lg-150 py-35 d-flex flex-column gap-70">
            <?php foreach ($tables as $table) { ?>
                <?php
                $heading = $table['heading'];
                $table_shortcode = "[table id={$table['table_id']}/]";
                $note = $table['note'];
                ?>
                <div class="table_item d-flex flex-wrap gap-10">
                    <h2 class="heading-l w-100"><span><?= $heading ?></span></h2>
                    <div class="w-100">
                        <div class="table_wrapper overflow-x-auto overflow-y-hidden me-n20 pe-20">
                            <?= do_shortcode($table_shortcode) ?>
                        </div>
                    </div>
                    <div class="summary paragraph-xs js-splitText">
                        <?= $note ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } else { ?>
    <section id="<?= $section_id ?>" class="table section-white <?= ophir_get_dot_navigation_class(get_sub_field('dot_navigation')) ?>" <?= ophir_get_dot_navigation_title(get_sub_field('section_title')) ?>>
        <div class="container px-20 py-40 px-lg-150 py-lg-100 d-flex flex-column gap-70">
            <?php foreach ($tables as $table) { ?>
                <?php
                $heading = $table['heading'];
                $table_shortcode = "[table id={$table['table_id']} /]";
                $note = $table['note'];
                $table_type = $table['table_type'];
                $tab_tables = $table['tab_tables'];
                ?>
                <div class="table_item d-flex flex-wrap gap-10">
                    <h2 class="heading-xl w-100"><span><?= $heading ?></span></h2>
                    <?php if ($table_type === 'single') { ?>
                    <div class="w-100">
                        <div class="table_wrapper overflow-x-auto overflow-y-hidden me-n20 pe-20">
                        <?= do_shortcode($table_shortcode) ?>
                        </div>
                    </div>
                    <?php } else { ?>
                        <div class="w-100 tab-container">
                            <nav>
                                <div class="nav nav-tabs d-flex gap-20 overflow-x-auto overflow-y-hidden me-n20 pe-20"
                                     role="tablist">
                                    <?php foreach ($tab_tables as $tab_table) { ?>
                                        <button type="button"
                                                class="nav-link pb-8 tab-menu"><?= $tab_table['tab_heading'] ?></button>
                                    <?php } ?>

                                </div>
                            </nav>
                            <div class="tab-content">
                                <?php foreach ($tab_tables as $tab_table) { ?>
                                    <?php
                                    $tab_table_shortcode = "[table id={$tab_table['tab_table_id']} /]";
                                    ?>
                                    <div class="tab-pane">
                                        <div class="tab-content overflow-x-auto overflow-y-hidden me-n20 pe-20 pt-20">
                                            <?= do_shortcode($tab_table_shortcode) ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="summary paragraph-xs js-splitText">
                        <?= $note ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>
