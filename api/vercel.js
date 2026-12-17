const path = require('node:path');
const fs = require('node:fs/promises');
const { configure, handler } = require('serverlesswp/wordpress');

// Keep the WordPress runtime reusable across warm invocations in the same sandbox.
// ServerlessWP's default copy step fails when /tmp/wp already exists.
const directory = require('serverlesswp/src/wordpress/directory');
const originalSetup = directory.setup;
directory.setup = async function (sourceDir, runtimeDir) {
  try {
    await fs.access(path.join(runtimeDir, 'wp-config.php'));
    return;
  } catch (error) {
    // Continue with a fresh copy.
  }
  try {
    await fs.rm(runtimeDir, { recursive: true, force: true });
  } catch (error) {
    // Ignore cleanup errors.
  }
  return originalSetup(sourceDir, runtimeDir);
};

configure({ sourceDir: path.join(process.cwd(), 'wordpress') });

module.exports = handler;
module.exports.handler = handler;
