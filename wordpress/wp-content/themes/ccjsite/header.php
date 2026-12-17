<?php
/**
 * Site header: utility bar, brand, nav, theme toggle.
 * Markup identical to the static index.html; only asset URLs and
 * wp_head() are WordPress. The inline theme-picker runs before
 * first paint, exactly as before, so there is no flash.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-mode="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="CCJ Information Technology builds websites, online stores, brand videos and SEO campaigns for small and growing businesses." />
  <link rel="canonical" href="https://ccjsite.com/" />
  <meta name="theme-color" content="#ffffff" />

  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="ccjsite" />
  <meta property="og:url" content="https://ccjsite.com/" />
  <meta property="og:title" content="ccjsite — websites, video and marketing for your business" />
  <meta property="og:description" content="One team builds your website, online store, brand videos and search campaigns. Based in the Philippines." />
  <meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/preview.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="ccjsite — websites, video and marketing" />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="ccjsite — websites, video and marketing for your business" />
  <meta name="twitter:description" content="One team builds your website, online store, brand videos and search campaigns." />
  <meta name="twitter:image" content="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/preview.jpg" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet" />

  
  <script>
    /* Pick the saved theme before the first paint, so nothing flashes. */
    (function () {
      var mode = "light";
      try {
        var saved = window.localStorage.getItem("ccj-theme");
        if (saved === "dark" || saved === "light") {
          mode = saved;
        }
      } catch (e) {}
      document.documentElement.setAttribute("data-mode", mode);
      if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        document.documentElement.classList.add("animate-on");
      }
    })();
  </script>
<?php wp_head(); ?>
</head>
<body>

  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header" id="siteHeader">
    <div class="utility">
      <div class="container utility-inner">
        <div class="utility-left">
          <span class="utility-item">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm9 7.2L4.4 7v10.6h15.2V7L12 12.2Z"/></svg>
            <?php echo esc_html( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?>
          </span>
          <span class="utility-item">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 1 7 7c0 5-7 13-7 13S5 14 5 9a7 7 0 0 1 7-7Zm0 9.5A2.5 2.5 0 1 0 12 6.5a2.5 2.5 0 0 0 0 5Z"/></svg>
            Philippines &middot; <?php echo esc_html( ccj_setting( 'ccj_hours_short', 'Mon–Sat, 9:00–18:00' ) ); ?>
          </span>
        </div>
        <div class="utility-right">
          <a href="https://www.facebook.com/profile.php?id=61573673918257" target="_blank" rel="noopener noreferrer">Facebook</a>
          <a href="#contact">Start a project</a>
        </div>
      </div>
    </div>

    <div class="bar">
      <div class="container bar-inner">
        <a href="#top" class="brand">
          <?php if ( has_custom_logo() ) { ?>
            <?php echo get_custom_logo(); ?>
          <?php } else { ?>
            <img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo.jpeg" alt="" width="40" height="40" onerror="this.classList.add('brand-logo-hide');var t=document.getElementById('brandFallback');if(t)t.classList.add('brand-fallback-show');" />
          <?php } ?>
          <span class="brand-mark" id="brandFallback">CCJ</span>
          <span class="brand-name">ccj<em>site</em></span>
          <span class="brand-sub">Information Technology</span>
        </a>

        <nav class="nav" id="nav" aria-label="Main menu">
          <?php if ( has_nav_menu( 'primary' ) ) { ?>
            <?php
            wp_nav_menu(
              array(
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '%3$s',
                'fallback_cb'    => false,
              )
            );
            ?>
          <?php } else { ?>
          <a href="#services">Services</a>
          <a href="#about">About</a>
          <a href="#reels">Videos</a>
          <a href="#team">Team</a>
          <a href="#pricing">Prices</a>
          <a href="#faq">FAQ</a>
          <a href="#contact">Contact</a>
          <?php } ?>
        </nav>

        <div class="bar-actions">
          <?php $ccj_phone = get_theme_mod( 'ccj_phone' ); if ( $ccj_phone ) { ?>
            <a class="call" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $ccj_phone ) ); ?>">
              <span class="call-label">Call us</span>
              <span class="call-value"><?php echo esc_html( $ccj_phone ); ?></span>
            </a>
          <?php } ?>
          <a class="call" href="mailto:<?php echo esc_attr( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?>">
            <span class="call-label">Email us</span>
            <span class="call-value"><?php echo esc_html( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?></span>
          </a>

          <button type="button" class="theme-toggle" id="themeToggle" aria-label="Switch to dark mode" title="Switch colour mode">
            <svg class="icon-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
              <circle cx="12" cy="12" r="4.2"></circle>
              <path d="M12 2.4v2.2M12 19.4v2.2M2.4 12h2.2M19.4 12h2.2M5.2 5.2l1.6 1.6M17.2 17.2l1.6 1.6M18.8 5.2l-1.6 1.6M6.8 17.2l-1.6 1.6"></path>
            </svg>
            <svg class="icon-moon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
              <path d="M20.6 14.6A8.6 8.6 0 0 1 9.4 3.4a1 1 0 0 0-1.2-1.2 10.6 10.6 0 1 0 13.6 13.6 1 1 0 0 0-1.2-1.2Z"></path>
            </svg>
          </button>

          <button type="button" class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="nav" aria-label="Open menu">
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
          </button>
        </div>
      </div>
    </div>
  </header>