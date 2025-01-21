<?php

return [
    'settings' => [
		'maintenance' => [
			'enabled' => getenv('MAINTENANCE') !== false && getenv('MAINTENANCE') == 'true',
			'message' => getenv('MAINTENANCE_MESSAGE') !== false ? getenv('MAINTENANCE_MESSAGE') : 'We are currently performing maintenance.  Please check back later.',
			'alert' => getenv('MAINTENANCE_ALERT') !== false ? getenv('MAINTENANCE_ALERT') : 'We are currently performing maintenance.  The site may not be fully functional.',
		],
		'navigation' => [
			'show_register_button' => getenv('SHOW_REGISTER_BUTTON') === false || getenv('SHOW_REGISTER_BUTTON') == 'true',
		],
		'general' => [
			'MAINTENANCE_MODE' => 'SECOND OK',
			'STORE_USE_SECURE_CHECKOUT' => 'false',
			'EMAIL_GIFT_MEMBERSHIP_NOTIFICATION' => 'mcrompton@csumb.edu',
			'EMAIL_FROM' => 'no-reply@csumb.edu',
			'ENABLE_PAGE_STATS' => 'false',
			'DIR_FS_FRAMEWORK_APP' => __DIR__ . '/../',
			'DIR_WS_ASSETS' => '/assets/olli/',
			'DIR_FS_ASSETS_WMS' => '%DIR_FS_ASSETS%olli/'
        ],
		'plivo' => array(
			'authId' => getenv('PLIVO_AUTH_ID'),
			'authToken' => getenv('PLIVO_AUTH_TOKEN'),
			'from' => getenv('PLIVO_FROM')
		),
	],
	'database' => [
		'tables' => [
			'courses' => ['key' => 'products']
		]
	],
	'membership' => [
		'defaultProvider' => 'CartMember'
	],
	'pages' => [
		'pathMappings' => [
			[
				'path' => '/courses/view/.+?-([0-9]+)\.html',
				'translate' => '/courses/detail.html?course=$1'
			]
		]
	],
	'serviceManager' => [
		'factories' => [
			'OLLI\TextMessage\Service' => 'OLLI\TextMessage\Providers\PlivoFactory',
		]
	]
];
