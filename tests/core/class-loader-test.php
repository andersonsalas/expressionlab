<?php

// phpcs:ignoreFile

use ExpressionLab\Core\Loader;
use ExpressionLab\Admin\Pages\Onboarding;
use ExpressionLab\Admin\Pages\Console;

class LoaderTest extends WP_UnitTestCase {

	public function test_loader_is_singleton() {
		$loader1 = Loader::get();
		$loader2 = Loader::get();

		$this->assertSame( $loader1, $loader2 );
	}

	public function test_loader_boot_attaches_hooks_and_instantiates_pages() {
		$loader = Loader::get();
		$loader->boot();

		$this->assertNotFalse(
			has_action( 'init', array( $loader, 'load_textdomain' ) ),
			'Loader::boot() must register load_textdomain on the init hook.'
		);

		$this->assertInstanceOf( Onboarding::class, Onboarding::get() );
		$this->assertInstanceOf( Console::class, Console::get() );
	}

	public function test_load_textdomain_executes_without_errors() {
		$loader = Loader::get();

		// Should complete without throwing warnings or exceptions.
		$loader->load_textdomain();
		$this->assertTrue( true );
	}

	public function test_boot_in_allowed_environment_does_not_attach_dormant_notice() {
		$hook = 'after_plugin_row_' . EXPRESSION_LAB_BASENAME;
		remove_all_actions( $hook );

		$loader = Loader::get();
		$loader->boot();

		$this->assertTrue( \ExpressionLab\Core\Helper::is_environment_allowed() );
		$this->assertFalse( has_action( $hook, array( $loader, 'render_plugin_row_notice' ) ) );
	}

	public function test_boot_dormant_registers_only_the_plugin_row_notice() {
		$hook          = 'after_plugin_row_' . EXPRESSION_LAB_BASENAME;
		$guarded_hooks = array(
			$hook,
			'admin_menu',
			'network_admin_menu',
			'admin_init',
			'admin_enqueue_scripts',
			'wp_ajax_expressionlab_evaluate_expression',
			'wp_ajax_expressionlab_get_outline',
			'wp_ajax_expressionlab_challenge',
			'wp_ajax_expressionlab_search_users',
			'wp_ajax_expressionlab_search_sites',
		);

		// Start from a clean slate (hooks are restored by WP_UnitTestCase after the test).
		foreach ( $guarded_hooks as $guarded_hook ) {
			remove_all_actions( $guarded_hook );
		}

		$loader = Loader::get();
		$loader->boot_dormant();

		$this->assertSame( 10, has_action( $hook, array( $loader, 'render_plugin_row_notice' ) ) );

		foreach ( array_slice( $guarded_hooks, 1 ) as $guarded_hook ) {
			$this->assertFalse( has_action( $guarded_hook ), "Dormant shell must not register '$guarded_hook'." );
		}
	}

	public function test_render_plugin_row_notice_outputs_escaped_actionable_markup() {
		update_option( 'home', 'https://prod.example.com/' );

		ob_start();
		Loader::get()->render_plugin_row_notice( EXPRESSION_LAB_BASENAME );
		$html = (string) ob_get_clean();

		$this->assertStringContainsString( '<tr class="plugin-update-tr expressionlab-staging-notice', $html );
		$this->assertStringContainsString( 'data-plugin="' . esc_attr( EXPRESSION_LAB_BASENAME ) . '"', $html );
		$this->assertMatchesRegularExpression( '/<td colspan="\d+" class="plugin-update colspanchange"/', $html );
		$this->assertStringContainsString( 'notice inline notice-warning notice-alt', $html );
		$this->assertStringContainsString( '<code>prod.example.com</code>', $html );
		$this->assertStringContainsString( '<code>EXPRESSION_LAB_STAGING_URL</code>', $html );
		$this->assertStringContainsString( 'Staging mismatch:', $html );
		$this->assertStringNotContainsString( 'https://', $html );
	}

	public function test_render_plugin_row_notice_escapes_home_url() {
		// Bypass sanitize_option() so the raw payload reaches the renderer.
		add_filter(
			'pre_option_home',
			static function () {
				return 'https://prod.example.com/<script>alert(1)</script>';
			}
		);

		ob_start();
		Loader::get()->render_plugin_row_notice();
		$html = (string) ob_get_clean();

		$this->assertStringNotContainsString( '<script>', $html );
		$this->assertStringContainsString( '&lt;script&gt;', $html );
	}

	public function test_plugin_header_declares_network_only() {
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugin_data = get_plugin_data( EXPRESSION_LAB_DIR . 'expressionlab.php', false, false );

		$this->assertTrue( $plugin_data['Network'], 'expressionlab.php must declare the Network: true header.' );
	}

	public function test_boot_registers_activation_hook() {
		$loader = Loader::get();
		$loader->boot();

		$activation_hook = 'activate_' . plugin_basename( EXPRESSION_LAB_DIR . 'expressionlab.php' );

		$this->assertNotFalse(
			has_action( $activation_hook, array( $loader, 'on_activate' ) ),
			'Loader::boot() must register on_activate on the plugin activation hook.'
		);
	}

	/**
	 * @group singlesite
	 */
	public function test_is_site_only_on_multisite_returns_false_on_single_site() {
		if ( is_multisite() ) {
			$this->markTestSkipped( 'Single-site specific test.' );
		}

		update_option( 'active_plugins', array( EXPRESSION_LAB_BASENAME ) );

		$this->assertFalse( Loader::is_site_only_on_multisite( EXPRESSION_LAB_BASENAME ) );
	}

	/**
	 * @group multisite
	 */
	public function test_is_site_only_on_multisite_detects_subsite_only_activation() {
		if ( ! is_multisite() ) {
			$this->markTestSkipped( 'Multisite specific test.' );
		}

		delete_site_option( 'active_sitewide_plugins' );
		update_option( 'active_plugins', array() );
		$this->assertFalse( Loader::is_site_only_on_multisite( EXPRESSION_LAB_BASENAME ) );

		update_option( 'active_plugins', array( EXPRESSION_LAB_BASENAME ) );
		$this->assertTrue( Loader::is_site_only_on_multisite( EXPRESSION_LAB_BASENAME ) );

		update_site_option( 'active_sitewide_plugins', array( EXPRESSION_LAB_BASENAME => time() ) );
		$this->assertFalse( Loader::is_site_only_on_multisite( EXPRESSION_LAB_BASENAME ) );
	}

	public function test_boot_dormant_multisite_registers_only_multisite_row_notice() {
		$hook          = 'after_plugin_row_' . EXPRESSION_LAB_BASENAME;
		$guarded_hooks = array(
			$hook,
			'admin_menu',
			'network_admin_menu',
			'admin_init',
			'admin_enqueue_scripts',
			'wp_ajax_expressionlab_evaluate_expression',
			'wp_ajax_expressionlab_get_outline',
			'wp_ajax_expressionlab_challenge',
			'wp_ajax_expressionlab_search_users',
			'wp_ajax_expressionlab_search_sites',
		);

		foreach ( $guarded_hooks as $guarded_hook ) {
			remove_all_actions( $guarded_hook );
		}

		$loader = Loader::get();
		$loader->boot_dormant_multisite();

		$this->assertSame( 10, has_action( $hook, array( $loader, 'render_multisite_row_notice' ) ) );

		foreach ( array_slice( $guarded_hooks, 1 ) as $guarded_hook ) {
			$this->assertFalse( has_action( $guarded_hook ), "Dormant multisite shell must not register '$guarded_hook'." );
		}
	}

	public function test_render_multisite_row_notice_outputs_expected_markup() {
		ob_start();
		Loader::get()->render_multisite_row_notice( EXPRESSION_LAB_BASENAME );
		$html = (string) ob_get_clean();

		$this->assertStringContainsString( '<tr class="plugin-update-tr expressionlab-multisite-notice', $html );
		$this->assertStringContainsString( 'data-plugin="' . esc_attr( EXPRESSION_LAB_BASENAME ) . '"', $html );
		$this->assertStringContainsString( 'Network activation required:', $html );
		$this->assertStringContainsString( 'Network Admin Plugins screen', $html );
	}

	/**
	 * @group singlesite
	 */
	public function test_on_activate_allows_single_site_activation() {
		if ( is_multisite() ) {
			$this->markTestSkipped( 'Single-site specific test.' );
		}

		$died    = false;
		$handler = static function () use ( &$died ) {
			return static function () use ( &$died ) {
				$died = true;
			};
		};
		add_filter( 'wp_die_handler', $handler );

		try {
			Loader::get()->on_activate( false );
		} finally {
			remove_filter( 'wp_die_handler', $handler );
		}

		$this->assertFalse( $died );
	}

	/**
	 * @group multisite
	 */
	public function test_on_activate_rejects_subsite_activation_and_allows_network_activation_on_multisite() {
		if ( ! is_multisite() ) {
			$this->markTestSkipped( 'Multisite specific test.' );
		}

		$die_message = null;
		$die_title   = null;
		$handler     = static function () use ( &$die_message, &$die_title ) {
			return static function ( $message, $title ) use ( &$die_message, &$die_title ) {
				$die_message = $message;
				$die_title   = $title;
			};
		};

		add_filter( 'wp_die_handler', $handler );

		try {
			// Network-wide activation must be allowed.
			Loader::get()->on_activate( true );
			$this->assertNull( $die_message );

			// Individual-site activation must be deactivated and rejected.
			update_option( 'active_plugins', array( EXPRESSION_LAB_BASENAME ) );
			Loader::get()->on_activate( false );

			$this->assertSame( 'Network Activation Required', $die_title );
			$this->assertStringContainsString( 'Network Activated', (string) $die_message );
			$this->assertNotContains( EXPRESSION_LAB_BASENAME, (array) get_option( 'active_plugins', array() ) );
		} finally {
			remove_filter( 'wp_die_handler', $handler );
		}
	}
}
