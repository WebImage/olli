<?php
/*
$manufacturer = Page::getStruct('manufacturer');

FrameworkManager::loadLogic('manufacturer');

if (Page::isPostBack()) {
	// Error Checking
	if (empty($manufacturer->name))	ErrorManager::addError('Name is required.');
	if (!empty($manufacturer->website)) {
		if (substr($manufacturer->website, 0, 3) == 'www') $manufacturer->website = 'http://' . $manufacturer->website; // Automatically prepend http://
		else if (substr($manufacturer->website, 0, 7) != 'http://') ErrorManager::addError('Websites must start with &quot;http://&quot;');
	}
	
	// Save Manufacturer
	if (!ErrorManager::anyDisplayErrors()) {
		$manufacturer = ManufacturerLogic::save($manufacturer);
		NotificationManager::addMessage('Manufacturer saved.');
	}
} else {
	if ($manufacturer_id = Page::get('manufacturerid')) {
		$manufacturer = ManufacturerLogic::getManufacturerById($manufacturer_id);
	}
}

Page::setStruct('manufacturer', $manufacturer);
*/
?>