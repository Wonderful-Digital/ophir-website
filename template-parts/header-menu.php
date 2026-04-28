<?php
$copyright = get_field("copyright", "option") ?: "";
$disclaimer = get_field("disclaimer", "option") ?: "";

?>
<aside class="header-menu position-fixed top-0 vh-100 w-100 overflow-hidden">
    <div class="position-absolute top-0 left-0 d-none d-md-flex w-100 h-100">
        <div class="bg-primary-black w-50"></div>
        <div class="bg-gold-25 w-50"></div>
    </div>
    <div class="container d-flex align-items-end h-100 position-relative">
        <div class="position-absolute header-menu_inner overflow-auto" data-lenis-prevent>
            <div class="header-menu_wrapper d-flex flex-column justify-content-end">
                <div class="flex-1 d-md-flex align-items-center">
                    <div class="header-menu_cols w-100 h-100 d-md-flex">
                        <div class="header-menu_col flex-1">
                            <?php
                            wp_nav_menu([
                                'menu' => '',
                                'container' => '',
                                'menu_class' => 'd-flex flex-column nav-list',
                                'add_li_class'  => 'slide-up',
                                'nav_menu_submenu_css_class'=> 'd-flex flex-column nav-list',
                                'echo' => true,
                                'theme_location' => 'primary',
                                'walker' => new Ophir_Walker_Nav_Menu(),
                                'link_before' => '<span>',
                                'link_after' => '</span>',
                            ]);
                        ?>
                    </div>
                    <div class="header-menu_col flex-1">
	                    <?php

	                    wp_nav_menu([
		                    'menu' => '',
		                    'container' => '',
		                    'menu_class' => 'd-flex flex-column nav-list',
		                    'add_li_class'  => 'slide-up',
		                    'nav_menu_submenu_css_class'=> 'd-flex flex-column nav-list',
		                    'echo' => true,
		                    'theme_location' => 'primary_right',
		                    'walker' => new Ophir_Walker_Nav_Menu(),
		                    'link_before' => '<span>',
		                    'link_after' => '</span>',
	                    ]);

	                    ?>
                    </div>
                    </div>
                </div>
				<div class="header-menu_footer d-md-flex justify-content-end align-items-center  flex-wrap">
					<?php

					wp_nav_menu([
						'menu' => '',
						'container' => '',
						'add_li_class'  => 'slide-up',
						'menu_class' => 'd-flex nav-list mb-lg-0',
						'echo' => true,
						'theme_location' => 'footer-bottom',
						'walker' => new Ophir_Link_Walker_Nav_Menu(),
					]);

					?>
					<div class="copyright slide-up">
						<div><?= $copyright ?></div>
					</div>
				</div>
<!--				<div class="header-menu_summary slide-up">-->
<!--					<div>--><?php //= $disclaimer ?><!--</div>-->
<!--				</div>-->
            </div>
        </div>
    </div>
</aside>