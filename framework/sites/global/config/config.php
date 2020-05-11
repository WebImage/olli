<?php return [
	'settings' => [
		'general '=> [
			'DIR_WS_ADMIN' => '/admin/',
			'DIR_WS_ADMIN_CONTENT' => '%DIR_WS_ADMIN%content/',
			'DIR_WS_HOME' => '/',

			'DIR_WS_ADMIN_ASSETS' => '/assets/admin/',
			'DIR_WS_ADMIN_ASSETS_IMG' => '%DIR_WS_ADMIN_ASSETS%img/',
			'DIR_WS_ADMIN_ASSETS_CSS' => '%DIR_WS_ADMIN_ASSETS%css/',
			'DIR_WS_ADMIN_ASSETS_JS' => '%DIR_WS_ADMIN_ASSETS%js/',

			// Site Specific Assets
			'DIR_WS_ASSETS' => '/assets/%SITE_KEY%/',
			'DIR_WS_ASSETS_IMG' => '%DIR_WS_ASSETS%img/',
			'DIR_WS_ASSETS_CSS' => '%DIR_WS_ASSETS%css/',
			'DIR_WS_ASSETS_JS' => '%DIR_WS_ASSETS%js/',
			'DIR_WS_ASSETS_WMS' => '%DIR_WS_ASSETS%wms/',

			// Global Assets
			'DIR_WS_GASSETS' => '/assets/',
			'DIR_WS_GASSETS_IMG' => '%DIR_WS_GASSETS%global/img/',
			'DIR_WS_GASSETS_CSS' => '%DIR_WS_GASSETS%global/css/',
			'DIR_WS_GASSETS_JS' => '%DIR_WS_GASSETS%global/js/',
		]
	],
	'database' => [
		'connections' => [
			'default' => [
				'host' => getenv('DB_HOST') ?: 'localhost',
				'username' => getenv('DB_USERNAME') ?: 'olli',
				'password' => getenv('DB_PASSWORD') ?: 'olli',
				'database' => getenv('DB_DATABASE') ?: 'olli'
			]
		]
	]
];
