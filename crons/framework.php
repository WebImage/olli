<?php

include_once(__DIR__ . '/../vendor/autoload.php');
$dotenv = \Dotenv\Dotenv::create(__DIR__ . '/../');
$dotenv->safeLoad();

require_once(__DIR__ . '/../framework/base/managers/framework_manager.php');

$config = require(__DIR__ . '/../framework/sites/olli/config/config.php');
FrameworkManager::init($config, FRAMEWORK_MODE_CLI, 'olli.csumb.edu');

