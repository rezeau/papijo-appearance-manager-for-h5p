<?php
defined('WP_UNINSTALL_PLUGIN') || exit;
/** Automatic allowlisted database cleanup on WordPress deletion only; never loads the normal plugin. @license GPL-3.0-or-later */
require_once __DIR__ . '/includes/Uninstall/class-cleanup.php';
try {
    (new \Papijo\H5PThemerWordPress\Uninstall\Cleanup())->run();
} catch (\Throwable $error) {
    \Papijo\H5PThemerWordPress\Uninstall\Cleanup::abort();
}
