<?php
/**
 * Service modal, site footer, wp_footer() (enqueues GSAP + script.js).
 */
?>
<div class="service-modal" id="serviceModal" aria-hidden="true">
    <div class="service-modal-overlay" id="serviceOverlay"></div>
    <div class="service-modal-panel" role="dialog" aria-modal="true" aria-labelledby="serviceModalTitle" tabindex="-1" id="serviceContent">
      <button type="button" class="service-modal-close" id="serviceClose" aria-label="Close">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M18.3 5.7 12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/></svg>
      </button>
      <div class="service-modal-media"></div>
      <div class="service-modal-body">
        <p class="eyebrow">Service</p>
        <h3 id="serviceModalTitle"></h3>
        <p class="service-modal-desc"></p>
        <a href="#contact" class="btn btn-primary" id="serviceModalCta">Start a project <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
  </div>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand-col">
        <a href="#top" class="brand brand--footer">
          <?php if ( has_custom_logo() ) { ?>
            <?php echo get_custom_logo(); ?>
          <?php } else { ?>
            <img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo.jpeg" alt="" width="40" height="40" onerror="this.classList.add('brand-logo-hide');" />
          <?php } ?>
          <span class="brand-name">ccj<em>site</em></span>
        </a>
        <p class="footer-desc"><?php echo esc_html( ccj_setting( 'ccj_footer_desc', 'CCJ Information Technology builds websites, online stores, brand films and search campaigns for small and growing businesses in the Philippines.' ) ); ?></p>
      </div>

      <div>
        <h3 class="footer-heading">Contact</h3>
        <ul class="footer-list">
          <li><a href="mailto:<?php echo esc_attr( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?>"><?php echo esc_html( ccj_setting( 'ccj_email', 'hello@ccjsite.com' ) ); ?></a></li>
          <li><?php echo ccj_nl2br( ccj_setting( 'ccj_hours', 'Monday to Saturday, 9:00–18:00' ) ); ?></li>
          <li><a href="<?php echo esc_url( ccj_setting( 'ccj_facebook', 'https://www.facebook.com/profile.php?id=61573673918257' ) ); ?>" target="_blank" rel="noopener noreferrer">Facebook page</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-heading">Services</h3>
        <ul class="footer-list">
          <?php $ccj_fsvc = ccj_items( 'ccj_service' ); ?>
          <?php if ( $ccj_fsvc ) { $ccj_fsvc_shown = 0; ?>
            <?php foreach ( $ccj_fsvc as $ccj_fsvc_item ) { if ( $ccj_fsvc_shown >= 4 ) { break; } $ccj_fsvc_shown++; ?>
              <li><a href="#services"><?php echo esc_html( get_the_title( $ccj_fsvc_item ) ); ?></a></li>
            <?php } ?>
          <?php } else { ?>
            <li><a href="#services">Website development</a></li>
            <li><a href="#services">Online stores</a></li>
            <li><a href="#services">Video &amp; motion</a></li>
            <li><a href="#services">SEO &amp; marketing</a></li>
          <?php } ?>
          <li><a href="#pricing">Packages</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-heading">Company</h3>
        <ul class="footer-list">
          <?php if ( has_nav_menu( 'footer' ) ) { ?>
            <?php
            wp_nav_menu(
              array(
                'theme_location' => 'footer',
                'container'      => false,
                'items_wrap'     => '%3$s',
                'fallback_cb'    => false,
              )
            );
            ?>
          <?php } else { ?>
          <li><a href="#about">About</a></li>
          <li><a href="#reels">Videos</a></li>
          <li><a href="#team">Team</a></li>
          <li><a href="#faq">FAQ</a></li>
          <li><a href="#legal">Privacy &amp; terms</a></li>
          <?php } ?>
      </div>
    </div>

    <div class="container footer-bottom">
      <p><?php echo esc_html( ccj_setting( 'ccj_copyright', '© 2026 CCJ Information Technology. All rights reserved.' ) ); ?></p>
      <p class="footer-note"><?php echo esc_html( ccj_setting( 'ccj_footer_note', 'Built and maintained in the Philippines.' ) ); ?></p>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>
