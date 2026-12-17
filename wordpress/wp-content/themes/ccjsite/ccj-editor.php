<?php
/**
 * Editable content for the ccjsite front page.
 *
 * Fixed texts live in Appearance > Customize (theme mods).
 * Repeatable items (services, videos, team, prices, FAQ, legal) are
 * normal posts in the dashboard, so the studio can add, edit and
 * remove them without touching code.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Setting helper: footer FAQ field. Falls back to plain text. */
function ccj_setting( $id, $fallback ) {
	$value = get_theme_mod( $id );
	if ( $value === false || $value === '' ) {
		return $fallback;
	}
	return $value;
}

/** Textarea-style setting: keeps line breaks, no rich formatting. */
function ccj_nl2br( $text ) {
	return nl2br( esc_html( $text ) );
}

/**
 * Register the editable lists. Each one is a post type shown in the
 * dashboard sidebar, with a title, body text and a few extra fields.
 */
function ccj_register_post_types() {
	$types = array(
		'ccj_service' => array(
			'name'  => 'Services',
			'menu'  => 5,
			'fields' => array(
				'desc'   => 'Short description (popup text)',
				'image'  => 'Card image URL (blank = default per order)',
				'cta'    => 'Link button text (blank = none)',
			),
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
		'ccj_video' => array(
			'name'  => 'Videos',
			'menu'  => 6,
			'fields' => array(
				'url'      => 'Link URL',
				'image'    => 'Thumbnail URL (blank = default per order)',
				'duration' => 'Duration label',
				'meta'     => 'Small link text',
			),
			'supports' => array( 'title', 'page-attributes' ),
		),
		'ccj_member' => array(
			'name'  => 'Team',
			'menu'  => 7,
			'fields' => array(
				'role'    => 'Role',
				'initials' => 'Initials (blank = auto)',
			),
			'supports' => array( 'title', 'page-attributes' ),
		),
		'ccj_price' => array(
			'name'  => 'Prices',
			'menu'  => 8,
			'fields' => array(
				'kicker'  => 'Small top label',
				'php'     => 'Price in PHP',
				'usd'     => 'Price in USD',
				'period'  => 'Period text',
				'features' => 'Features (one per line)',
				'button'  => 'Button text',
				'badge'   => 'Badge text (blank = none)',
				'featured' => 'Featured card (1 = yes)',
			),
			'supports' => array( 'title', 'page-attributes' ),
		),
		'ccj_faq' => array(
			'name'  => 'FAQ',
			'menu'  => 9,
			'fields' => array(),
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
		'ccj_legal' => array(
			'name'  => 'Legal texts',
			'menu'  => 10,
			'fields' => array(),
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
	);

	foreach ( $types as $slug => $cfg ) {
		register_post_type(
			$slug,
			array(
				'labels'        => array(
					'name'          => $cfg['name'],
					'singular_name' => rtrim( $cfg['name'], 's' ),
					'add_new_item'  => 'Add new',
					'edit_item'     => 'Edit item',
					'menu_name'     => $cfg['name'],
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_menu'  => true,
				'menu_position' => $cfg['menu'],
				'menu_icon'     => 'dashicons-list-view',
				'has_archive'   => false,
				'rewrite'       => false,
				'query_var'     => false,
				'supports'      => $cfg['supports'],
			)
		);
		foreach ( $cfg['fields'] as $key => $label ) {
			register_post_meta(
				$slug,
				'_ccj_' . $key,
				array(
					'type'              => 'string',
					'show_in_rest'      => false,
					'single'            => true,
					'sanitize_callback' => 'sanitize_text_field',
				)
			);
		}
	}
}
add_action( 'init', 'ccj_register_post_types' );

/** Extra field box for each list type. */
function ccj_meta_box_html( $post ) {
	$map = array(
		'ccj_service' => array( 'desc' => 3, 'image' => 1, 'cta' => 1 ),
		'ccj_video'   => array( 'url' => 1, 'image' => 1, 'duration' => 1, 'meta' => 1 ),
		'ccj_member'  => array( 'role' => 1, 'initials' => 1 ),
		'ccj_price'   => array( 'kicker' => 1, 'php' => 1, 'usd' => 1, 'period' => 1, 'features' => 4, 'button' => 1, 'badge' => 1, 'featured' => 1 ),
	);
	$labels = array(
		'desc' => 'Description', 'image' => 'Image URL', 'cta' => 'Link button text',
		'url' => 'Link URL', 'duration' => 'Duration label', 'meta' => 'Meta text',
		'role' => 'Role', 'initials' => 'Initials', 'kicker' => 'Top label',
		'php' => 'Price PHP', 'usd' => 'Price USD', 'period' => 'Period text',
		'features' => 'Features (one per line)', 'button' => 'Button text',
		'badge' => 'Badge text', 'featured' => 'Featured (1 = yes)',
	);
	$fields = isset( $map[ $post->post_type ] ) ? $map[ $post->post_type ] : array();
	if ( ! $fields ) {
		return;
	}
	wp_nonce_field( 'ccj_fields', 'ccj_fields_nonce' );
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $rows ) {
		$value = get_post_meta( $post->ID, '_ccj_' . $key, true );
		echo '<tr><th scope="row"><label for="ccj_' . esc_attr( $key ) . '">' . esc_html( isset( $labels[ $key ] ) ? $labels[ $key ] : $key ) . '</label></th><td>';
		if ( $rows > 1 ) {
			echo '<textarea id="ccj_' . esc_attr( $key ) . '" name="ccj_' . esc_attr( $key ) . '" rows="' . (int) $rows . '" class="large-text">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input type="text" id="ccj_' . esc_attr( $key ) . '" name="ccj_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="regular-text" />';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

function ccj_add_meta_boxes() {
	foreach ( array( 'ccj_service', 'ccj_video', 'ccj_member', 'ccj_price' ) as $type ) {
		add_meta_box( 'ccj_fields', 'Details', 'ccj_meta_box_html', $type, 'normal', 'high' );
	}
}
add_action( 'add_meta_boxes', 'ccj_add_meta_boxes' );

function ccj_save_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['ccj_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ccj_fields_nonce'] ) ), 'ccj_fields' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$keys = array( 'desc', 'image', 'cta', 'url', 'duration', 'meta', 'role', 'initials', 'kicker', 'php', 'usd', 'period', 'features', 'button', 'badge', 'featured' );
	foreach ( $keys as $key ) {
		$name = 'ccj_' . $key;
		if ( isset( $_POST[ $name ] ) ) {
			$raw = wp_unslash( $_POST[ $name ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			if ( $key === 'features' || $key === 'desc' ) {
				$value = sanitize_textarea_field( $raw );
				$value = str_replace( array( "\r\n", "\r" ), "\n", $value );
				update_post_meta( $post_id, '_ccj_' . $key, $value );
			} else {
				update_post_meta( $post_id, '_ccj_' . $key, sanitize_text_field( $raw ) );
			}
		}
	}
}
add_action( 'save_post', 'ccj_save_meta' );

/** Published items of one list, in dashboard order (menu_order, then title). */
function ccj_items( $type ) {
	return get_posts(
		array(
			'post_type'      => $type,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

function ccj_meta( $post_id, $key, $fallback = '' ) {
	$value = get_post_meta( $post_id, '_ccj_' . $key, true );
	if ( $value === '' || $value === false ) {
		return $fallback;
	}
	return $value;
}

/** Theme image by file name, for cards that have no custom image yet. */
function ccj_theme_image( $file ) {
	return get_template_directory_uri() . '/assets/' . $file;
}

/** Fallback content (current text), shown until someone edits the lists. */
function ccj_defaults() {
	$fb = 'https://www.facebook.com/profile.php?id=61573673918257';
	return array(
		'video_url'      => $fb,
		'services' => array(
			array( 'Website Development', 'Fast, mobile-friendly business websites built to your brand, with clean code you can hand to any developer later.', '' ),
			array( 'E-Commerce Solutions', 'Online stores with secure payments, simple order tracking and a checkout that works on a phone.', '' ),
			array( 'SEO & Marketing', 'Search setup and campaigns that bring in real enquiries, with a monthly report you can actually read.', '' ),
			array( 'Video Editing & Motion', 'Commercial edits, reels and motion graphics cut for social media, delivered in the formats each platform wants.', '' ),
			array( 'Brand Trailers', 'Short cinematic trailers for product launches and openings, scripted, shot and graded as one piece.', '' ),
			array( 'Canva Design', 'Social graphics and editable brand templates your team can reuse without waiting on a designer.', '' ),
			array( 'Hosting & Maintenance', 'Cloud hosting, SSL, backups and security updates, monitored so problems are fixed before you notice them.', '' ),
			array( 'Strategy Consultation', 'A clear plan for your website, media and marketing spend, with priorities in order and a budget attached.', '' ),
		),
		'videos' => array(
			array( 'Product launch reel', '4:32' ),
			array( 'Social ad edit', '6:45' ),
			array( 'Store opening trailer', '4:36' ),
			array( 'Spring promo pack', '6:20' ),
		),
		'members' => array(
			array( 'C. J. Cruz', 'Founder & Web Architect' ),
			array( 'Mika Santos', 'Lead Developer, Web & Hosting' ),
			array( 'Rafael Mendoza', 'Creative & Motion Director' ),
			array( 'Elena Reyes', 'SEO & Growth Strategist' ),
			array( 'Liam Tan', 'Storefront & Cloud Engineer' ),
			array( 'Noah Bautista', 'Video Editor' ),
			array( 'Chloe Villanueva', 'Graphic Designer, Client Care' ),
		),
		'prices' => array(
			array( 'Starter', 'One-time build', '₱14,900', '$290', '5–7 days', "Responsive business website\n10 editable Canva templates\nBasic SEO and SSL setup", 'Choose Starter', '', '' ),
			array( 'Business Pro', 'Complete launch', '₱34,900', '$650', '2–3 weeks', "Custom website or online store\nBrand trailer or motion edit\nSEO and marketing setup\nManaged hosting and support", 'Choose Business Pro', 'Best value', '1' ),
			array( 'Growth & Care', 'Monthly care', '₱18,500', '$350', 'Per month, cancel anytime', "Hosting, backups and updates\nMonthly video edits and Canva assets\nSEO report and strategy call", 'Choose Care Plan', '', '' ),
		),
		'faqs' => array(
			array( 'Can I bundle a website with video and design?', 'Yes, and most clients do. Business Pro exists for exactly that: the site, the trailer and the social graphics launch together, with one person accountable for the whole thing.' ),
			array( 'Do you handle domain, SSL and hosting?', 'Yes. We set up the domain, SSL and backups, and monitor the site after launch. You keep ownership of the domain and the account, so nothing is locked to us.' ),
			array( 'How do I book a consultation?', 'Send the form below or message us on Facebook. We reply within one business day with a time, and the first call is free.' ),
			array( 'How long does a project take?', 'A Starter site is usually live in five to seven days. Business Pro runs two to three weeks, depending on how quickly we get your photos, copy and brand files.' ),
			array( 'What do you need from me to start?', 'Your logo, any photos you already have, and a rough idea of the pages you want. If something is missing we write the copy and source the images, quoted up front.' ),
		),
		'legals' => array(
			array( 'Privacy Policy', 'We collect only your name, email, phone number and the files you send. We use them to answer you and build your website. We do not sell your data. Ask us to correct or delete your details at any time.' ),
			array( 'Terms of Service', 'A quote is valid for 30 days. A 50% deposit starts the work. The balance is due before launch. You own your domain and your website after full payment.' ),
			array( 'Refunds and Cancellation', 'Cancel before work starts and get your deposit back in full. After that we keep the cost of the hours already spent. Care plans stop at the end of the paid month.' ),
			array( 'Company Details', 'CCJ Information Technology, web, video and marketing studio. Based in the Philippines. Email hello@ccjsite.com for invoices or legal requests.' ),
		),
	);
}


/** Split a settings text into non-empty lines. */
function ccj_lines( $text ) {
	$text = str_replace( array( "\r\n", "\r" ), "\n", (string) $text );
	$out = array();
	foreach ( explode( "\n", $text ) as $line ) {
		$line = trim( $line );
		if ( $line !== '' ) {
			$out[] = $line;
		}
	}
	return $out;
}

/** How-we-work steps: number|title|text per line (plain fallbacks). */
function ccj_steps() {
	$raw = ccj_setting(
		'ccj_how_steps',
		"01|Talk|We review your goals, market and budget, then say what we would spend it on.\n02|Design|We plan the layout, graphics and video scripts, and show you the direction first.\n03|Build|We code the site, add payments and test it on real phones before it goes anywhere.\n04|Launch|We publish, monitor and support the site, with backups and updates handled for you."
	);
	$out = array();
	foreach ( ccj_lines( $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 3 ) );
		while ( count( $parts ) < 3 ) {
			$parts[] = '';
		}
		$out[] = $parts;
	}
	return $out;
}

/**
 * Statement text with the red words marked by *asterisks*.
 * Example: "nothing gets *lost between vendors.*"
 * With no marks, the last three words are red (the old look).
 */
function ccj_statement_html() {
	$text = ccj_setting( 'ccj_statement', 'Engineering and creative work under one roof, so nothing gets lost between vendors.' );
	if ( strpos( $text, '*' ) === false ) {
		$words = explode( ' ', trim( $text ) );
		$count = count( $words );
		$take = min( 3, $count );
		$head = implode( ' ', array_slice( $words, 0, $count - $take ) );
		$tail = implode( ' ', array_slice( $words, $count - $take ) );
		return esc_html( $head ) . ' <span class="accent-word">' . esc_html( $tail ) . '</span>';
	}
	$text = preg_replace_callback(
		'/\*([^*]+)\*/',
		function ( $m ) {
			return '<span class="accent-word">' . esc_html( $m[1] ) . '</span>';
		},
		$text
	);
	return str_replace( '*', '', $text );
}

/** Contact heading with the red tail words marked by *asterisks*. */
function ccj_contact_title_html() {
	$text = ccj_setting( 'ccj_contact_title', 'Tell us the project, we will send a plan' );
	if ( strpos( $text, '*' ) === false ) {
		$words = explode( ' ', trim( $text ) );
		$count = count( $words );
		$take = min( 5, $count );
		$head = implode( ' ', array_slice( $words, 0, $count - $take ) );
		$tail = implode( ' ', array_slice( $words, $count - $take ) );
		return esc_html( $head ) . ' <span class="accent-word">' . esc_html( $tail ) . '</span>';
	}
	$text = preg_replace_callback(
		'/\*([^*]+)\*/',
		function ( $m ) {
			return '<span class="accent-word">' . esc_html( $m[1] ) . '</span>';
		},
		$text
	);
	return str_replace( '*', '', $text );
}

/**
 * Add the current lists as real posts, once. Runs on theme activation
 * and also on the next admin or front-end load (so no plugin needed).
 * Existing items are never touched again.
 */
function ccj_seed_content() {
	if ( get_option( 'ccj_seeded_v1' ) ) {
		return;
	}
	$d = ccj_defaults();

	$create = function ( $type, $title, $body, $metas, $order ) {
		$id = wp_insert_post(
			array(
				'post_type'    => $type,
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $body,
				'menu_order'   => $order,
			)
		);
		if ( is_wp_error( $id ) ) {
			return;
		}
		foreach ( $metas as $k => $v ) {
			if ( $v !== '' ) {
				update_post_meta( $id, '_ccj_' . $k, $v );
			}
		}
	};

	$i = 1;
	foreach ( $d['services'] as $s ) {
			$create( 'ccj_service', html_entity_decode( $s[0], ENT_QUOTES, 'UTF-8' ), $s[1], array( 'desc' => $s[1], 'cta' => $s[2] ), $i );
		$i++;
	}
	$i = 1;
	foreach ( $d['videos'] as $v ) {
		$create( 'ccj_video', $v[0], '', array( 'url' => $d['video_url'], 'duration' => $v[1], 'meta' => 'Watch on Facebook' ), $i );
		$i++;
	}
	$i = 1;
	foreach ( $d['members'] as $m ) {
		$create( 'ccj_member', $m[0], '', array( 'role' => $m[1] ), $i );
		$i++;
	}
	$i = 1;
	foreach ( $d['prices'] as $p ) {
		$create(
			'ccj_price',
			$p[0],
			'',
			array(
				'kicker'   => $p[1],
				'php'      => $p[2],
				'usd'      => $p[3],
				'period'   => $p[4],
				'features' => $p[5],
				'button'   => $p[6],
				'badge'    => $p[7],
				'featured' => $p[8],
			), $i
		);
		$i++;
	}
	$i = 1;
	foreach ( $d['faqs'] as $f ) {
		$create( 'ccj_faq', $f[0], $f[1], array(), $i );
		$i++;
	}
	$i = 1;
	foreach ( $d['legals'] as $l ) {
		$create( 'ccj_legal', $l[0], $l[1], array(), $i );
		$i++;
	}

	update_option( 'ccj_seeded_v1', 1 );
}
add_action( 'after_setup_theme', 'ccj_seed_content' );
