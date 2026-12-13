<?php
/** Unit fixture: exercise eligibility independently of the CLI extension configuration. */
namespace Papijo\H5PThemerWordPress\Storage;
function extension_loaded($name) { return $name === 'mysqli' ? ($GLOBALS['test_mysqli'] ?? true) : \extension_loaded($name); }
