<?php

/**
 * Laravel front-controller proxy.
 *
 * Forwards every request to the real front controller inside /public,
 * so the application works even when the document root cannot be
 * pointed at the public directory (e.g. shared hosting / cPanel).
 *
 * NOTE: All application paths inside public/index.php are resolved
 * relative to its own directory, so no further changes are needed.
 */
require __DIR__.'/public/index.php';
