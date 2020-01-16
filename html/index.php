<?php

// Welcome to AthenaCMS
#header('Location: /backsoon.html');

include_once(__DIR__ . '/../vendor/autoload.php');
$dotenv = \Dotenv\Dotenv::create(__DIR__ . '/../');
$dotenv->safeLoad();

if (getenv('OFFLINE') == 'true' && substr($_SERVER['SCRIPT_URL'], 0, 6) != '/admin') {
	http_response_code(302);
	header('Location: /backsoon.html?lastchecked=' . date('Y-m-d:H:i:s'));
	exit;
}

// Optional setup file
$setup_file = __DIR__ . '/../framework/sites/global/config/setup.php';
if (file_exists($setup_file)) require($setup_file);
require_once(__DIR__ . '/../framework/base/config/config.php');

ConfigurationManager::set('FILE_ORDER_LOG', getenv('ORDER_LOG'));
ConfigurationManager::set('CASHNET_URL', getenv('CASHNET_URL') ?: 'https://commerce.cashnet.com/csumbhir2'); // TEST=https://train.cashnet.com/csumbhir2test
ConfigurationManager::set('CASHNET_ITEM_CODE', getenv('CASHNET_ITEM_CODE') ?: 'HIR2FEE');

if (Roles::isUserInRole('AdmBase')) {
    $override_today = Page::get('overridetoday');
    if ($override_today) {
        SessionManager::set('overridetoday', date('Y-m-d H:i:s', strtotime($override_today)));
    }
}

if (Page::getPath() == '/admin') Page::redirect('/admin/');

require_once(__DIR__ . '/../framework/base/config/render.php');