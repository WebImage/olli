<?php

$package = Page::getStruct('package');

FrameworkManager::loadLogic('package');

if (Page::isPostBack()) {
	// Error Checking
	if (empty($package->name))	ErrorManager::addError('Name is required.');
	
	
	// Save Package
	if (!ErrorManager::anyDisplayErrors()) {
		$package = PackageLogic::save($package);
		NotificationManager::addMessage('Package saved.');
	}
} else {
	if ($package_id = Page::get('packageid')) {
		$package = PackageLogic::getPackageById($package_id);
	}
}

Page::setStruct('package', $package);

?>