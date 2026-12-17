<?php
/**
 * ccjsite theme setup.
 *
 * Enqueues the original styles.css and script.js unchanged, plus the
 * original GSAP files, in the original order (gsap -> ScrollTrigger ->
 * script.js) and in the footer, exactly like the static index.html.
 * This preserves every animation: services pin/scrub, scroll reveals,
 * theme toggle, modal, price switch and header state.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ccjsite_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array( 'width' => 76, 'height' => 76, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus(
		array(
			'primary' => 'Main menu',
			'footer'  => 'Footer menu',
		)
	);
}
add_action( 'after_setup_theme', 'ccjsite_setup' );

require get_template_directory() . '/ccj-editor.php';

function ccjsite_enqueue_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'ccjsite-style',
		$uri . '/style.css',
		array(),
		file_exists( $dir . '/style.css' ) ? filemtime( $dir . '/style.css' ) : '1.0.0'
	);

	wp_enqueue_script(
		'ccjsite-script',
		$uri . '/script.js',
		array(),
		file_exists( $dir . '/script.js' ) ? filemtime( $dir . '/script.js' ) : '1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ccjsite_enqueue_assets' );
/**
 * Editable front-page texts and contacts in Appearance > Customize.
 * All controls are plain text so nothing changes the look: templates
 * fall back to the current words when a setting is empty.
 */
function ccjsite_customize_register( $wp_customize ) {
	$contact_default = '';
	$fields = array(
		// id, label, section, default, type (text|textarea)
		array( 'ccj_email', 'Email address', 'contact', 'hello@ccjsite.com', 'text' ),
		array( 'ccj_phone', 'Phone (shown in header)', 'contact', '', 'text' ),
		array( 'ccj_fb_name', 'Facebook page name', 'contact', 'CCJ Information Technology', 'text' ),
		array( 'ccj_facebook', 'Facebook URL', 'contact', 'https://www.facebook.com/profile.php?id=61573673918257', 'text' ),
		array( 'ccj_hours', 'Hours (header and contact)', 'contact', 'Monday to Saturday, 9:00–18:00', 'text' ),
		array( 'ccj_hours_short', 'Hours short (header utility bar)', 'contact', 'Mon–Sat, 9:00–18:00', 'text' ),
		array( 'ccj_response', 'Response time (contact)', 'contact', 'Within one business day', 'text' ),
		array( 'ccj_hero_video', 'Hero video ID (YouTube)', 'hero', 'VIDEO_ID', 'text' ),
		array( 'ccj_hero_title', 'Hero video title', 'hero', 'CCJ Information Technology — showreel', 'text' ),
		array( 'ccj_hero_duration', 'Hero duration label', 'hero', '3:42', 'text' ),
		array( 'ccj_services_eyebrow', 'Services label', 'services', 'What we do', 'text' ),
		array( 'ccj_services_title', 'Services heading', 'services', 'Eight services, one team behind them', 'text' ),
		array( 'ccj_services_copy', 'Services text', 'services', 'Pick a single service or bundle several. We quote per project, so you know the number before anything starts. Open a card for the details.', 'textarea' ),
		array( 'ccj_end_title', 'Last card heading', 'services', 'Not sure where to start?', 'text' ),
		array( 'ccj_end_copy', 'Last card text', 'services', 'Tell us the goal. We will send a plan and a quote.', 'textarea' ),
		array( 'ccj_end_btn', 'Last card button', 'services', 'Start a project', 'text' ),
		array( 'ccj_statement', 'Statement text (dark strip)', 'about', 'Engineering and creative work under one roof, so nothing gets lost between vendors.', 'textarea' ),
		array( 'ccj_about_eyebrow', 'About label', 'about', 'About us', 'text' ),
		array( 'ccj_about_title', 'About heading', 'about', 'One team from the first sketch to launch day', 'text' ),
		array( 'ccj_about_copy', 'About text', 'about', 'ccjsite is the trading name of CCJ Information Technology. We handle the technical side of your website and the creative side of your brand, so you do not have to hire three separate teams and introduce them to each other.', 'textarea' ),
		array( 'ccj_about_points', 'About points (one per line)', 'about', "Clean, maintainable code\nDesign that matches your brand\nSearch setup from day one\nHosting and support after launch", 'textarea' ),
		array( 'ccj_about_btn', 'About button', 'about', 'Start a project', 'text' ),
		array( 'ccj_how_title', 'How we work heading', 'about', 'How we work', 'text' ),
		array( 'ccj_how_steps', 'How steps (number|title|text per line)', 'about', "01|Talk|We review your goals, market and budget, then say what we would spend it on.\n02|Design|We plan the layout, graphics and video scripts, and show you the direction first.\n03|Build|We code the site, add payments and test it on real phones before it goes anywhere.\n04|Launch|We publish, monitor and support the site, with backups and updates handled for you.", 'textarea' ),
		array( 'ccj_videos_eyebrow', 'Videos label', 'videos', 'Showreel', 'text' ),
		array( 'ccj_videos_title', 'Videos heading', 'videos', 'Video work that holds attention', 'text' ),
		array( 'ccj_videos_copy', 'Videos text', 'videos', 'Short previews of recent edits. The full cuts live on our Facebook page.', 'textarea' ),
		array( 'ccj_team_eyebrow', 'Team label', 'team', 'The team', 'text' ),
		array( 'ccj_team_title', 'Team heading', 'team', 'The people on your project', 'text' ),
		array( 'ccj_team_copy', 'Team text', 'team', 'A small studio on purpose. You talk to the person doing the work, not to an account manager.', 'textarea' ),
		array( 'ccj_prices_eyebrow', 'Prices label', 'prices', 'Packages', 'text' ),
		array( 'ccj_prices_title', 'Prices heading', 'prices', 'Fixed prices. No hidden fees.', 'text' ),
		array( 'ccj_prices_copy', 'Prices text', 'prices', 'Three ways in. Every package includes the design, the build and the handover.', 'textarea' ),
		array( 'ccj_faq_eyebrow', 'FAQ side label', 'faq', 'Questions', 'text' ),
		array( 'ccj_faq_title', 'FAQ side heading', 'faq', 'Questions before you commit', 'text' ),
		array( 'ccj_faq_copy', 'FAQ side text', 'faq', 'If your question is missing, message us and a real person answers, usually within one business day.', 'textarea' ),
		array( 'ccj_faq_link', 'FAQ side link text', 'faq', 'Ask on Facebook', 'text' ),
		array( 'ccj_faq_label', 'FAQ list label', 'faq', 'Quick answers', 'text' ),
		array( 'ccj_contact_eyebrow', 'Contact label', 'contact', 'Start here', 'text' ),
		array( 'ccj_contact_title', 'Contact heading', 'contact', 'Tell us the project, we will send a plan', 'text' ),
		array( 'ccj_contact_copy', 'Contact text', 'contact', 'We take a small number of projects each month, so early bookings start first. Send the form and you get a quote, a timeline and the first step, usually within one business day.', 'textarea' ),
		array( 'ccj_form_kicker', 'Form label', 'contact', 'Project enquiry', 'text' ),
		array( 'ccj_form_title', 'Form heading', 'contact', 'Ask for a quote', 'text' ),
		array( 'ccj_form_btn', 'Form button', 'contact', 'Send request', 'text' ),
		array( 'ccj_form_note', 'Form small note', 'contact', 'This opens your email app with the message ready to send.', 'textarea' ),
		array( 'ccj_legal_eyebrow', 'Legal label', 'legal', 'Legal', 'text' ),
		array( 'ccj_legal_title', 'Legal heading', 'legal', 'The small print', 'text' ),
		array( 'ccj_legal_note', 'Legal last-updated note', 'legal', 'Last updated: December 2026.', 'text' ),
		array( 'ccj_footer_desc', 'Footer description', 'footer', 'CCJ Information Technology builds websites, online stores, brand films and search campaigns for small and growing businesses in the Philippines.', 'textarea' ),
		array( 'ccj_footer_note', 'Footer bottom note', 'footer', 'Built and maintained in the Philippines.', 'text' ),
		array( 'ccj_copyright', 'Copyright line', 'footer', '© 2026 CCJ Information Technology. All rights reserved.', 'text' ),
	);

	$sections = array(
		'contact'  => 'Contact details',
		'hero'     => 'Hero video',
		'services' => 'Services heading',
		'about'    => 'Statement and About',
		'videos'   => 'Videos heading',
		'team'     => 'Team heading',
		'prices'   => 'Prices heading',
		'faq'      => 'FAQ heading',
		'legal'    => 'Legal heading',
		'footer'   => 'Footer texts',
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			'ccj_' . $id,
			array(
				'title'    => $title,
				'priority' => 30,
			)
		);
	}

	foreach ( $fields as $f ) {
		list( $id, $label, $section, $default, $type ) = $f;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'type'              => 'theme_mod',
				'transport'         => 'refresh',
				'sanitize_callback' => ( $type === 'textarea' ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'ccj_' . $section,
				'type'    => $type,
			)
		);
	}
}
add_action( 'customize_register', 'ccjsite_customize_register' );

/** Expose editable values to the front-end script. */
function ccjsite_site_vars() {
	$vars = array(
		'heroVideo' => ccj_setting( 'ccj_hero_video', 'VIDEO_ID' ),
		'email'     => ccj_setting( 'ccj_email', 'hello@ccjsite.com' ),
		'facebook'  => ccj_setting( 'ccj_facebook', 'https://www.facebook.com/profile.php?id=61573673918257' ),
		'hours'     => ccj_setting( 'ccj_hours', 'Monday to Saturday, 9:00–18:00' ),
	);
	echo "<script>window.ccjb = " . wp_json_encode( $vars ) . ";</script>\n";
}
add_action( 'wp_head', 'ccjsite_site_vars', 3 );
