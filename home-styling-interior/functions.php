<?php
/**
 * Home Styling Interior functions and definitions
 *
 * @package Home Styling Interior
 * @since 1.0
 */

if ( ! function_exists( 'home_styling_interior_support' ) ) :
	function home_styling_interior_support() {

		load_theme_textdomain( 'home-styling-interior', get_template_directory() . '/languages' );

		add_theme_support( 'html5', array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		add_theme_support( 'custom-background', apply_filters( 'home_styling_interior_custom_background', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        )));
		
		add_theme_support( 'wp-block-styles' );

		add_editor_style( 'style.css' );

		define('HOME_STYLING_INTERIOR_BUY_NOW',__('https://www.themescarts.com/products/home-styling-wordpress-theme/','home-styling-interior'));
		define('HOME_STYLING_INTERIOR_FOOTER_BUY_NOW',__('https://www.themescarts.com/products/free-interior-wordpress-theme/','home-styling-interior'));

	}
endif;
add_action( 'after_setup_theme', 'home_styling_interior_support' );

/*-------------------------------------------------------------
 Enqueue Styles
--------------------------------------------------------------*/

if ( ! function_exists( 'home_styling_interior_styles' ) ) :
	function home_styling_interior_styles() {
		// Register theme stylesheet.
		wp_enqueue_style('home-styling-interior-style', get_stylesheet_uri(), array(), wp_get_theme()->get('version') );
		wp_enqueue_style('home-styling-interior-style-blocks', get_template_directory_uri(). '/assets/css/blocks.css');
		wp_enqueue_style('home-styling-interior-style-responsive', get_template_directory_uri(). '/assets/css/responsive.css');
		wp_style_add_data( 'home-styling-interior-basic-style', 'rtl', 'replace' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'home_styling_interior_styles' );

// Add block patterns
require get_template_directory() . '/inc/block-patterns.php';
require_once get_theme_file_path( 'inc/home-styling-interior-theme-info-page/templates/class-theme-notice.php' );
require_once get_theme_file_path( 'inc/home-styling-interior-theme-info-page/class-theme-info.php' );

require_once get_theme_file_path( '/inc/customizer.php' );

function add_custom_footer_message() {
    echo '<p style="text-align: center; font-size: 14px;">توسعه توسط تیم <a href="https://mihanwp.com" target="_blank">میهن وردپرس</a></p>';
}
add_action('wp_footer', 'add_custom_footer_message');
?>