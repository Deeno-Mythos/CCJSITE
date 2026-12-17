<?php
/**
 * Front page: hero, services, about, videos, team, pricing, FAQ,
 * contact and legal sections. Markup and classes are unchanged
 * from the static site, so styles.css and script.js (GSAP
 * ScrollTrigger pin, reveals, modal, theme toggle) work as-is.
 */
get_header();
?>


  <main id="main">

    <!-- Hero: the showreel, framed like a YouTube player embedded on a page -->
    <section class="hero" id="top">
      <div class="hero-wrap">
        <!-- Set data-video-id to the YouTube video id. Until then the frame shows a placeholder. -->
        <figure class="yt-player" id="heroPlayer" data-video-id="<?php echo esc_attr( ccj_setting( 'ccj_hero_video', 'VIDEO_ID' ) ); ?>">
          <div class="yt-screen" id="heroScreen">
            <img
              class="yt-thumb"
              src="https://i.ytimg.com/vi/<?php echo esc_attr( ccj_setting( 'ccj_hero_video', 'VIDEO_ID' ) ); ?>/maxresdefault.jpg"
              alt=""
              onerror="this.classList.add('yt-thumb-hide');"
            />

            <div class="yt-topbar">
              <span class="yt-brand" aria-hidden="true">
                <span class="yt-brand-icon"></span>
                YouTube
              </span>
              <span class="yt-topbar-title"><?php echo esc_html( ccj_setting( 'ccj_hero_title', 'CCJ Information Technology — showreel' ) ); ?></span>
              <span class="yt-topbar-actions" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                  <path d="M14 9V6.5a1 1 0 0 1 1.7-.7l5.6 5.5a1 1 0 0 1 0 1.4l-5.6 5.5A1 1 0 0 1 14 17.5V15h-1.5A6.5 6.5 0 0 0 6 21.5a1 1 0 0 1-1.9-.4A9.4 9.4 0 0 1 12.6 9H14Z" />
                </svg>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                  <circle cx="12" cy="5" r="1.8" />
                  <circle cx="12" cy="12" r="1.8" />
                  <circle cx="12" cy="19" r="1.8" />
                </svg>
              </span>
            </div>

            <span class="yt-duration" aria-hidden="true"><?php echo esc_html( ccj_setting( 'ccj_hero_duration', '3:42' ) ); ?></span>

            <button type="button" class="yt-play" id="heroPlay" aria-label="Play the CCJ Information Technology showreel">
              <span class="yt-play-tri" aria-hidden="true"></span>
            </button>

            <div class="yt-controls" aria-hidden="true">
              <span class="yt-progress"><span class="yt-progress-fill"></span></span>
              <span class="yt-controls-row">
                <span class="yt-ctrl-play"></span>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                  <path d="M3 9v6h4l5 4.5v-15L7 9H3Zm13.2 3a4.6 4.6 0 0 0-2.4-4.1v8.2A4.6 4.6 0 0 0 16.2 12Z" />
                </svg>
                <span class="yt-timecode">0:00 / <?php echo esc_html( ccj_setting( 'ccj_hero_duration', '3:42' ) ); ?></span>
                <span class="yt-spacer"></span>
                <span class="yt-ctrl-cc">CC</span>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                  <path d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.06-.94l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.61-.22l-2.39.96a7.06 7.06 0 0 0-1.62-.94l-.36-2.54a.5.5 0 0 0-.5-.42h-3.8a.5.5 0 0 0-.5.42l-.36 2.54c-.58.24-1.12.55-1.62.94l-2.39-.96a.5.5 0 0 0-.61.22L2.7 8.84a.5.5 0 0 0 .12.64l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94L2.82 14.5a.5.5 0 0 0-.12.64l1.92 3.32c.13.23.39.32.61.22l2.39-.96c.5.39 1.04.7 1.62.94l.36 2.54c.04.24.25.42.5.42h3.8c.25 0 .46-.18.5-.42l.36-2.54c.58-.24 1.12-.55 1.62-.94l2.39.96c.22.1.48.01.61-.22l1.92-3.32a.5.5 0 0 0-.12-.64l-2.03-1.58ZM12 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Z" />
                </svg>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                  <path d="M7 14H5v5h5v-2H7v-3Zm-2-4h2V7h3V5H5v5Zm12 7h-3v2h5v-5h-2v3Zm-3-12v2h3v3h2V5h-5Z" />
                </svg>
              </span>
            </div>
          </div>
        </figure>
      </div>
    </section>

    <!-- Services: featured-projects style horizontal scroll. On desktop the
         section pins and the cards move sideways as you scroll down.
         On mobile it is a normal swipe row. Cards still open the modal. -->
    <section class="section services-h" id="services">
      <div class="services-pin" id="servicesPin">
        <div class="container services-head reveal">
          <div class="services-head-main">
            <p class="eyebrow eyebrow--red"><?php echo esc_html( ccj_setting( 'ccj_services_eyebrow', 'What we do' ) ); ?></p>
            <h2><?php echo esc_html( ccj_setting( 'ccj_services_title', 'Eight services, one team behind them' ) ); ?></h2>
            <p class="intro-copy"><?php echo esc_html( ccj_setting( 'ccj_services_copy', 'Pick a single service or bundle several. We quote per project, so you know the number before anything starts. Open a card for the details.' ) ); ?></p>
          </div>
          <p class="services-hint" aria-hidden="true">Scroll <span class="services-hint-arrow">&rarr;</span></p>
        </div>

        <div class="services-viewport" id="servicesViewport" tabindex="0" aria-label="Services, scroll sideways">
        <div class="services-track" id="servicesTrack">
        <?php $ccj_services = ccj_items( 'ccj_service' ); ?>
<?php if ( $ccj_services ) { $ccj_num = 0; ?>
  <?php foreach ( $ccj_services as $ccj_service ) { $ccj_num++; ?>
    <?php
    $ccj_title = get_the_title( $ccj_service );
    $ccj_desc = ccj_meta( $ccj_service->ID, 'desc', get_the_content( null, false, $ccj_service ) );
    $ccj_img = ccj_meta( $ccj_service->ID, 'image' );
    if ( ! $ccj_img ) {
      $ccj_files = array( 'service-web.jpg', 'service-ecommerce.jpg', 'service-seo.jpg', 'service-video.jpg', 'service-trailer.jpg', 'service-canva.jpg', 'service-hosting.jpg', 'service-strategy.jpg' );
      $ccj_img = isset( $ccj_files[ $ccj_num - 1 ] ) ? ccj_theme_image( $ccj_files[ $ccj_num - 1 ] ) : ccj_theme_image( 'service-web.jpg' );
    }
    ?>
    <button type="button" class="service-card" data-service="<?php echo esc_attr( $ccj_title ); ?>" data-desc="<?php echo esc_attr( $ccj_desc ); ?>">
      <span class="service-media" style="background-image:url('<?php echo esc_url( $ccj_img ); ?>')"></span>
      <span class="service-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $ccj_num ) ); ?></span>
      <span class="service-body">
        <span class="service-name"><?php echo esc_html( $ccj_title ); ?></span>
        <span class="service-cta">Details <span aria-hidden="true">&rarr;</span></span>
      </span>
    </button>
  <?php } ?>
<?php } ?>

          <a class="service-card service-card--end" href="#contact">
            <span class="service-card--end-body">
              <span class="service-card--end-title"><?php echo esc_html( ccj_setting( 'ccj_end_title', 'Not sure where to start?' ) ); ?></span>
              <span class="service-card--end-copy"><?php echo esc_html( ccj_setting( 'ccj_end_copy', 'Tell us the goal. We will send a plan and a quote.' ) ); ?></span>
              <span class="btn btn-primary service-card--end-btn"><?php echo esc_html( ccj_setting( 'ccj_end_btn', 'Start a project' ) ); ?> <span aria-hidden="true">&rarr;</span></span>
            </span>
          </a>
        </div>
        </div>

        <div class="container services-progress" aria-hidden="true">
          <span class="services-progress-bar" id="servicesProgressBar"></span>
        </div>
      </div>
    </section>

    <!-- Statement -->
    <section class="statement">
      <div class="statement-bg" aria-hidden="true"></div>
      <div class="container statement-inner reveal">
        <h2><?php echo wp_kses_post( ccj_statement_html() ); ?></h2>
      </div>
    </section>

    <!-- About -->
    <section class="section section-alt" id="about">
      <div class="container">
        <div class="split">
          <div class="split-media reveal">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/hero.jpg" alt="The CCJ Information Technology studio at work" loading="lazy" />
          </div>
          <div class="split-copy reveal">
            <p class="eyebrow"><?php echo esc_html( ccj_setting( 'ccj_about_eyebrow', 'About us' ) ); ?></p>
            <h2><?php echo esc_html( ccj_setting( 'ccj_about_title', 'One team from the first sketch to launch day' ) ); ?></h2>
            <p class="intro-copy"><?php echo esc_html( ccj_setting( 'ccj_about_copy', 'ccjsite is the trading name of CCJ Information Technology. We handle the technical side of your website and the creative side of your brand, so you do not have to hire three separate teams and introduce them to each other.' ) ); ?></p>
            <ul class="tick-list">
              <?php foreach ( ccj_lines( ccj_setting( 'ccj_about_points', "Clean, maintainable code\nDesign that matches your brand\nSearch setup from day one\nHosting and support after launch" ) ) as $ccj_point ) { ?>
                <li><?php echo esc_html( $ccj_point ); ?></li>
              <?php } ?>
            </ul>
            <div class="btn-row">
              <a href="#contact" class="btn btn-primary"><?php echo esc_html( ccj_setting( 'ccj_about_btn', 'Start a project' ) ); ?> <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
            </div>
          </div>
        </div>

        <div class="how">
          <h3 class="how-title"><?php echo esc_html( ccj_setting( 'ccj_how_title', 'How we work' ) ); ?></h3>
          <ol class="how-steps">
            <?php foreach ( ccj_steps() as $ccj_step ) { ?>
  <li class="reveal">
    <span class="step-num"><?php echo esc_html( $ccj_step[0] ); ?></span>
    <h4><?php echo esc_html( $ccj_step[1] ); ?></h4>
    <p><?php echo esc_html( $ccj_step[2] ); ?></p>
  </li>
  <?php } ?>
          </ol>
        </div>
      </div>
    </section>

    <!-- Videos -->
    <section class="section" id="reels">
      <div class="container">
        <div class="section-intro section-intro--center reveal">
          <p class="eyebrow"><?php echo esc_html( ccj_setting( 'ccj_videos_eyebrow', 'Showreel' ) ); ?></p>
          <h2><?php echo esc_html( ccj_setting( 'ccj_videos_title', 'Video work that holds attention' ) ); ?></h2>
          <p class="intro-copy"><?php echo esc_html( ccj_setting( 'ccj_videos_copy', 'Short previews of recent edits. The full cuts live on our Facebook page.' ) ); ?></p>
        </div>

        <div class="video-grid">
        <?php $ccj_videos = ccj_items( 'ccj_video' ); ?>
<?php if ( $ccj_videos ) { $ccj_vnum = 0; ?>
  <?php foreach ( $ccj_videos as $ccj_video ) { $ccj_vnum++; ?>
    <?php
    $ccj_vtitle = get_the_title( $ccj_video );
    $ccj_vurl = ccj_meta( $ccj_video->ID, 'url', ccj_setting( 'ccj_facebook', 'https://www.facebook.com/profile.php?id=61573673918257' ) );
    $ccj_vimg = ccj_meta( $ccj_video->ID, 'image' );
    if ( ! $ccj_vimg ) {
      $ccj_vfiles = array( 'service-video.jpg', 'service-trailer.jpg', 'preview.jpg', 'service-canva.jpg' );
      $ccj_vimg = isset( $ccj_vfiles[ $ccj_vnum - 1 ] ) ? ccj_theme_image( $ccj_vfiles[ $ccj_vnum - 1 ] ) : ccj_theme_image( 'service-video.jpg' );
    }
    $ccj_vdur = ccj_meta( $ccj_video->ID, 'duration' );
    $ccj_vmeta = ccj_meta( $ccj_video->ID, 'meta', 'Watch on Facebook' );
    ?>
    <a class="video-card reveal" href="<?php echo esc_url( $ccj_vurl ); ?>" target="_blank" rel="noopener noreferrer">
      <span class="video-thumb" style="background-image:url('<?php echo esc_url( $ccj_vimg ); ?>')">
        <span class="video-play" aria-hidden="true"></span>
        <?php if ( $ccj_vdur ) { ?><span class="video-duration"><?php echo esc_html( $ccj_vdur ); ?></span><?php } ?>
      </span>
      <span class="video-body">
        <span class="video-title"><?php echo esc_html( $ccj_vtitle ); ?></span>
        <span class="video-meta"><?php echo esc_html( $ccj_vmeta ); ?> <span aria-hidden="true">&rarr;</span></span>
      </span>
    </a>
  <?php } ?>
<?php } ?>
        </div>
        </div>
      </div>
    </section>

    <!-- Team -->
    <section class="section section-alt" id="team">
      <div class="container">
        <div class="section-intro section-intro--center reveal">
          <p class="eyebrow"><?php echo esc_html( ccj_setting( 'ccj_team_eyebrow', 'The team' ) ); ?></p>
          <h2><?php echo esc_html( ccj_setting( 'ccj_team_title', 'The people on your project' ) ); ?></h2>
          <p class="intro-copy"><?php echo esc_html( ccj_setting( 'ccj_team_copy', 'A small studio on purpose. You talk to the person doing the work, not to an account manager.' ) ); ?></p>
        </div>

        <div class="team-grid">
        <?php $ccj_members = ccj_items( 'ccj_member' ); ?>
<?php if ( $ccj_members ) { ?>
  <?php foreach ( $ccj_members as $ccj_member ) { ?>
    <?php
    $ccj_mname = get_the_title( $ccj_member );
    $ccj_mrole = ccj_meta( $ccj_member->ID, 'role' );
    $ccj_minitials = ccj_meta( $ccj_member->ID, 'initials' );
    if ( ! $ccj_minitials ) {
      $ccj_minitials = '';
      foreach ( preg_split( '/\s+/', trim( preg_replace( '/[^A-Za-z ]/', ' ', $ccj_mname ) ) ) as $ccj_word ) {
        if ( $ccj_word !== '' ) { $ccj_minitials .= strtoupper( $ccj_word[0] ); }
      }
      $ccj_minitials = substr( $ccj_minitials, 0, 2 );
    }
    ?>
    <article class="person reveal">
      <span class="avatar" aria-hidden="true"><?php echo esc_html( $ccj_minitials ); ?></span>
      <div class="person-body">
        <h3><?php echo esc_html( $ccj_mname ); ?></h3>
        <p><?php echo esc_html( $ccj_mrole ); ?></p>
      </div>
    </article>
  <?php } ?>
<?php } ?>
        </div>
        </div>
      </div>
    </section>

    <!-- Pricing -->
    <section class="section" id="pricing">
      <div class="container">
        <div class="section-intro section-intro--row reveal">
          <div>
            <p class="eyebrow"><?php echo esc_html( ccj_setting( 'ccj_prices_eyebrow', 'Packages' ) ); ?></p>
            <h2><?php echo esc_html( ccj_setting( 'ccj_prices_title', 'Fixed prices. No hidden fees.' ) ); ?></h2>
            <p class="intro-copy"><?php echo esc_html( ccj_setting( 'ccj_prices_copy', 'Three ways in. Every package includes the design, the build and the handover.' ) ); ?></p>
          </div>
        </div>

        <div class="price-grid">
        <?php $ccj_prices = ccj_items( 'ccj_price' ); ?>
<?php if ( $ccj_prices ) { ?>
  <?php foreach ( $ccj_prices as $ccj_price_post ) { ?>
    <?php
    $ccj_pname = get_the_title( $ccj_price_post );
    $ccj_pkicker = ccj_meta( $ccj_price_post->ID, 'kicker' );
    $ccj_pphp = ccj_meta( $ccj_price_post->ID, 'php' );
    $ccj_pusd = ccj_meta( $ccj_price_post->ID, 'usd' );
    $ccj_pperiod = ccj_meta( $ccj_price_post->ID, 'period' );
    $ccj_pfeatures = ccj_lines( str_replace( '|', "\n", ccj_meta( $ccj_price_post->ID, 'features' ) ) );
    $ccj_pbutton = ccj_meta( $ccj_price_post->ID, 'button' );
    $ccj_pbadge = ccj_meta( $ccj_price_post->ID, 'badge' );
    $ccj_pfeatured = ccj_meta( $ccj_price_post->ID, 'featured' ) === '1';
    $ccj_pclass = $ccj_pfeatured ? 'price price--featured reveal' : 'price reveal';
    $ccj_pbtnclass = $ccj_pfeatured ? 'btn btn-primary btn-wide' : 'btn btn-ghost btn-wide';
    ?>
    <article class="<?php echo esc_attr( $ccj_pclass ); ?>">
      <?php if ( $ccj_pbadge ) { ?><span class="badge"><?php echo esc_html( $ccj_pbadge ); ?></span><?php } ?>
      <p class="price-kicker"><?php echo esc_html( $ccj_pkicker ); ?></p>
      <h3><?php echo esc_html( $ccj_pname ); ?></h3>
      <p class="amount"><?php echo esc_html( $ccj_pusd ); ?></p>
      <p class="period"><?php echo esc_html( $ccj_pperiod ); ?></p>
      <ul class="tick-list">
        <?php foreach ( $ccj_pfeatures as $ccj_feat ) { ?>
          <li><?php echo esc_html( $ccj_feat ); ?></li>
        <?php } ?>
      </ul>
      <a href="#contact" class="<?php echo esc_attr( $ccj_pbtnclass ); ?>"><?php echo esc_html( $ccj_pbutton ); ?></a>
    </article>
  <?php } ?>
<?php } ?>
        </div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="section section-alt" id="faq">
      <div class="container faq-split">
        <div class="faq-aside reveal">
          <p class="eyebrow"><?php echo esc_html( ccj_setting( 'ccj_faq_eyebrow', 'Questions' ) ); ?></p>
          <h2><?php echo esc_html( ccj_setting( 'ccj_faq_title', 'Questions before you commit' ) ); ?></h2>
          <p class="intro-copy"><?php echo esc_html( ccj_setting( 'ccj_faq_copy', 'If your question is missing, message us and a real person answers, usually within one business day.' ) ); ?></p>
          <a class="text-link" href="<?php echo esc_url( ccj_setting( 'ccj_facebook', 'https://www.facebook.com/profile.php?id=61573673918257' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( ccj_setting( 'ccj_faq_link', 'Ask on Facebook' ) ); ?> <span aria-hidden="true">&rarr;</span></a>
        </div>

        <div class="faq-list reveal">
          <p class="faq-list-label"><?php echo esc_html( ccj_setting( 'ccj_faq_label', 'Quick answers' ) ); ?></p>

          <?php $ccj_faqs = ccj_items( 'ccj_faq' ); ?>
<?php if ( $ccj_faqs ) { $ccj_faq_first = true; ?>
  <?php foreach ( $ccj_faqs as $ccj_faq ) { ?>
    <details<?php if ( $ccj_faq_first ) { echo ' open'; $ccj_faq_first = false; } ?>>
      <summary><?php echo esc_html( get_the_title( $ccj_faq ) ); ?></summary>
      <div class="faq-answer">
        <?php echo wp_kses_post( wpautop( get_the_content( null, false, $ccj_faq ) ) ); ?>
      </div>
    </details>
  <?php } ?>
<?php } ?>
        </div>
      </div>
    </section>

    <!-- Contact: Arcoh-style black block, white card, red action. -->
    <section class="contact" id="contact">
      <div class="container contact-split">
        <div class="contact-copy reveal">
          <p class="eyebrow eyebrow--red"><?php echo esc_html( ccj_setting( 'ccj_contact_eyebrow', 'Start here' ) ); ?></p>
          <h2><?php echo wp_kses_post( ccj_contact_title_html() ); ?></h2>
          <p class="intro-copy"><?php echo esc_html( ccj_setting( 'ccj_contact_copy', 'We take a small number of projects each month, so early bookings start first. Send the form and you get a quote, a timeline and the first step, usually within one business day.' ) ); ?></p>

          <dl class="contact-list">
            <div>
              <dt>Email</dt>
              <dd><a href="mailto:<?php echo esc_attr( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?>"><?php echo esc_html( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?></a></dd>
            </div>
            <div>
              <dt>Facebook</dt>
              <dd><a href="<?php echo esc_url( ccj_setting( 'ccj_facebook', 'https://www.facebook.com/profile.php?id=61573673918257' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( ccj_setting( 'ccj_fb_name', 'CCJ Information Technology' ) ); ?></a></dd>
            </div>
            <div>
              <dt>Hours</dt>
              <dd><?php echo esc_html( ccj_setting( 'ccj_hours', 'Monday to Saturday, 9:00–18:00' ) ); ?></dd>
            </div>
            <div>
              <dt>Response</dt>
              <dd><?php echo esc_html( ccj_setting( 'ccj_response', 'Within one business day' ) ); ?></dd>
            </div>
          </dl>
        </div>

        <div class="contact-card reveal">
          <form class="form" id="contactForm" action="mailto:<?php echo esc_attr( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?>" method="post" enctype="text/plain">
            <p class="form-kicker"><?php echo esc_html( ccj_setting( 'ccj_form_kicker', 'Project enquiry' ) ); ?></p>
            <h3 class="form-title"><?php echo esc_html( ccj_setting( 'ccj_form_title', 'Ask for a quote' ) ); ?></h3>

            <div class="form-row">
              <div class="field">
                <label for="name">Your name</label>
                <input id="name" name="name" type="text" autocomplete="name" placeholder="Juan dela Cruz" required />
              </div>

              <div class="field">
                <label for="phone">Phone <span class="field-optional">(optional)</span></label>
                <input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="09xx xxx xxxx" />
              </div>
            </div>

            <div class="field">
              <label for="email">Email address</label>
              <input id="email" name="email" type="email" autocomplete="email" placeholder="you@company.com" required />
            </div>

            <div class="field">
              <label for="service">Service</label>
              <select id="service" name="service">
                <?php $ccj_svc_options = ccj_items( 'ccj_service' ); ?>
                <?php if ( $ccj_svc_options ) { ?>
                  <?php foreach ( $ccj_svc_options as $ccj_svc_opt ) { ?>
                    <option><?php echo esc_html( get_the_title( $ccj_svc_opt ) ); ?></option>
                  <?php } ?>
                <?php } else { ?>
                  <option>Website Development</option>
                  <option>E-Commerce Solutions</option>
                  <option>SEO &amp; Marketing</option>
                  <option>Video Editing &amp; Motion</option>
                  <option>Brand Trailers</option>
                  <option>Canva Design</option>
                  <option>Hosting &amp; Maintenance</option>
                  <option>Strategy Consultation</option>
                <?php } ?>
                <option>Not sure yet</option>
              </select>
            </div>

            <div class="field">
              <label for="message">What are you building?</label>
              <textarea id="message" name="message" rows="4" placeholder="A five-page site for a restaurant, plus a launch video." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-wide"><?php echo esc_html( ccj_setting( 'ccj_form_btn', 'Send request' ) ); ?> <span class="btn-arrow" aria-hidden="true">&rarr;</span></button>
            <p class="form-note" id="formNote"><?php echo esc_html( ccj_setting( 'ccj_form_note', 'This opens your email app with the message ready to send.' ) ); ?></p>
          </form>
        </div>
      </div>
    </section>

    <!-- Legal -->
    <section class="section section-alt section-legal" id="legal">
      <div class="container">
        <div class="section-intro section-intro--center reveal">
          <p class="eyebrow"><?php echo esc_html( ccj_setting( 'ccj_legal_eyebrow', 'Legal' ) ); ?></p>
          <h2><?php echo esc_html( ccj_setting( 'ccj_legal_title', 'The small print' ) ); ?></h2>
        </div>

        <div class="legal-grid">
        <?php $ccj_legals = ccj_items( 'ccj_legal' ); ?>
<?php if ( $ccj_legals ) { ?>
  <?php foreach ( $ccj_legals as $ccj_legal ) { ?>
    <details class="reveal">
      <summary><?php echo esc_html( get_the_title( $ccj_legal ) ); ?></summary>
      <div class="faq-answer">
        <?php echo wp_kses_post( wpautop( get_the_content( null, false, $ccj_legal ) ) ); ?>
      </div>
    </details>
  <?php } ?>
<?php } ?>
        </div>
        </div>

        <p class="legal-note"><?php echo esc_html( ccj_setting( 'ccj_legal_note', 'Last updated: December 2026.' ) ); ?></p>
      </div>
    </section>

  </main>

  <?php
get_footer();
