<?php

$office = Page::getStruct('office');

FrameworkManager::loadLogic('office');

if (Page::isPostBack()) {
	if (empty($office->name))	ErrorManager::addError('Name is required.');
	if (empty($office->zip))	ErrorManager::addError('Zip code is required.');

	if (!ErrorManager::anyDisplayErrors()) {
		OfficeLogic::save($office);
		NotificationManager::addMessage('Warehouse saved.');
	}
} else {
	if ($office_id = Page::get('officeid')) {
		$office = OfficeLogic::getOfficeById($office_id);
	} else {
		// Ensure default initialization values are set
		$office->is_active	= 1;
		$office->is_public	= 1;
	}
}

Page::setStruct('office', $office);

?>