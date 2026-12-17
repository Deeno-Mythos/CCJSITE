<?php
/**
 * CCJ Site Blocks: child of Twenty Twenty-Five.
 *
 * The parent theme provides the block system (Site Editor, styles,
 * templates). This file only adds: your original stylesheet and
 * scripts (loaded after the parent, in the original order), the
 * pre-paint light/dark picker, and site logo support.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ccjb_setup() {
	add_theme_support( 'custom-logo', array( 'width' => 76, 'height' => 76, 'flex-width' => true, 'flex-height' => true ) );
}
add_action( 'after_setup_theme', 'ccjb_setup' );

function ccjb_editor_styles() {
	add_editor_style( get_stylesheet_directory_uri() . '/assets/ccj.css' );
	add_editor_style( get_stylesheet_directory_uri() . '/assets/ccj-editor.css' );
}
add_action( 'after_setup_theme', 'ccjb_editor_styles' );

function ccjb_enqueue_assets() {
	$uri = get_stylesheet_directory_uri();
	$dir = get_stylesheet_directory();

	wp_enqueue_style(
		'ccjb-style',
		$uri . '/assets/ccj.css',
		array( 'twentytwentyfive-style' ),
		file_exists( $dir . '/assets/ccj.css' ) ? filemtime( $dir . '/assets/ccj.css' ) : '1.0.0'
	);

	wp_enqueue_script(
		'ccjb-script',
		$uri . '/script.js',
		array(),
		file_exists( $dir . '/script.js' ) ? filemtime( $dir . '/script.js' ) : '1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ccjb_enqueue_assets' );

/** Pick the saved colour mode before first paint, so nothing flashes. */
function ccjb_prepaint_script() {
	?>
<script>
(function () {
	var mode = "light";
	try {
		var saved = window.localStorage.getItem("ccj-theme");
		if (saved === "dark" || saved === "light") { mode = saved; }
	} catch (e) {}
	document.documentElement.setAttribute("data-mode", mode);
	if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
		document.documentElement.classList.add("animate-on");
	}
})();
</script>
	<?php
}
add_action( 'wp_head', 'ccjb_prepaint_script', 0 );

/** Fonts and social meta, same as before. */
function ccjb_head_extras() {
	$preview = get_stylesheet_directory_uri() . '/assets/preview.jpg';
	?>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet" />
<meta name="theme-color" content="#ffffff" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="ccjsite" />
<meta property="og:image" content="<?php echo esc_url( $preview ); ?>" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:image:alt" content="ccjsite — websites, video and marketing" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:image" content="<?php echo esc_url( $preview ); ?>" />
	<?php
}
add_action( 'wp_head', 'ccjb_head_extras', 1 );

/** Schema.org markup for the studio. */
function ccjb_schema() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'ProfessionalService',
		'name'     => 'CCJ Information Technology',
		'url'      => home_url( '/' ),
		'email'    => 'hello@ccjsite.com',
		'areaServed' => 'Philippines',
		'description' => 'Websites, online stores, brand videos and SEO campaigns for small and growing businesses.',
	);
	printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( $schema ) );
}
add_action( 'wp_head', 'ccjb_schema', 2 );

/** Site-wide editable values (Appearance > Customize). */
function ccjb_customize_register( $wp_customize ) {
	$fields = array(
		array( 'ccj_hero_video', 'Hero video ID (YouTube)', 'hero', 'VIDEO_ID', 'text' ),
		array( 'ccj_email', 'Email address', 'contact', 'hello@ccjsite.com', 'text' ),
		array( 'ccj_phone', 'Phone', 'contact', '', 'text' ),
		array( 'ccj_facebook', 'Facebook URL', 'contact', 'https://www.facebook.com/profile.php?id=61573673918257', 'text' ),
		array( 'ccj_hours', 'Hours', 'contact', 'Monday to Saturday, 9:00–18:00', 'text' ),
	);
	$wp_customize->add_section( 'ccjb_site', array( 'title' => 'Site details', 'priority' => 30 ) );
	foreach ( $fields as $f ) {
		list( $id, $label, $section, $default, $type ) = $f;
		$wp_customize->add_setting( $id, array( 'default' => $default, 'type' => 'theme_mod', 'transport' => 'refresh', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'ccjb_site', 'type' => $type ) );
	}
}
add_action( 'customize_register', 'ccjb_customize_register' );

/** Expose the editable values to the front-end script. */
function ccjb_site_vars() {
	$vars = array(
		'heroVideo' => get_theme_mod( 'ccj_hero_video', 'VIDEO_ID' ),
		'email'     => get_theme_mod( 'ccj_email', 'hello@ccjsite.com' ),
		'facebook'  => get_theme_mod( 'ccj_facebook', 'https://www.facebook.com/profile.php?id=61573673918257' ),
		'hours'     => get_theme_mod( 'ccj_hours', 'Monday to Saturday, 9:00–18:00' ),
	);
	echo "<script>window.ccjb = " . wp_json_encode( $vars ) . ";</script>\n";
}
add_action( 'wp_head', 'ccjb_site_vars', 3 );

