<?php

// Welcome to AthenaCMS
#header('Location: /backsoon.html');
$autoload = __DIR__ . '/../vendor/autoload.php';

require_once(__DIR__ . '/../framework/base/config/config.php');

if (file_exists($autoload)) {
	include_once($autoload);
	$dotenv = \Dotenv\Dotenv::create(__DIR__ . '/../');
	$dotenv->safeLoad();
	ConfigurationManager::set('FILE_ORDER_LOG', getenv('ORDER_LOG'));
}

if (Roles::isUserInRole('AdmBase')) {
    $override_today = Page::get('overridetoday');
    if ($override_today) {
        SessionManager::set('overridetoday', date('Y-m-d H:i:s', strtotime($override_today)));
    }
}

require_once(__DIR__ . '/../framework/base/config/render.php');