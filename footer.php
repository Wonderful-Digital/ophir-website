<?php
$disclaimer = get_field("disclaimer", "option") ?: "";
$copyright = get_field("copyright", "option") ?: "";
$address = get_field("address", "option") ?: "";
$footer_logo_id = get_field("logo", "option") ?: 0;

$footer_logo = ophir_get_image_url($footer_logo_id);

?>
</main>
<footer class="footer section-dark border-top border-black-l20">
    <div class="container footer_inner px-20 px-lg-150 py-25 py-lg-50 text-black-l50 paragraph-s">
        <div class="d-flex flex-column flex-lg-row flex-lg-wrap gap-30 gap-lg-20 mb-30 justify-content-end">
            <div class="footer_col">
                <a href="<?= site_url('/')  ?>" class="footer_logo d-inline-block mb-10">
                    <?php if($footer_logo) { ?>
                    <img class="w-100" src='<?= $footer_logo ?>' alt='<?php bloginfo( 'name' ); ?>'/>
                    <?php } ?>
                </a>
                <div class="">
                    <?= wpautop($address) ?>
                </div>
            </div>
	        <?php

	        wp_nav_menu([
		        'menu' => '',
                'menu_class' => '',
		        'container' => '',
		        'items_wrap'  => '%3$s',
		        'add_ul_class'  => 'footer_col',
		        'first_item_class'  => 'footer_col-title fw-medium mb-20',
		        'add_li_class'  => '',
		        'nav_menu_submenu_css_class'=> 'd-flex flex-column gap-10 text-white',
		        'echo' => true,
		        'theme_location' => 'footer',
		        'walker' => new Ophir_Link_Walker_Nav_Menu(),
	        ]);

	        ?>
        </div>
        <div class="paragraph-xs">
	        <?= $disclaimer; ?>

            <div class="d-flex flex-wrap gap-20 text-white pt-40">
	            <?php

	            wp_nav_menu([
		            'menu' => '',
		            'menu_class' => '',
		            'container' => '',
		            'items_wrap'  => '%3$s',
		            'add_ul_class'  => '',
		            'add_li_class'  => '',
                    'remove_li' => true,
		            'nav_menu_submenu_css_class'=> '',
		            'echo' => true,
		            'theme_location' => 'footer-bottom',
		            'walker' => new Ophir_Link_Walker_Nav_Menu(),
	            ]);

	            ?>
            </div>
        </div>
    </div>
</footer>

</div>
<?php wp_footer(); ?>
<script>
(function($){
  $(document).on('wpformsAjaxSubmitSuccess', function(event, detail){
    window.dataLayer = window.dataLayer || [];
    dataLayer.push({
      event: 'wpformsSubmissionSuccess',
      form_id: detail.formId
    });
  });
})(jQuery);
</script>
</body>
</html>
