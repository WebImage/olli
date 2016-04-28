<?php

FrameworkManager::loadLogic('syspackage');

$dg_packages = &Page::getControlById('dg_packages');
$dg_packages->setData( SysPackageLogic::getPackages() );

?>