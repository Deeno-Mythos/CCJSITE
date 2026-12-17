<?php
/**
 * Plugin Name: ServerlessWP Stream Wrapper
 * Description: Loads the framework implementation from the serverlesswp npm package.
 */
if (!defined('ABSPATH')) exit;

// Set by the Node handler. Other MU plugins in this directory load normally.
$serverlesswpAssets = getenv('SERVERLESSWP_ASSETS_DIR');
if (!$serverlesswpAssets) {
    // Not running under ServerlessWP (e.g. local dev). Skip.
    return;
}
require_once $serverlesswpAssets . '/serverlesswp-stream-wrapper/serverlesswp-stream-wrapper.php';
unset($serverlesswpAssets);
