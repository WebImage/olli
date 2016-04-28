<?php
#ini_set('display_errors', 'on');
#ini_set('error_reporting', E_ALL);

// Make sure framework manager is available
if (!@include(dirname(dirname(__FILE__)) . '/managers/framework_manager.php')) die("FRAMEWORK COULD NOT BE LOADED.");
FrameworkManager::init();

?>
