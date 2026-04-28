 <?php
$logo_light_id = get_field("logo_light", "option");

$flyout_forms = get_field("flyout_forms", "option") ?: [];

$forms = [];
foreach ($flyout_forms as $flyout_form){
    $flyout_form_click_point = ophir_get_clickpoint_by_id($flyout_form['form_id']);
    if(!empty($flyout_form_click_point)){
        $forms[$flyout_form_click_point] = ophir_get_wpforms_shortcode_by_id($flyout_form['form_id']);
    }
}

// Add button form IDs
$primary_button_type = get_field('primary_button_type', 'option');
$primary_group = get_field("primary_group", "option") ?: [];
if($primary_button_type === 'flyout_form' && !empty($primary_group)){
    $primary_form_id = $primary_group["primary_button_form_id"];
    $primary_form_click_point = ophir_get_clickpoint_by_id($primary_form_id);
    if(!empty($primary_form_click_point) && !isset($forms[$primary_form_click_point])){
        $forms[$primary_form_click_point] = ophir_get_wpforms_shortcode_by_id($primary_form_id);
    }
}

$secondary_button_type = get_field('secondary_button_type', 'option');
$secondary_group = get_field("secondary_group", "option") ?: [];
if($secondary_button_type === 'flyout_form' && !empty($secondary_group)){
    $secondary_form_id = $secondary_group['secondary_button_form_id'];
    $secondary_form_click_point = ophir_get_clickpoint_by_id($secondary_form_id);
    if(!empty($secondary_form_click_point) && !isset($forms[$secondary_form_click_point])){
        $forms[$secondary_form_click_point] = ophir_get_wpforms_shortcode_by_id($secondary_form_id);
    }
}

$tertiary_button_type = get_field('tertiary_button_type', 'option');
$tertiary_group = get_field("tertiary_group", "option") ?: [];
if($tertiary_button_type === 'flyout_form' && !empty($tertiary_group)){
    $tertiary_button_form_id = $tertiary_group["tertiary_button_form_id"];
    $tertiary_form_click_point = ophir_get_clickpoint_by_id($tertiary_button_form_id);
    if(!empty($tertiary_form_click_point) && !isset($forms[$tertiary_form_click_point])){
        $forms[$tertiary_form_click_point] = ophir_get_wpforms_shortcode_by_id($tertiary_button_form_id);
    }
}

$logo_light_url = ophir_get_image_url($logo_light_id);

foreach ($forms as $click_point => $shortcode){
?>
        <aside id="<?= $click_point ?>" class="flyout-form position-fixed top-0 w-100 vh-100 overflow-hidden">
            <div class="flyout-form_wrapper h-100">
                <div class="flyout-form_close d-flex align-items-center w-100">
                    <a href="<?= home_url('/') ?>" class="d-xl-none d-flex nav-logo">
                        <img class="nav-logo_image" src='<?= $logo_light_url ?>' alt='<?php echo get_bloginfo( 'name' ); ?>'/>
                    </a>

                    <button type="button" class="button outline ms-auto"
                            data-button-trigger data-target="#<?= $click_point ?>">
                        <span>Close</span>
                        <span>Close</span>
                    </button>
                </div>
                <div class="flyout-form_inner h-100 overflow-auto" data-lenis-prevent>
	                <?= do_shortcode($shortcode) ?>
                </div>
            </div>
        </aside>
<?php
}
?>