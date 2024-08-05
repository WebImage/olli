<?php

/**
 * Local dev rewrite script
 */

if ($_SERVER['SERVER_NAME'] != 'localhost') die('Reserved for local development');

$documentRoot = $_SERVER['DOCUMENT_ROOT'];
$uri = $_SERVER['REQUEST_URI'];
$path = preg_replace('/\?.*/', '', $documentRoot . $uri);

$_SERVER['REQUEST_SCHEME'] = 'http';
$_SERVER['SERVER_NAME'] = 'olli.csumb.edu';

if (file_exists($path) && is_file($path)) {
	return false;
}

require(__DIR__ . '/index.php');
