<?php // phpcs:disable WordPress.Files.FileName.NotHyphenatedLowercase
// phpcs:disable Squiz.Commenting.FileComment.Missing

declare(strict_types=1);

/**
 * Finder instance.
 *
 * @var Symfony\Component\Finder\Finder $finder
 */
$finder = Isolated\Symfony\Component\Finder\Finder::class;

$excluded_files = array();

return array(
	'prefix'                  => 'ExpressionLab\\Vendor',
	'output-dir'              => 'build/scoped',
	'finders'                 => array(

		$finder::create()
			->files()
			->ignoreVCS( true )
			->notName( '/LICENSE|.*\\.md|.*\\.dist|Makefile|composer\\.json|composer\\.lock/' )
			->exclude(
				array(
					'doc',
					'docs',
					'documentation',
					'example',
					'examples',
					'test',
					'tests',
					'Test',
					'Tests',
					'test_old',
					'vendor-bin',
				)
			)
			->in( 'vendor' ),

		$finder::create()
			->files()
			->depth( 0 )
			->name( 'composer.json' )
			->in( '.' ),

	),
	'exclude-files'           => array(
		...$excluded_files,
	),
	'php-version'             => null,
	'patchers'                => array(
		static function ( string $file_path, string $prefix, string $contents ): string {
			// PHP-Scoper treats MaxMind\Db\Reader, InvalidDatabaseException and Metadata
			// as internal symbols because phpstorm-stubs ships stubs for the optional PECL
			// `maxminddb` extension. Force-prefix their imports inside maxmind-db/reader.
			if ( str_contains( str_replace( '\\', '/', $file_path ), '/vendor/maxmind-db/reader/src/' ) ) {
				$patched = preg_replace_callback(
					'/^(\s*use\s+)\\\\?(MaxMind\\\\Db\\\\Reader(?:\\\\(?:InvalidDatabaseException|Metadata))?(?:\s+as\s+[A-Za-z_][A-Za-z0-9_]*)?;)$/m',
					static fn( array $matches ): string => $matches[1] . $prefix . '\\' . $matches[2],
					$contents
				);

				if ( is_string( $patched ) ) {
					$contents = $patched;
				}
			}

			return $contents;
		},
	),
	'exclude-namespaces'      => array(
		'ExpressionLab',
	),
	'exclude-classes'         => array(
		'WP_*',
		'wpdb',
	),
	'exclude-functions'       => array(
		'add_action',
		'add_filter',
		'do_action',
		'apply_filters',
		'plugin_dir_path',
		'plugin_dir_url',
	),
	'exclude-constants'       => array(
		'ABSPATH',
		'/^EXPRESSION_LAB_/',
	),
	'expose-global-constants' => true,
	'expose-global-classes'   => true,
	'expose-global-functions' => true,
	'expose-namespaces'       => array(),
	'expose-classes'          => array(),
	'expose-functions'        => array(),
	'expose-constants'        => array(),
);
