<?php


$primary_button_type = get_field('primary_button_type', 'option');
$primary_group = get_field("primary_group", "option") ?: [];
if(!empty($primary_group)){
	$primary_button_text = $primary_group['primary_button_text'];
	$primary_button = $primary_group['primary_button'];
	$primary_form_id = $primary_group["primary_button_form_id"];
	$primary_form_click_point = ophir_get_clickpoint_by_id($primary_form_id);
}


$secondary_button_type = get_field('secondary_button_type', 'option');
$secondary_group = get_field("secondary_group", "option") ?: [];
if(!empty($secondary_group)){
	$secondary_button_text = $secondary_group['secondary_button_text'];
	$secondary_form_id = $secondary_group['secondary_button_form_id'];
	$secondary_button = $secondary_group['secondary_button'];
	$secondary_form_click_point = ophir_get_clickpoint_by_id($secondary_form_id);
}


$tertiary_button_type = get_field('tertiary_button_type', 'option');
$tertiary_group = get_field("tertiary_group", "option") ?: [];
if(!empty($tertiary_group)){
	$tertiary_button_text = $tertiary_group['tertiary_button_text'];
	$tertiary_button = $tertiary_group['tertiary_button'];
	$tertiary_button_form_id = $tertiary_group["tertiary_button_form_id"];
	$tertiary_form_click_point = ophir_get_clickpoint_by_id($tertiary_button_form_id);
}


$logo_dark_id = get_field("logo_dark", "option");
$logo_light_id = get_field("logo_light", "option");

$logo_dark_url = ophir_get_image_url($logo_dark_id);
$logo_light_url = ophir_get_image_url($logo_light_id);
$alt_logo_dark = ophir_get_image_alt_text($logo_dark_id);
$alt_logo_light = ophir_get_image_alt_text($logo_light_id);



?>

<nav class="container nav d-flex justify-content-between overflow-hidden">
    <div class="header-left">
        <div class="d-flex align-items-center h-100">
            <a href="<?= home_url("/") ?>" class="d-flex nav-logo">
                <img class="nav-logo_image" src='<?php echo  $logo_dark_url ?>' data-theme="dark" alt='<?php echo $alt_logo_dark ?>'/>
                <img class="nav-logo_image" src='<?php echo $logo_light_url ?>' data-theme="light" alt='<?php echo $alt_logo_light  ?>'/>
            </a>
            <button type="button" class="button-nav" data-button-trigger data-class-active="is-menu-open">
                <span class="nav-icon"></span>
            </button>
        </div>
    </div>
    <div class="d-flex align-items-center header-right">
        <?php if($tertiary_button_type === 'flyout_form' && !empty($tertiary_form_click_point)) { ?>
            <button type="button" class="d-none d-lg-block button outline"  data-button-trigger data-target="#<?= $tertiary_form_click_point ?>">
                <span><?php echo $tertiary_button_text ?? "" ?></span>
                <span><?php echo $tertiary_button_text ?? "" ?></span>
            </button>
        <?php } else if(!empty($tertiary_button)) { ?>
            <a class="d-none d-lg-block button outline"
               href="<?= $tertiary_button['url'] ?>"
               title="<?= $tertiary_button['title'] ?>"
               target="<?= $tertiary_button['target'] ?>"
               >
                <span><?php echo $tertiary_button['title'] ?></span>
                <span><?php echo $tertiary_button['title'] ?></span>
            </a>
        <?php } ?>
        <?php if($primary_button_type === 'flyout_form' && !empty($primary_form_click_point)) { ?>
            <button type="button" class="d-none d-lg-block button outline"  data-button-trigger data-target="#<?= $primary_form_click_point ?>">
                <span><?php echo $primary_button_text ?? "" ?></span>
                <span><?php echo $primary_button_text ?? "" ?></span>
            </button>
        <?php } else if(!empty($primary_button)) { ?>
            <a class="d-none d-lg-block button outline"
               href="<?= $primary_button['url'] ?>"
               title="<?= $primary_button['title'] ?>"
               target="<?= $primary_button['target'] ?>"
               >
                <span><?php echo $primary_button['title'] ?></span>
                <span><?php echo $primary_button['title'] ?></span>
            </a>
        <?php } ?>
	    <?php if($secondary_button_type === 'flyout_form' && !empty($secondary_form_click_point)) { ?>
            <button type="button" class="button"  data-button-trigger data-target="#<?= $secondary_form_click_point ?>">
                <span><?php echo $secondary_button_text ?? "" ?></span>
                <span><?php echo $secondary_button_text ?? "" ?></span>
            </button>
	    <?php } else if(!empty($secondary_button)) { ?>
            <a class="button"
               href="<?= $secondary_button['url'] ?>"
               title="<?= $secondary_button['title'] ?>"
               target="<?= $secondary_button['target'] ?>"
            >
                <span><?php echo $secondary_button['title'] ?></span>
                <span><?php echo $secondary_button['title'] ?></span>
            </a>
	    <?php } ?>
    </div>
</nav>
