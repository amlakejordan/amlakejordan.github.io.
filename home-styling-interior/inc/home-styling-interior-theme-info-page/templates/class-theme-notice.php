<?php
/**
 * Theme Info Page
 *
 * @package Home Styling Interior
 */

namespace Home_Styling_Interior;

use const DAY_IN_SECONDS;

/**
 * Exit if accessed directly.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

new Home_Styling_Interior_Theme_Notice();

class Home_Styling_Interior_Theme_Notice {

	/** @var \WP_Theme */
	private $home_styling_interior_theme;

	private $home_styling_interior_url = 'https://www.themescarts.com/';

	/**
	 * Class construct.
	 */
	public function __construct() {
		$this->home_styling_interior_theme = wp_get_theme();

		add_action( 'init', array( $this, 'handle_dismiss_notice' ) );

		if ( ! \get_transient( 'home_styling_interior_notice_dismissed' ) ) {
			add_action( 'admin_notices', array( $this, 'home_styling_interior_render_notice' ) );
		}

		add_action( 'switch_theme', array( $this, 'show_notice' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'home_styling_interior_enqueue_notice_assets' ) );
	}

	/**
	 * Delete notice on theme switch.
	 *
	 * @return void
	 */
	public function show_notice() {
		\delete_transient( 'home_styling_interior_notice_dismissed' );
	}

	/**
	 * Enqueue admin styles and scripts.
	 */
	public function home_styling_interior_enqueue_notice_assets() {
		wp_enqueue_style(
			'home-styling-interior-theme-notice-css',
			get_template_directory_uri() . '/inc/home-styling-interior-theme-info-page/css/theme-details.css',
			array(),
			'1.0.0'
		);

		wp_enqueue_script(
			'home-styling-interior-theme-notice-js',
			get_template_directory_uri() . '/inc/home-styling-interior-theme-info-page/js/theme-details.js',
			array( 'jquery' ),
			'1.0.0',
			true
		);

		// Pass dynamic URL to JS
		wp_localize_script( 'home-styling-interior-theme-notice-js', 'HomeStylingInteriorTheme', array(
			'admin_url' => esc_url( admin_url( 'admin.php?page=themescarts' ) ),
		));
	}

	/**
	 * Render the admin notice.
	 */
	public function home_styling_interior_render_notice() {
		?>
		<div id="home-styling-interior-theme-notice" class="notice notice-info is-dismissible">
			<div class="home-styling-interior-content-wrap">
				<div class="home-styling-interior-notice-left">
					<?php
					$this->home_styling_interior_render_title();
					$this->home_styling_interior_render_content();
					$this->home_styling_interior_render_actions();
					?>
				</div>
				<div class="home-styling-interior-notice-right">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/screenshot.png' ); ?>" alt="<?php esc_attr_e( 'Theme Notice Image', 'home-styling-interior' ); ?>">
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render title.
	 */
	protected function home_styling_interior_render_title() {
		?>
		<h2>
			<?php
			printf(
				// translators: %s is the theme name
				esc_html__( 'Thank you for installing %s!', 'home-styling-interior' ),
				'<span>' . esc_html( $this->home_styling_interior_theme->get( 'Name' ) ) . '</span>'
			);
			?>
		</h2>
		<?php
	}

	/**
	 * Render content.
	 */
	protected function home_styling_interior_render_content() {
		$home_styling_interior_link = '<a href="' . esc_url( $this->home_styling_interior_url ) . '" target="_blank">' . esc_html__( 'ThemesCarts', 'home-styling-interior' ) . '</a>';

		$home_styling_interior_text = sprintf(
			/* translators: %1$s: Author Name, %2$s: Link */
			esc_html__( 'Unlock the full potential of your new store with %1$s! Get started today by visiting %2$s to explore a wide range of ready-to-use patterns and demo templates, designed to enhance your online shopping experience.', 'home-styling-interior' ),
			esc_html__( 'ThemesCarts', 'home-styling-interior' ),
			$home_styling_interior_link
		);

		echo wp_kses_post( wpautop( $home_styling_interior_text ) );
	}

	/**
	 * Render action buttons.
	 */
	protected function home_styling_interior_render_actions() {
		$home_styling_interior_more_info_url = admin_url( 'themes.php?page=home-styling-interior-theme-info-page' );
		?>
		<div class="notice-actions">
			<a href="<?php echo esc_url( $home_styling_interior_more_info_url ); ?>" id="btn-install-activate">
				<?php esc_html_e( 'Click Here For Theme Info', 'home-styling-interior' ); ?>
			</a>
			<form class="home-styling-interior-notice-dismiss-form" method="post">
				<button type="submit" name="notice-dismiss" value="true" id="btn-dismiss">
					<?php esc_html_e( 'Dismiss', 'home-styling-interior' ); ?>
				</button>
			</form>
		</div>
		<?php
	}

	/**
	 * Handle dismiss action.
	 */
	public function handle_dismiss_notice() {
		if ( isset( $_POST['notice-dismiss'] ) ) {
			set_transient( 'home_styling_interior_notice_dismissed', true, DAY_IN_SECONDS * 3 );
			wp_safe_redirect( esc_url_raw( $_SERVER['REQUEST_URI'] ) );
			exit;
		}
	}
}
?>