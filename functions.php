<?php
/**
 * Ophir functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Ophir
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function ophir_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Ophir, use a find and replace
		* to change 'ophir' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'ophir', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Left', 'ophir' ),
			'primary_right' => esc_html__( 'Primary Right', 'ophir' ),
			'footer' => esc_html__( 'Footer', 'ophir' ),
			'footer-bottom' => esc_html__( 'Footer Bottom', 'ophir' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'ophir_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'ophir_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function ophir_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ophir_content_width', 640 );
}
add_action( 'after_setup_theme', 'ophir_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function ophir_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'ophir' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'ophir' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ophir_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function ophir_scripts() {

    wp_enqueue_style( 'splide-style', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css',
	    array(),
	    '4.1.4'
    );

	$main_stylesheet_version = filemtime(get_template_directory() . '/ophir/build/assets/css/styles.min.css');
	wp_enqueue_style(
		'ophir-style',
		get_template_directory_uri() . '/ophir/build/assets/css/styles.min.css',
		array(),
		$main_stylesheet_version
	);

	wp_enqueue_script('splidejs','https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js',
		array('jquery'), '4.1.4'
	);

	$yourIR_ID = get_field('yourir_application_identify','options') ?? "example";
	wp_enqueue_script('yourIR',"https://yourir.info/$yourIR_ID.js");

	$main_scripts_version = filemtime(get_template_directory() . '/ophir/build/assets/js/bundle.min.js');
	wp_enqueue_script(
		'ophir-main',
		get_template_directory_uri() . '/ophir/build/assets/js/bundle.min.js',
		array('jquery','splidejs'),
		$main_scripts_version,
		true
	);


}
add_action( 'wp_enqueue_scripts', 'ophir_scripts' );


/**
 * Add support upload file svg , json
 */
function cc_mime_types($mimes) {

    $mimes['svg'] = 'image/svg+xml';
    $mimes['json'] = 'text/plain';

    return $mimes;

}

add_filter('upload_mimes', 'cc_mime_types');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load Flexible section.
 */
require get_template_directory() . '/inc/flexible-sections.php';

/**
 * Load ACF actions.
 */
require get_template_directory() . '/inc/acf-options.php';

/**
 * Load helpers.
 */
require get_template_directory() . '/inc/helpers.php';


/**
 * Load Custom Nav Walker.
 */
require get_template_directory() . '/inc/Ophir_Walker_Nav_Menu.php';

/**
 * Load Custom Nav Walker.
 */
require get_template_directory() . '/inc/Ophir_Link_Walker_Nav_Menu.php';

/**
 * Load Custom Pagination.
 */
require get_template_directory() . '/inc/custom-pagination.php';


/**
 * WPPopups Template: Ophir Standard Pop Up
 */
if ( class_exists( 'WPPopups_Template', false ) ) :
	/**
	 * Ophir Standard Pop Up
	 * Template for WPPopups.
	 */
	class WPPopups_Template_ophir_standard_pop_up extends WPPopups_Template {
	
		/**
		 * Primary class constructor.
		 *
		 * @since 2.0.0
		 */
		public function init() {
	
			// Template name
			$this->name = 'Ophir Standard Pop Up';
	
			// Template slug
			$this->slug = 'ophir_standard_pop_up';
			
			// Template description
			$this->description = 'Add your description here';
	
			// Template field and settings
			$this->data = array (
		'field_id' => 1,
		'content' => array (
			'popup_content' => '<h2 style="text-align: center;">[wpforms id="78"]</h2>',
		),
		'position' => array (
			'position' => 'centered',
		),
		'animation' => array (
			'animation' => 'fade',
		),
		'popup_box' => array (
			'width' => '750px',
			'padding' => '32',
			'radius' => '0',
			'auto_height' => 'yes',
			'height' => '430px',
		),
		'colors' => array (
			'show_overlay' => 'yes-color',
			'overlay_color' => 'rgba(23, 27, 32, 0.6)',
			'overlay_blur' => '2',
			'bg_color' => 'rgb(245, 234, 217)',
			'bg_img' => '',
			'bg_img_repeat' => 'no-repeat',
			'bg_img_size' => 'cover',
		),
		'border' => array (
			'border_type' => 'solid',
			'border_color' => 'rgba(23, 27, 32, 0)',
			'border_width' => '0',
			'border_radius' => '',
			'border_margin' => '0',
		),
		'shadow' => array (
			'shadow_color' => 'rgb(115, 115, 115)',
			'shadow_type' => 'none',
			'shadow_x_offset' => '0',
			'shadow_y_offset' => '0',
			'shadow_blur' => '0',
			'shadow_spread' => '0',
		),
		'close' => array (
			'close_color' => 'rgb(23, 27, 32)',
			'close_hover_color' => 'rgb(23, 27, 32)',
			'close_shadow_color' => 'rgba(0, 0, 0, 0)',
			'close_size' => '32',
			'close_position' => 'top_right',
		),
		'css' => array (
			'custom_css' => '#spu-3389 .spu-container {
			padding: 50px 50px;
			background-color: #F5EAD9; 
			color: #35404b; 
	}
	
	#spu-3389 .spu-container .spu-close {
			color: #003765; 
			background: none;
			border: none;
			cursor: pointer;
			top: 16px;
			right: 20px;
			padding: 8px;
			font-weight: 400;
	}
	
	@media (max-width: 768px) {
			#spu-3389 .spu-container {
					padding-left: 20px;
					padding-right: 20px;
					font-size: 18px;
			}
	
			#spu-3389 .spu-container h2 {
					font-size: 24px;
					line-height: 3.5 rem;
			}
	}
	
	#spu-3389 h2 {
			text-align: left !important;
			font-size: 3.2rem !important;
	}
	
	#spu-3389 .header-subscribe_title{
	line-height: 4rem;
	}
	
	#spu-3389 .wpforms-submit{
			margin: 0 auto;
	}
	
	#spu-3389 .wpforms-field {
	padding-bottom: 0px !important;
			margin-bottom: 20px !important;
	}
	
	#spu-3389 .wpforms-field-layout .{
		 padding: 5px !important;
	}
	
	#spu-3389 .wpforms-container{
		 padding:0 !important
	}
	
	#spu-3389 .wpforms-container .wpforms-field-layout {
	margin-bottom:0px !important;
	padding: 0!important;
	}
	
	 #spu-3389 div.wpforms-container-full form {
	padding-bottom: 0px !important;
			margin-bottom: 0;
	}
	
	#spu-3389 h2 {
		 text-align:left !important;
	}
	',
		),
		'global_rules' => array (
			'group_0' => array (
				'rule_0' => array (
					'rule' => 'page_type',
					'operator' => '==',
					'value' => 'all_pages',
				),
			),
		),
	);
		}
	}
	new WPPopups_Template_ophir_standard_pop_up;
	endif;