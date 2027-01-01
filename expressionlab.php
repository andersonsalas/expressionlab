<?php
/**
 * Plugin Name: Expression Lab
 * Description: Expression Lab is a sandboxed diagnostics and data inspection environment for WordPress. It features a Domain-Specific Language for evaluating expressions and visualization capabilities.
 * Version: 1.0.2
 * Author: Anderson Salas
 * Author URI: https://andersonsalas.com
 * Plugin URI: https://expressionlab.dev
 * License: GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: expression-lab
 * Domain Path: /languages
 * Requires at least: 6.4
 * Requires PHP: 8.4
 * Tested up to: 7.2
 * Network: true
 *
 * @package ExpressionLab
 */

if ( ! defined( 'ABSPATH' ) ) {
	die( 'No direct script access allowed' );
}

if ( ! defined( 'EXPRESSION_LAB_VERSION' ) ) {
	/**
	 * Expression Lab version.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_VERSION', '1.0.2' );
}

if ( ! defined( 'EXPRESSION_LAB_PUBLIC_KEY' ) ) {
	/**
	 * Public key for verifying update signatures (Ed25519).
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_PUBLIC_KEY', '38129953c6aabc40a5837e3b9ede6d7bb68b34ff78db004df1c9353b74e37afb' );
}

if ( ! defined( 'EXPRESSION_LAB_MANIFEST_URL' ) ) {
	/**
	 * Remote update manifest URL.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_MANIFEST_URL', 'https://updates.expressionlab.dev/update.json' );
}

if ( ! defined( 'EXPRESSION_LAB_HOMEPAGE_URL' ) ) {
	/**
	 * Plugin homepage URL.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_HOMEPAGE_URL', 'https://expressionlab.dev' );
}

if ( ! defined( 'EXPRESSION_LAB_SLUG' ) ) {
	/**
	 * Plugin slug identifier.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_SLUG', 'expressionlab' );
}

if ( ! defined( 'EXPRESSION_LAB_UPDATE_TRANSIENT_KEY' ) ) {
	/**
	 * Transient key for caching the update manifest.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_UPDATE_TRANSIENT_KEY', 'expressionlab_update_manifest' );
}

if ( ! defined( 'EXPRESSION_LAB_DIR' ) ) {
	/**
	 * Expression Lab directory path.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'EXPRESSION_LAB_BASENAME' ) ) {
	/**
	 * Expression Lab plugin basename.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_BASENAME', 'expressionlab/expressionlab.php' );
}

if ( ! defined( 'EXPRESSION_LAB_URL' ) ) {
	/**
	 * Expression Lab directory URL.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'EXPRESSION_LAB_ASSETS_DIR' ) ) {
	/**
	 * Expression Lab assets directory path.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_ASSETS_DIR', EXPRESSION_LAB_DIR . 'assets' );
}

if ( ! defined( 'EXPRESSION_LAB_ASSETS_URL' ) ) {
	/**
	 * Expression Lab assets directory URL.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_ASSETS_URL', EXPRESSION_LAB_URL . 'assets' );
}

if ( ! defined( 'EXPRESSION_LAB_DB_PREFIX' ) ) {
	/**
	 * Expression Lab database prefix.
	 *
	 * @var string
	 */
	define( 'EXPRESSION_LAB_DB_PREFIX', 'wpfp_' );
}

if ( ! defined( 'EXPRESSION_LAB_TEST_ENV' ) ) {
	/**
	 * Expression Lab test environment flag.
	 *
	 * @internal
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_TEST_ENV', false );
}

if ( ! defined( 'EXPRESSION_LAB_STAGING_URL' ) ) {
	/**
	 * Authorized staging site URL, domain, or pattern.
	 *
	 * When defined, Expression Lab verifies that the current site's URL matches
	 * this pattern before booting. Supports domain wildcards (*.example.com) and
	 * specific URL paths (127.0.0.1/site). If it does not match, Expression Lab
	 * deactivates gracefully into a dormant state.
	 *
	 * @var string|null
	 */
	define( 'EXPRESSION_LAB_STAGING_URL', null );
}

if ( ! defined( 'EXPRESSION_LAB_PLAYGROUND' ) ) {
	/**
	 * WordPress Playground environment flag.
	 *
	 * When enabled, Expression Lab adapts dynamically to browser-based WebAssembly
	 * environments by disabling the iframe sandbox, bypassing the onboarding wizard,
	 * relaxing admin key verification, and silencing sandbox-disabled warnings.
	 *
	 * @var bool
	 */
	define(
		'EXPRESSION_LAB_PLAYGROUND',
		( defined( 'WP_PLAYGROUND' ) && (bool) constant( 'WP_PLAYGROUND' ) )
		|| ( isset( $_SERVER['SERVER_SOFTWARE'] ) && str_contains( $_SERVER['SERVER_SOFTWARE'], 'PHP.wasm' ) ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		|| 'Emscripten' === php_uname( 's' )
	);
}

if ( ! defined( 'EXPRESSION_LAB_SANDBOX_ENABLED' ) ) {
	/**
	 * Security sandbox.
	 *
	 * When enabled, the plugin will be rendered inside a sandboxed iframe and a signature
	 * verification will be enforced on all incoming requests.
	 *
	 * WARNING: THIS IS A CRITICAL FEATURE. DO NOT DISABLE IT IN PRODUCTION.
	 *
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_SANDBOX_ENABLED', ! EXPRESSION_LAB_PLAYGROUND );
}

if ( ! defined( 'EXPRESSION_LAB_HOOKS_ENABLED' ) ) {
	/**
	 * Enable extensibility
	 *
	 * When enabled, the plugin will allow other plugins to extend Expression Lab
	 * through hooks and filters.
	 *
	 * WARNING: THIRD-PARTY HOOKS CAN BYPASS SANDBOX SECURITY. USE AT YOUR OWN RISK.
	 *
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_HOOKS_ENABLED', false );
}

if ( ! defined( 'EXPRESSION_LAB_MAX_EXECUTION_LIMIT' ) ) {
	/**
	 * Max execution time limit.
	 *
	 * This constant defines the maximum amount of time, in seconds, that an
	 * expression is allowed to run before being forcefully terminated by the
	 * engine to prevent long-running or infinite processes.
	 *
	 * @var int
	 */
	define( 'EXPRESSION_LAB_MAX_EXECUTION_LIMIT', 2 );
}

if ( ! defined( 'EXPRESSION_LAB_DATABASE_READONLY' ) ) {
	/**
	 * Database write protection.
	 *
	 * When enabled, the plugin will prevent any write operations to the database
	 * during expression evaluation, ensuring that expressions can only read data
	 * but cannot modify it.
	 *
	 * Defaults to false in WordPress Playground environments.
	 *
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_DATABASE_READONLY', ! EXPRESSION_LAB_PLAYGROUND );
}

if ( ! defined( 'EXPRESSION_LAB_FILESYSTEM_READONLY' ) ) {
	/**
	 * Filesystem write protection.
	 *
	 * When enabled, the plugin will prevent any write operations to the filesystem
	 * during expression evaluation, ensuring that expressions cannot create,
	 * modify, or delete files.
	 *
	 * Defaults to false in WordPress Playground environments.
	 *
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_FILESYSTEM_READONLY', ! EXPRESSION_LAB_PLAYGROUND );
}

if ( ! defined( 'EXPRESSION_LAB_NETWORK_READONLY' ) ) {
	/**
	 * Network write protection.
	 *
	 * When enabled, the plugin will prevent any outgoing network requests during
	 * expression evaluation, ensuring that expressions cannot communicate with
	 * external services or APIs.
	 *
	 * Defaults to false in WordPress Playground environments.
	 *
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_NETWORK_READONLY', ! EXPRESSION_LAB_PLAYGROUND );
}

if ( ! defined( 'EXPRESSION_LAB_SIGNATURE_DURATION' ) ) {
	/**
	 * Signature duration.
	 *
	 * This constant defines the validity period, in seconds, of the security
	 * signatures used for request verification when the sandbox mode is enabled.
	 * After this period, signatures will expire and requests will be rejected to
	 * enhance security against replay attacks.
	 *
	 * @var int
	 */
	define( 'EXPRESSION_LAB_SIGNATURE_DURATION', 120 );
}

if ( ! defined( 'EXPRESSION_LAB_CACHE' ) ) {
	/**
	 * Internal cache mechanism.
	 *
	 * @internal
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_CACHE', true );
}

if ( ! defined( 'EXPRESSION_LAB_DEBUG_MODE' ) ) {
	/**
	 * Internal debug mode.
	 *
	 * When enabled, the plugin bypasses the security sandbox and exposes internal
	 * diagnostic and debugging information.
	 *
	 * WARNING: DO NOT ENABLE THIS IN PRODUCTION ENVIRONMENTS.
	 *
	 * @internal
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_DEBUG_MODE', false );
}

if ( ! defined( 'EXPRESSION_LAB_BROWSER_LOG' ) ) {
	/**
	 * Internal browser log.
	 *
	 * @internal
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_BROWSER_LOG', false );
}

if ( ! defined( 'EXPRESSION_LAB_DISABLE_SQLITE' ) ) {
	/**
	 * Disable SQLite.
	 *
	 * @internal
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_DISABLE_SQLITE', false );
}

if ( ! defined( 'EXPRESSION_LAB_MAXMIND_API_KEY' ) ) {
	/**
	 * MaxMind license key for downloading GeoLite2 database archives.
	 *
	 * @var string|null
	 */
	define( 'EXPRESSION_LAB_MAXMIND_API_KEY', null );
}

if ( ! defined( 'EXPRESSION_LAB_MAXMIND_PATH' ) ) {
	/**
	 * Path to the GeoLite2 database file, relative to WP_CONTENT_DIR.
	 *
	 * When null, the file defaults to a deterministic hash under wp-content/expressionlab/.
	 *
	 * @var string|null
	 */
	define( 'EXPRESSION_LAB_MAXMIND_PATH', null );
}

if ( ! defined( 'EXPRESSION_LAB_STORAGE_PATH' ) ) {
	/**
	 * Path to the Expression Lab storage directory, relative to WP_CONTENT_DIR.
	 *
	 * When null, defaults to wp-content/expressionlab/.
	 *
	 * @var string|null
	 */
	define( 'EXPRESSION_LAB_STORAGE_PATH', null );
}

if ( ! defined( 'EXPRESSION_LAB_AUDIT_LOG_ENABLED' ) ) {
	/**
	 * Enable audit logging.
	 *
	 * When enabled, records expression evaluations, administrator ID, client IP,
	 * execution timestamp, status, and expression hash in protected logs.
	 *
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_AUDIT_LOG_ENABLED', true );
}

if ( ! defined( 'EXPRESSION_LAB_ADDON_ENABLED' ) ) {
	/**
	 * Proprietary addon layer status.
	 *
	 * @internal
	 * @var bool
	 */
	define( 'EXPRESSION_LAB_ADDON_ENABLED', false );
}

if ( file_exists( __DIR__ . '/vendor/scoper-autoload.php' ) ) {
	require_once __DIR__ . '/vendor/scoper-autoload.php';
} else {
	require_once __DIR__ . '/vendor/autoload.php';
}

ExpressionLab\Core\Loader::get()->boot();
