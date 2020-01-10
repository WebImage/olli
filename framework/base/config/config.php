<?php

// Make sure framework manager is available
if (!@include(dirname(dirname(__FILE__)) . '/managers/framework_manager.php')) die("FRAMEWORK COULD NOT BE LOADED.");
FrameworkManager::init();

?>
