<?php
declare(strict_types=1);

// Basic app configuration (safe defaults for local XAMPP).
// You can override these by setting environment variables in Apache/PHP.

define('APP_NAME', getenv('APP_NAME') ?: "Ronnie's College Notes Gallery");

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'notes');

// Password recovery:
// - For local/dev setups, email is often not configured. When MAIL_ENABLED is false,
//   the recovery page will show the reset link on-screen after generating a token.
define('MAIL_ENABLED', filter_var(getenv('MAIL_ENABLED') ?: 'false', FILTER_VALIDATE_BOOLEAN));

