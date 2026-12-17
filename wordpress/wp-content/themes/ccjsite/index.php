<?php
/** Fallback template. Home uses front-page.php. */
get_header();
while ( have_posts() ) { the_post(); the_content(); }
get_footer();
